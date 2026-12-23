# phprand

![php-rand social preview](images/social-preview.png)

A comprehensive collection of useful developer tools built with PHP and modern web technologies.

**Demo:** [https://rand.demo.roste.org/](https://rand.demo.roste.org/)

> [!WARNING]  
> Disclaimer: Please do not host this tool on a publicly accessible server. It most likely contains security vulnerabilities.

![Rand](images/image2.png)

## Features

### Generators
- Number generator
- String generator
- Passphrase generator (diceware-style, EFF wordlist)
- Image generator (built into this repository)
- Colour generator (random colours and palettes with locks)
- QR Code generator
- ID generator and timestamp decoder (ULID, UUID v1/v6/v7, Snowflake)
- Spin the wheel
- Dice roller (with dice notation: 2d6+3, 4d6kh3, d%)
- Coin flip
- Card draw
- Magic 8-ball / yes-no answer
- Placeholder data (lorem ipsum, fake names/emails/IPs as text, CSV or JSON)
- List shuffler (shuffle, pick winners, split into teams)

### Cryptography
- OpenSSL (AES encryption/decryption)
- Hashing (SHA512, SHA256, SHA1, MD5, and more)
- ROT cipher
- JWT inspector
- Private/public key tools
- SSH key generator
- CSR generator
- PEM/OpenSSH converter
- Crypto diagnostics
- Password strength checker (zxcvbn, runs in the browser)

### Encoding & Decoding
- Base converters
- Binary/hexadecimal
- URL encoding/decoding
- HTML entities encode/decode

### Text & Data
- String tools (trim, reverse, shuffle, case conversion, etc.)
- Serialization (JSON, YAML, XML)
- Markdown editor (client-side live preview)
- Text to letter images (text/Markdown to HTML with one PNG per letter, optional random image names; ZIP or single file)
- Minify (CSS and JavaScript)
- Metaphone (phonetic key generation)
- Brainfuck converter
- Unit converter (volume, length, weight, temperature, energy, area, speed, time, power, data, pressure, angle)
- Currency converter

### Networking
- DNS lookup (hostname/IP resolution)
- CIDR to IP range
- IP range to CIDR conversion
- Subnet mask calculator
- IP to hexadecimal converter

### Comparison & Analysis
- Levenshtein distance (with tunable costs)
- Diff viewer (pure PHP, colorized output)
- Regex tester

### Miscellaneous
- Calculator (basic arithmetic)
- Datetime tools (time unit conversion, timezone selector)
- Browser client inspector (capabilities, optional permissions/WebRTC/public IP probes)
- Crontab helper
- ShellCheck (shell script linting)
- Chmod calculator (checkboxes ↔ octal ↔ symbolic)

## Installation

### Docker (Recommended)

The published image and `Dockerfile` use **PHP 8.6** with **GMP**, **OpenSSH client** (`ssh-keygen`), and the extensions listed in the Dockerfile.

#### Pull from Docker Hub
```bash
# Pull latest stable image (release tags)
docker pull darknetz/php-rand:latest

# Pull rolling dev image (updated on every push to dev)
docker pull darknetz/php-rand:dev
# alias: darknetz/php-rand:develop

# Run container (replace 12345 with your desired port)
docker run -d -p 12345:80 --name php-rand darknetz/php-rand:latest
```

#### Docker Compose
```yaml
services:
  phprand:
    image: darknetz/php-rand:latest
    container_name: php-rand
    ports:
      - "12345:80"  # replace 12345 with your desired port
    restart: unless-stopped
```

#### Build from Dockerfile
```bash
# Clone repo
git clone https://github.com/Darknetzz/php-rand.git && cd php-rand

# Build image
docker build --no-cache -t php-rand .

# Run container (replace 12345 with your desired port)
docker run -d -p 12345:80 --name php-rand php-rand
```

### Manual Installation (Without Docker)

Requirements:
- PHP 8.6+ with extensions: mbstring, mcrypt, gd, yaml, xml, gmp
- Web server (Apache, Nginx, etc.) with PHP support
- Composer (for dependency management)

```bash
# Install system dependencies (Ubuntu/Debian)
sudo apt install -y php8.6-common php8.6-mbstring php8.6-mcrypt php8.6-gd php8.6-yaml php8.6-xml php8.6-gmp

# Clone repository (assuming webroot is /var/www/html)
cd /var/www/html
git clone https://github.com/Darknetzz/php-rand.git
cd php-rand

# Install Composer dependencies
composer install
```

Open your browser and visit `http://<webserver>/php-rand`

## Production Performance Guidance

For production deployments, enable HTTP compression and strong cache headers for static assets.

### Nginx (gzip + brotli + cache headers)

```nginx
# Compression
gzip on;
gzip_comp_level 5;
gzip_min_length 1024;
gzip_vary on;
gzip_proxied any;
gzip_types text/plain text/css application/javascript application/json application/xml image/svg+xml;

# If ngx_brotli is installed:
brotli on;
brotli_comp_level 5;
brotli_types text/plain text/css application/javascript application/json application/xml image/svg+xml;

# Static assets: long cache
location ~* \.(?:css|js|png|jpg|jpeg|gif|svg|webp|ico|woff2?)$ {
    expires 30d;
    add_header Cache-Control "public, max-age=2592000, immutable";
}

# HTML/PHP responses: short/no cache
location ~* \.(?:html|php)$ {
    add_header Cache-Control "no-cache, must-revalidate";
}
```

### Apache (.htaccess or vhost)

```apache
<IfModule mod_deflate.c>
  AddOutputFilterByType DEFLATE text/plain text/html text/css application/javascript application/json application/xml image/svg+xml
</IfModule>

<IfModule mod_brotli.c>
  AddOutputFilterByType BROTLI_COMPRESS text/plain text/html text/css application/javascript application/json application/xml image/svg+xml
</IfModule>

<IfModule mod_expires.c>
  ExpiresActive On
  ExpiresByType text/css "access plus 30 days"
  ExpiresByType application/javascript "access plus 30 days"
  ExpiresByType image/png "access plus 30 days"
  ExpiresByType image/jpeg "access plus 30 days"
  ExpiresByType image/svg+xml "access plus 30 days"
</IfModule>

<IfModule mod_headers.c>
  <FilesMatch "\.(css|js|png|jpg|jpeg|gif|svg|webp|ico|woff|woff2)$">
    Header set Cache-Control "public, max-age=2592000, immutable"
  </FilesMatch>
  <FilesMatch "\.(php|html)$">
    Header set Cache-Control "no-cache, must-revalidate"
  </FilesMatch>
</IfModule>
```

Notes:
- Use content-hashed filenames (`app.abc123.js`) for truly immutable caching.
- Keep HTML dynamic/short-lived so new releases are discovered quickly.

## Documentation

For detailed documentation, feature guides, and implementation details, see:
- [CHANGELOG](CHANGELOG.md) - Version history and feature updates
- [README](docs/README.md) - Detailed feature documentation
- [IMPLEMENTATION_SUMMARY](docs/IMPLEMENTATION_SUMMARY.md) - Technical implementation details
- [VISUAL_GUIDE](docs/VISUAL_GUIDE.md) - UI/UX design documentation
- [RANDOM_BUTTON_FEATURE](docs/RANDOM_BUTTON_FEATURE.md) - Random data generation feature guide

## Release Workflow

Use the interactive release helper:

```bash
./scripts/release.sh 1.2.10
```

What it does:
- rotates `CHANGELOG.md` from `## [Unreleased]` into `## [vX.Y.Z] (YYYY-MM-DD)`
- recreates a fresh `Unreleased` template
- sets `VERSION=vX.Y.Z` in `docker-image.config` so local Docker builds match the release
- creates a release commit and annotated tag (`vX.Y.Z`; commit includes `CHANGELOG.md` and `docker-image.config`)
- optionally pushes branch + tag to `origin` (the GitLab project) after an explicit confirmation prompt. GitHub is a read-only push mirror and gets them from GitLab.
- the tag starts the GitLab release pipeline: `docker-release` publishes the Docker Hub / GHCR images, `gitlab-release` creates the GitLab Release, and `github-release` creates the GitHub Release once the mirror has synced the tag (`scripts/publish-github-release.sh`)
- then prompts to **merge `dev` into `main` and push** (default **Y**) so the default branch matches the release line; override branch names with `RELEASE_BRANCH` / `MAIN_BRANCH` if needed
- if you tagged but skipped the push or merge: `./scripts/release.sh 1.2.10 --publish-only` (pushes the tag if `origin` lacks it, then offers the merge when run from `dev`)

### Docker images

**Primary (GitLab CI):** `origin`, `git@gitlab.roste.org:kriss/php-rand.git` — push branch `dev` for rolling `:dev`/`:develop`, or a version tag (`vX.Y.Z`) for `:latest` + version tags. Set CI/CD variables `DOCKERHUB_USERNAME`, `DOCKERHUB_TOKEN`, and `GITHUB_TOKEN` (GHCR) on the GitLab project. Runner must allow Docker-in-Docker (privileged).

**Local fallback** (optional; GitHub Actions are not used):

```bash
./docker-pushimage.sh --dev                 # :dev + :develop (demo / tip of branch)
./docker-pushimage.sh                       # :latest + :vX.Y.Z from docker-image.config
./docker-pushimage.sh --release 1.4.1       # VERSION override
./docker-pushimage.sh --dev --dry-run       # plan only
```

Credentials: `DOCKERHUB_USERNAME` / `DOCKERHUB_TOKEN` and optional `GITHUB_TOKEN` in `.env.local` (see `.env.example`). `SKIP_DOCKERHUB=1` or `SKIP_GHCR=1` to publish to one registry only. When a registry is enabled, login/push failure aborts the script so Hub and GHCR stay in sync.

### Rolling `dev-latest` release

Every push of `dev` to `origin` (GitLab) runs the `dev-latest` GitLab CI job (`scripts/publish-dev-latest.sh`). It recreates the **Dev Latest** pre-release on GitHub and updates the GitLab release of the same name, with the `dev-latest` tag moved to the new commit on GitHub and GitLab. The notes link the commit and the `:dev` Docker image and include the `[Unreleased]` changelog section. `dev` reaches GitHub through the GitLab push mirror: the job waits up to 10 minutes for it, and skips if GitHub `dev` is already newer.

Setup on the GitLab project: the GitHub token (`GH_TOKEN`, or `GITHUB_TOKEN`) needs `contents:write` (classic PAT: `repo`), and **Settings → CI/CD → Job token permissions → Allow Git push requests** must be on so the job can move the GitLab tag. Locally: `./scripts/publish-dev-latest.sh --dry-run` prints the notes; without `--dry-run` it publishes using your `gh` login and the `origin` remote (GitLab release notes are only updated in CI).

Older clones that installed the retired local pre-push Docker hook can clear it with `./scripts/install-git-hooks.sh`.

**Why GitHub might still show an older “Latest” release:** the badge uses **GitHub Releases**, not tags only. Check the `github-release` job of the tag pipeline (it fails if the mirror never brings the tag to GitHub), or create the release with `CREATE_GH_RELEASE=1 ./scripts/release.sh X.Y.Z --publish-only`.

Environment toggles:
- `MERGE_RELEASE_TO_MAIN=1` — after push, merge `dev` into `main` and push (non-interactive)
- `MERGE_TO_MAIN_VIA_MR=1` — open a GitLab merge request `dev` → `main` with `glab` instead of pushing `main` directly
- `CREATE_GH_RELEASE=1` — fallback: run `gh release create` locally (skipped if the release already exists)
- `PUBLISH_DOCKER=1` — fallback: run `./docker-pushimage.sh` locally
- `REMOTE` — remote to push to (default `origin`)

Common options:
- `./scripts/release.sh --help` to show usage
- `./scripts/release.sh 1.2.10 --dry-run` to preview actions only
- `./scripts/release.sh 1.2.10 --publish-only` to push an existing tag and merge into `main`

Other release helpers (run from repo root):

- **`scripts/extract_changelog_section.sh`** — Prints one `CHANGELOG.md` section by heading title (from `## <title>` through the next `## [` line). Example: `./scripts/extract_changelog_section.sh CHANGELOG.md "[v1.2.10]"`. Use `--dry-run` to verify the heading exists without printing the body. Requires [ripgrep](https://github.com/BurntSushi/ripgrep) (`rg`) for `--dry-run`.

- **`scripts/update-release-descriptions.php`** — For each `## [vX.Y.Z]` block in `CHANGELOG.md`, runs `gh release edit <tag> --notes-file …` so existing GitHub Releases match the changelog (useful after editing old sections). Requires the [GitHub CLI](https://cli.github.com/) authenticated for this repo. Use `php scripts/update-release-descriptions.php --dry-run` to list what would be updated without calling the API.

## Key Features

### Number Generator Notes

- Digit mode supports up to 50 digits.
- For values above the native PHP integer range on the current server, generation uses **GMP** (including `gmp_prob_prime` for primality). Supported large-digit types include `any`, `odd`, `even`, `palindromic`, `prime`, and `composite`.
- `square` and `fibonacci` still require native integer ranges and are not available for digit ranges above that limit.

### 🎲 Smart Random Data Generation
Automatic random data buttons for all input fields with context-aware detection:
- Calculator inputs get math expressions
- Networking fields get IP addresses or CIDR notation
- Email fields get email addresses
- And 20+ other context-specific generators

### 🌍 UTF-8 Support
Full UTF-8 character encoding support across all modules for international text handling.

### 📚 Comprehensive Documentation
All functions include PHPDoc comments with descriptions, parameters, return types, and usage examples.

### 🎨 Modern UI/UX
- Dark theme with gradient accents
- Responsive Bootstrap-based layout
- Split input/output designs
- Smooth animations and visual feedback
- Copy-to-clipboard functionality

## Architecture

- **Backend:** PHP 8.6+ with modular design (Docker image: PHP 8.6)
- **Frontend:** Vanilla JavaScript, jQuery, Bootstrap 5, Tabler UI
- **Dependencies:** Composer-managed (minify utilities)
- **Extensible:** Easy to add new tools by creating new modules

## License

See LICENSE file in the repository.

## Support

For bugs, feature requests, or questions, please visit the [GitHub repository](https://github.com/Darknetzz/php-rand).
