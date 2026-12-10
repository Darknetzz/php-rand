#!/usr/bin/env bash
# Quick release checklist:
# 1) Ensure CHANGELOG.md [Unreleased] contains all shipped changes.
# 2) Run ./scripts/release.sh --dry-run and validate output.
# 3) Run ./scripts/release.sh X.Y.Z and review modified files.
# 4) Commit + tag + push to origin (GitLab; or follow interactive prompts).
#    GitLab CI then publishes Docker images and creates the GitLab + GitHub Releases;
#    GitHub gets the branch and tag from the GitLab push mirror.
# 5) Sync release branch into main (direct merge, or a GitLab MR if main is protected).
# Rotate CHANGELOG.md [Unreleased] into [vX.Y.Z] (YYYY-MM-DD), reset Unreleased, bump docker-image.config,
# then optionally commit + tag + push and merge into main. Local GitHub release (gh) and
# Docker publish are opt-in fallbacks (CREATE_GH_RELEASE=1, PUBLISH_DOCKER=1).
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
CHANGELOG="$ROOT/CHANGELOG.md"

# origin is GitLab (source of truth); GitHub is a read-only push mirror, so gh cannot infer
# the repo from a remote. Use `command gh` so a user alias/function cannot inject broken flags.
GH_REPO="${GH_REPO:-Darknetzz/php-rand}"
run_gh() {
  (cd "$ROOT" && command gh "$@" -R "$GH_REPO")
}
DOCKER_CONFIG="$ROOT/docker-image.config"
DRY_RUN=0
PUBLISH_ONLY=0
VERSION_RAW=""
CREATE_GH_RELEASE="${CREATE_GH_RELEASE:-}"
PUBLISH_DOCKER="${PUBLISH_DOCKER:-}"
MERGE_RELEASE_TO_MAIN="${MERGE_RELEASE_TO_MAIN:-}"
# MERGE_TO_MAIN_VIA_PR is the old name, still accepted.
MERGE_TO_MAIN_VIA_MR="${MERGE_TO_MAIN_VIA_MR:-${MERGE_TO_MAIN_VIA_PR:-}}"
RELEASE_BRANCH="${RELEASE_BRANCH:-dev}"
MAIN_BRANCH="${MAIN_BRANCH:-main}"
REMOTE="${REMOTE:-origin}"

# Read prompts from the controlling terminal so stdin is never drained by git/ssh (set -e would exit on failed read).
# True only when a controlling terminal can actually be opened; `[[ -r /dev/tty ]]` checks
# permissions and is true even without one (e.g. CI, agents), so the read then fails.
has_tty() {
  { : </dev/tty; } 2>/dev/null
}

read_tty() {
  local prompt=$1
  local __v=""
  if has_tty; then
    IFS= read -r -p "$prompt" __v < /dev/tty || true
  else
    IFS= read -r -p "$prompt" __v || true
  fi
  printf '%s' "$__v"
}

usage() {
  echo "Usage: $(basename "$0") [X.Y.Z] [--dry-run] [--publish-only]"
  echo "  Rotates CHANGELOG.md ## [Unreleased] into ## [vX.Y.Z] (today's date), then resets Unreleased."
  echo "  Updates VERSION= in docker-image.config to match the release."
  echo "  With no version: prompts for the next release when stdin is a TTY; otherwise uses patch+1"
  echo "  of the first ## [vM.m.p] heading in CHANGELOG.md (newest section after [Unreleased])."
  echo "  Press Enter at the prompt to accept the suggested default."
  echo "  --dry-run        Write merged changelog to stdout only (no file writes, no git/docker)."
  echo "  --publish-only   Skip changelog; push tag vX.Y.Z to REMOTE if missing, then the optional"
  echo "                   fallbacks below and the merge into main (use after you already tagged)."
  echo ""
  echo "  A pushed version tag makes GitLab CI publish Docker images and create the GitLab and"
  echo "  GitHub Releases (GitHub gets the tag from the GitLab push mirror)."
  echo ""
  echo "  Environment:"
  echo "    MERGE_RELEASE_TO_MAIN=1 After push, merge RELEASE_BRANCH into MAIN_BRANCH and push (no prompt)."
  echo "    MERGE_TO_MAIN_VIA_MR=1  Skip the direct push; open a GitLab MR RELEASE -> MAIN (needs glab)."
  echo "    CREATE_GH_RELEASE=1     Fallback: gh release create locally (skipped if it already exists)."
  echo "    PUBLISH_DOCKER=1        Fallback: run ./docker-pushimage.sh locally."
  echo "    RELEASE_BRANCH / MAIN_BRANCH  Override branch names (defaults: dev, main)."
  echo "    REMOTE                  Git remote to push to (default: origin, the GitLab project)."
  echo "    GH_REPO                 GitHub mirror for the gh fallback (default: Darknetzz/php-rand)."
  exit "${1:-0}"
}

