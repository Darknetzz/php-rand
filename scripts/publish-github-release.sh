#!/usr/bin/env bash
# Create the GitHub Release for a version tag, with notes from CHANGELOG.md ## [vX.Y.Z].
# Run by the `github-release` GitLab CI job (replaces .github/workflows/release.yml).
# The tag reaches GitHub through the GitLab push mirror, so wait for it first.
# Skips if the release already exists (e.g. created locally by scripts/release.sh).
#
# Usage:
#   ./scripts/publish-github-release.sh <tag> [--dry-run]
# Env:
#   GH_TOKEN / GITHUB_TOKEN   GitHub token with contents:write on GH_REPO
#   GH_REPO                   default Darknetzz/php-rand
#   WAIT_TIMEOUT              seconds to wait for the tag on GitHub (default 900)
set -euo pipefail

TAG="${1:?usage: $0 <tag> [--dry-run]}"
DRY_RUN=0
[[ "${2:-}" == "--dry-run" ]] && DRY_RUN=1

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR/.."

export GH_REPO="${GH_REPO:-Darknetzz/php-rand}"
[[ -n "${GH_TOKEN:-}" || -z "${GITHUB_TOKEN:-}" ]] || export GH_TOKEN="$GITHUB_TOKEN"
WAIT_TIMEOUT="${WAIT_TIMEOUT:-900}"

notes_file="$(mktemp)"
trap 'rm -f "$notes_file"' EXIT
bash "$SCRIPT_DIR/extract_changelog_section.sh" CHANGELOG.md "[$TAG]" >"$notes_file"
if [[ ! -s "$notes_file" ]]; then
  echo "No ## [$TAG] section in CHANGELOG.md." >&2
  exit 1
fi

if [[ "$DRY_RUN" -eq 1 ]]; then
  echo "[dry-run] Would create GitHub release ${TAG} on ${GH_REPO} with notes:"
  echo "-----"
  cat "$notes_file"
  exit 0
fi

command -v gh >/dev/null || { echo "gh CLI required" >&2; exit 1; }

if gh release view "$TAG" >/dev/null 2>&1; then
  echo "GitHub release ${TAG} already exists; nothing to do."
  exit 0
fi

deadline=$((SECONDS + WAIT_TIMEOUT))
until gh api "repos/${GH_REPO}/git/ref/tags/${TAG}" >/dev/null 2>&1; do
  if [[ $SECONDS -ge $deadline ]]; then
    echo "Timed out waiting for tag ${TAG} on GitHub (check the GitLab push mirror)." >&2
    exit 1
  fi
  sleep 15
done

if ! gh release create "$TAG" --title "$TAG" --notes-file "$notes_file" --verify-tag; then
  # Lost a race with a local `gh release create`: fine if it exists now.
  gh release view "$TAG" >/dev/null 2>&1 || exit 1
fi
echo "Done: https://github.com/${GH_REPO}/releases/tag/${TAG}"