while [[ $# -gt 0 ]]; do
  case "$1" in
    -h|--help) usage 0 ;;
    --dry-run) DRY_RUN=1; shift ;;
    --publish-only) PUBLISH_ONLY=1; shift ;;
    -*)
      echo "Unknown option: $1" >&2
      usage 1
      ;;
    *)
      if [[ -n "$VERSION_RAW" ]]; then
        echo "Extra argument: $1" >&2
        usage 1
      fi
      VERSION_RAW="$1"
      shift
      ;;
  esac
done

if [[ ! -f "$CHANGELOG" ]]; then
  echo "Changelog not found: $CHANGELOG" >&2
  exit 1
fi

if [[ "$PUBLISH_ONLY" -eq 1 ]]; then
  if [[ "$DRY_RUN" -eq 1 ]]; then
    echo "Cannot combine --publish-only with --dry-run." >&2
    exit 1
  fi
  if [[ -z "$VERSION_RAW" ]]; then
    echo "Usage: $(basename "$0") X.Y.Z --publish-only" >&2
    exit 1
  fi
fi

changelog_section_for_tag() {
  # Use string prefix match: "[v1.2.10]" in a regex is a character class, not a literal.
  awk -v ver="$VERSION" '
    BEGIN { capture = 0; found = 0; prefix = "## [v" ver "]" }
    /^## \[/ {
      if (capture == 1) { exit }
    }
    index($0, prefix) == 1 {
      capture = 1
      found = 1
    }
    capture == 1 { print }
    END { if (found == 0) exit 1 }
  ' "$CHANGELOG"
}

maybe_gh_release() {
  type -P gh &>/dev/null || { echo "gh (GitHub CLI) not on PATH; skip GitHub release CLI step." >&2; return 0; }
  local tmp_path
  tmp_path="$(mktemp)"
  if ! changelog_section_for_tag >"$tmp_path"; then
    rm -f "$tmp_path"
    echo "ERROR: Could not extract CHANGELOG section for v${VERSION}" >&2
    return 1
  fi
  if run_gh release view "v${VERSION}" &>/dev/null; then
    rm -f "$tmp_path"
    echo "GitHub release v${VERSION} already exists (skipping gh release create)."
    return 0
  fi
  if ! run_gh release create "v${VERSION}" --title "v${VERSION}" --notes-file "$tmp_path" --verify-tag; then
    rm -f "$tmp_path"
    return 1
  fi
  rm -f "$tmp_path"
  echo "Created GitHub release v${VERSION} via gh."
}

# Push branch (optional) + tag to REMOTE. On GitLab the tag starts the release pipeline:
# Docker images, GitLab Release and GitHub Release (after the push mirror syncs the tag).
push_release() {
  local br=${1:-}
  if [[ -n "$br" ]] && ! git -C "$ROOT" push "$REMOTE" "$br"; then
    echo "ERROR: push of $br to $REMOTE failed." >&2
    return 1
  fi
  if ! git -C "$ROOT" push "$REMOTE" "v${VERSION}"; then
    echo "ERROR: push of tag v${VERSION} to $REMOTE failed (no release pipeline)." >&2
    return 1
  fi
  echo "Pushed v${VERSION} to $REMOTE: GitLab CI publishes Docker images and creates the GitLab + GitHub Releases."
}

maybe_docker_push() {
  if [[ ! -f "$ROOT/docker-pushimage.sh" ]]; then
    echo "docker-pushimage.sh not found." >&2
    return 1
  fi
  (cd "$ROOT" && bash ./docker-pushimage.sh)
}

# Local fallbacks for what GitLab CI does anyway; opt-in only.
run_fallbacks() {
  if [[ "$CREATE_GH_RELEASE" == "1" ]]; then
    maybe_gh_release || true
  fi
  if [[ "$PUBLISH_DOCKER" == "1" ]]; then
    maybe_docker_push || true
  fi
}

create_mr_release_to_main() {
  local rb="${RELEASE_BRANCH:-dev}"
  local mb="${MAIN_BRANCH:-main}"
  if ! type -P glab &>/dev/null; then
    echo "Install GitLab CLI (glab) or open a merge request manually: ${rb} -> ${mb}." >&2
    return 1
  fi
  (cd "$ROOT" && command glab mr create --source-branch "$rb" --target-branch "$mb" \
    --title "Release v${VERSION}: merge ${rb} into ${mb}" \
    --description "Merge \`${rb}\` into \`${mb}\` after release **v${VERSION}**." --yes)
}

maybe_merge_release_into_main() {
  local back="$1"
  local rb="${RELEASE_BRANCH:-dev}"
  local mb="${MAIN_BRANCH:-main}"
  if [[ "$back" != "$rb" ]]; then
    echo "Skip merge to $mb: not on $rb (on $back). Set RELEASE_BRANCH or checkout $rb to enable."
    return 0
  fi
  git -C "$ROOT" fetch "$REMOTE" "$rb" "$mb" || {
    echo "ERROR: git fetch $REMOTE $rb $mb failed." >&2
    return 1
  }
  if ! git -C "$ROOT" show-ref --verify --quiet "refs/remotes/$REMOTE/$mb"; then
    echo "$REMOTE/$mb not found; skipping merge to main."
    return 0
  fi

  if [[ "${MERGE_TO_MAIN_VIA_MR:-}" == "1" ]]; then
    echo "MERGE_TO_MAIN_VIA_MR=1: opening MR ${rb} -> ${mb} (skipping direct push to protected main)."
    create_mr_release_to_main
    return $?
  fi

  if git -C "$ROOT" show-ref --verify --quiet "refs/heads/$mb"; then
    git -C "$ROOT" checkout "$mb" || return 1
  else
    git -C "$ROOT" checkout -b "$mb" "$REMOTE/$mb" || return 1
  fi
  if ! git -C "$ROOT" pull --no-edit "$REMOTE" "$mb"; then
    echo "ERROR: could not update local $mb from $REMOTE." >&2
    git -C "$ROOT" checkout "$rb" || true
    return 1
  fi
  if ! git -C "$ROOT" merge --no-ff "$rb" -m "Merge branch '${rb}' into ${mb} (Release v${VERSION})"; then
    echo "ERROR: merge conflict merging $rb into $mb. Resolve on $mb, push, then: git checkout $rb" >&2
    return 1
  fi
  if git -C "$ROOT" push "$REMOTE" "$mb"; then
    git -C "$ROOT" checkout "$rb" || true
    echo "Merged $rb into $mb and pushed to $REMOTE (the push mirror updates GitHub)."
    return 0
  fi

  echo "WARN: push to $REMOTE/$mb failed (branch protection?). Resetting local $mb to match remote and opening an MR." >&2
  git -C "$ROOT" reset --hard "$REMOTE/$mb"
  git -C "$ROOT" checkout "$rb" || true
  create_mr_release_to_main
}

post_push_merge_to_main_prompt() {
  local back="$1"
  local rb="${RELEASE_BRANCH:-dev}"
  local mb="${MAIN_BRANCH:-main}"
  if [[ "$back" != "$rb" ]]; then
    return 0
  fi
  if [[ "$MERGE_RELEASE_TO_MAIN" == "1" ]]; then
    maybe_merge_release_into_main "$back" || true
    return
  fi
  local yn
  yn="$(read_tty "Merge ${rb} into ${mb} and push? (sync default branch with release) [Y/n] ")"
  if [[ -z "$yn" ]] || [[ "$yn" =~ ^[yY] ]]; then
    maybe_merge_release_into_main "$back" || true
  fi
}

# Next patch after first plain semver release heading (top of history below [Unreleased]).
suggest_next_patch_version() {
  local line ma mi pa
  line="$(grep -m1 -E '^## \[v[0-9]+\.[0-9]+\.[0-9]+\]' "$CHANGELOG" || true)"
  [[ -n "$line" ]] || return 1
  if [[ "$line" =~ ^##\ \[v([0-9]+)\.([0-9]+)\.([0-9]+)\] ]]; then
    ma="${BASH_REMATCH[1]}"
    mi="${BASH_REMATCH[2]}"
    pa="${BASH_REMATCH[3]}"
    echo "${ma}.${mi}.$((pa + 1))"
    return 0
  fi
  return 1
}

if [[ -z "$VERSION_RAW" ]] && [[ "$PUBLISH_ONLY" -eq 0 ]]; then
  SUGGEST=""
  if ! SUGGEST="$(suggest_next_patch_version)"; then
    echo "ERROR: Could not infer next version: no ## [vM.m.p] heading found in $CHANGELOG" >&2
    exit 1
  fi
  if has_tty; then
    VERSION_RAW="$(read_tty "Next version [${SUGGEST}]: ")"
    VERSION_RAW="${VERSION_RAW:-$SUGGEST}"
  else
    VERSION_RAW="$SUGGEST"
  fi
fi

VERSION_RAW="${VERSION_RAW#"${VERSION_RAW%%[![:space:]]*}"}"
VERSION_RAW="${VERSION_RAW%"${VERSION_RAW##*[![:space:]]}"}"

VERSION="${VERSION_RAW#v}"
if ! [[ "$VERSION" =~ ^[0-9]+\.[0-9]+\.[0-9]+(-[a-zA-Z0-9.]+)?$ ]]; then
  echo "Version must look like 1.2.10 or 1.2.10-rc1 (got: $VERSION_RAW)" >&2
  exit 1
fi

if [[ "$PUBLISH_ONLY" -eq 1 ]]; then
  if ! grep -qE "^## \\[v${VERSION//./\\.}\\]" "$CHANGELOG"; then
    echo "ERROR: No ## [v$VERSION] section in $CHANGELOG (needed for release notes)." >&2
    exit 1
  fi
  if [[ -f "$DOCKER_CONFIG" ]] && grep -q '^VERSION=' "$DOCKER_CONFIG"; then
    sed -i 's/^VERSION=.*/VERSION=v'"${VERSION}"'/' "$DOCKER_CONFIG"
    echo "Updated $DOCKER_CONFIG: VERSION=v${VERSION}"
  fi
  echo ""
  echo "Post-release for v${VERSION}: tag on ${REMOTE}, optional fallbacks, merge into main."
  pub_br="$(git -C "$ROOT" rev-parse --abbrev-ref HEAD 2>/dev/null || echo "")"
  if git -C "$ROOT" ls-remote --exit-code --tags "$REMOTE" "refs/tags/v${VERSION}" >/dev/null 2>&1; then
    echo "Tag v${VERSION} is already on ${REMOTE}."
  elif git -C "$ROOT" rev-parse -q --verify "refs/tags/v${VERSION}" >/dev/null; then
    push_release || exit 1
  else
    echo "ERROR: tag v${VERSION} exists neither locally nor on ${REMOTE}." >&2
    exit 1
  fi
  run_fallbacks
  if has_tty; then
    post_push_merge_to_main_prompt "$pub_br"
  else
    echo "No /dev/tty: set MERGE_RELEASE_TO_MAIN=1 to merge into main without a prompt."
    if [[ "$MERGE_RELEASE_TO_MAIN" == "1" ]]; then
      maybe_merge_release_into_main "$pub_br" || true
    fi
  fi
  exit 0
fi

if grep -qE "^## \\[v${VERSION//./\\.}\\]" "$CHANGELOG"; then
  echo "ERROR: $CHANGELOG already contains ## [v$VERSION]. Remove it or pick another version." >&2
  exit 1
fi

RELEASE_DATE="$(date +%Y-%m-%d)"

python3 - "$CHANGELOG" "$VERSION" "$RELEASE_DATE" "$DRY_RUN" <<'PY'
import pathlib
import re
import sys

cl_path = pathlib.Path(sys.argv[1])
version = sys.argv[2]
release_date = sys.argv[3]
dry = sys.argv[4] == "1"

text = cl_path.read_text(encoding="utf-8")
# Section breaks are a blank line before/after --- (Keep a Changelog style).
sep = "\n\n---\n\n"
parts = text.split(sep)

idx = None
for i, block in enumerate(parts):
    if block.lstrip().startswith("## [Unreleased]"):
        idx = i
        break

if idx is None:
    print("ERROR: No ## [Unreleased] section found (expected after a --- separator).", file=sys.stderr)
    sys.exit(1)

old = parts[idx].strip()
if "### Major Features" not in old:
    print("ERROR: [Unreleased] must contain ### Major Features.", file=sys.stderr)
    sys.exit(1)

# Body under [Unreleased]: drop the first line (heading)
lines = old.split("\n", 1)
if not lines[0].startswith("## [Unreleased]"):
    print("ERROR: Malformed [Unreleased] block.", file=sys.stderr)
    sys.exit(1)
rest = lines[1].lstrip("\n") if len(lines) > 1 else ""
# The [Unreleased] placeholder stays in [Unreleased]; it must not be copied into the release.
placeholder = "_Add entries here during development; rotate into a dated release section when tagging._"
rest = "\n".join(l for l in rest.split("\n") if l.strip() != placeholder).strip()

new_unreleased = """## [Unreleased]

### Major Features

_Add entries here during development; rotate into a dated release section when tagging._"""

new_release = f"## [v{version}] ({release_date})\n\n{rest}"

parts[idx] = new_unreleased.strip()
parts.insert(idx + 1, new_release.strip())

out = sep.join(parts)

if dry:
    # UTF-8 + LF on every OS (Windows Python would write cp1252 + CRLF).
    sys.stdout.reconfigure(encoding="utf-8", newline="\n")
    sys.stdout.write(out)
    print("\n--- dry-run: file not written ---", file=sys.stderr)
else:
    cl_path.write_text(out, encoding="utf-8", newline="\n")
    print(f"Updated {cl_path}: [Unreleased] -> [v{version}] ({release_date})")
PY

if [[ "$DRY_RUN" -eq 1 ]]; then
  exit 0
fi

if [[ -f "$DOCKER_CONFIG" ]] && grep -q '^VERSION=' "$DOCKER_CONFIG"; then
  sed -i 's/^VERSION=.*/VERSION=v'"${VERSION}"'/' "$DOCKER_CONFIG"
  echo "Updated $DOCKER_CONFIG: VERSION=v${VERSION}"
else
  echo "WARN: $DOCKER_CONFIG missing or has no VERSION= line; skipping Docker config bump." >&2
fi

echo ""
echo "Next steps:"
echo "  git add CHANGELOG.md docker-image.config && git commit -m \"Release v${VERSION}\""
echo "  git tag -a \"v${VERSION}\" -m \"v${VERSION}\""
echo "  git push ${REMOTE} HEAD && git push ${REMOTE} \"v${VERSION}\""
echo "  (GitLab CI then publishes Docker images and creates the GitLab and GitHub Releases.)"
echo "  Then merge ${RELEASE_BRANCH:-dev} into ${MAIN_BRANCH:-main} so the default branch matches the release."
echo ""

if has_tty; then
  ans="$(read_tty "Create git commit and annotated tag v${VERSION} now? [y/N] ")"
  case "${ans}" in
    y|Y|yes|YES)
      git -C "$ROOT" add CHANGELOG.md
      [[ -f "$DOCKER_CONFIG" ]] && git -C "$ROOT" add docker-image.config
      git -C "$ROOT" commit -m "Release v${VERSION}"
      git -C "$ROOT" tag -a "v${VERSION}" -m "v${VERSION}"
      echo "Created commit and tag v${VERSION}."
      PUSHED=0
      ans2="$(read_tty "Push branch and tag to ${REMOTE} ($(git -C "$ROOT" remote get-url "$REMOTE" 2>/dev/null))? [y/N] ")"
      case "${ans2}" in
        y|Y|yes|YES)
          br="$(git -C "$ROOT" rev-parse --abbrev-ref HEAD)"
          push_release "$br" && PUSHED=1
          ;;
        *) echo "Skipped push." ;;
      esac

      if [[ "$PUSHED" -eq 1 ]]; then
        echo ""
        run_fallbacks
        post_push_merge_to_main_prompt "$br"
      fi
      ;;
    *) echo "Skipped commit/tag." ;;
  esac
else
  echo "No /dev/tty: re-run in a real terminal for prompts, or use git/gh/docker manually."
  echo "To finish a pushed tag:  $(basename "$0") ${VERSION} --publish-only"
fi
