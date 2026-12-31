#!/usr/bin/env bash
# Newsbrige production deploy script (runs ON the server, idempotent, fail-safe).
#
#   ./deploy.sh --install        first deployment: git clone + full provisioning
#   ./deploy.sh                 subsequent deployment: git pull + rebuild + migrate
#   ./deploy.sh --check          environment / configuration checks only
#   ./deploy.sh --skip-migrate   skip the migration + seed step
#   ./deploy.sh --help
#
# Safety rules enforced here:
#   - MySQL and Redis are shared server infrastructure. They are NEVER installed,
#     reconfigured, flushed, restarted or uninstalled by this script.
#   - The newsbrige database is never dropped, recreated or overwritten.
#   - No FLUSHALL / FLUSHDB or any Redis global operation is ever issued.
#   - A backup of the newsbrige database is taken before any migration.
#   - If the existing DB account password does not match .env, the deploy stops
#     and reports the mismatch; it never alters an existing account.
#   - No password, API key or credential value is ever printed.
set -Eeuo pipefail

APP_DIR="${APP_DIR:-/opt/newsbrige-business-resource}"
REPO_URL="${REPO_URL:-https://github.com/HelloLocky2023/newsbrige-business-resource.git}"
BRANCH="${BRANCH:-main}"
BACKUP_DIR="${BACKUP_DIR:-/var/backups/newsbrige}"
FPM_SERVICE="${FPM_SERVICE:-php8.3-fpm}"
PHP_SOCKET="${PHP_SOCKET:-/run/php/php8.3-fpm.sock}"
SITE_NAME="newsbrige.conf"
WEB_USER="www-data"
MODE="update"
DO_MIGRATE=1

log()  { printf '[%s] %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$*"; }
ok()   { log "OK   $*"; }
warn() { log "WARN $*"; }
die()  { log "FAIL $*"; exit 1; }

usage() { grep -E '^#   (\./deploy|)' "$0" | sed 's/^#   //'; }

for arg in "$@"; do
    case "$arg" in
        --install) MODE="install" ;;
        --update) MODE="update" ;;
        --check) MODE="check" ;;
        --skip-migrate) DO_MIGRATE=0 ;;
        --help|-h) usage; exit 0 ;;
        *) die "unknown argument: $arg" ;;
    esac
done

DEPLOY_ARGS=("$@")
NEED_REEXEC=0

[[ $EUID -eq 0 ]] || die "run as root (needed for permissions, nginx and php-fpm reload)"

TMPFILES=()
cleanup() { for f in "${TMPFILES[@]:-}"; do [[ -n "${f:-}" ]] && rm -f "$f"; done; return 0; }
trap cleanup EXIT

# ---------------------------------------------------------------- environment
check_environment() {
    log "Checking shared infrastructure (readonly, no install/reconfigure)"
    for cmd in php composer node npm mysql mysqldump redis-cli nginx git curl; do
        command -v "$cmd" >/dev/null 2>&1 || die "missing required command: $cmd"
    done
    systemctl is-active --quiet mysql        || die "MySQL service is not running (shared service will not be started by this script)"
    systemctl is-active --quiet redis-server || die "Redis service is not running (shared service will not be started by this script)"
    systemctl is-active --quiet nginx        || die "Nginx service is not running"
    [[ -S "$PHP_SOCKET" ]] || die "PHP-FPM socket not found: $PHP_SOCKET"
    redis-cli -h 127.0.0.1 -p 6379 ping >/dev/null 2>&1 || die "Redis local connection failed"

    local listening
    listening=$(ss -lnt | awk '$4 ~ /:(3306|33060|6379)$/ {print $4}')
    while IFS= read -r addr; do
        [[ -z "$addr" ]] && continue
        [[ "$addr" == 127.0.0.1:* || "$addr" == "[::1]:"* ]] || die "MySQL/Redis appears exposed on $addr — refusing to deploy"
    done <<< "$listening"
    ok "MySQL / Redis / Nginx / PHP-FPM present and local-only"
}

# ---------------------------------------------------------------- source code
fetch_code() {
    if [[ "$MODE" == "install" ]]; then
        if [[ -d "$APP_DIR/.git" ]]; then
            ok "Git repository already present — reusing it (no re-clone)"
        elif [[ -d "$APP_DIR" ]]; then
            die "$APP_DIR exists but is not a git repository; inspect manually before deploying"
        else
            log "Cloning repository into $APP_DIR"
            git clone --branch "$BRANCH" --depth 1 "$REPO_URL" "$APP_DIR" >/dev/null
            ok "Repository cloned"
        fi
    else
        [[ -d "$APP_DIR/.git" ]] || die "no git repository at $APP_DIR — run with --install first"
    fi
    cd "$APP_DIR"
    log "Updating working tree from origin/$BRANCH"
    # bash reads this script incrementally; if git reset replaces deploy.sh
    # itself, the remainder of THIS run would still be the old code. Detect it
    # and let main() re-exec the freshly checked-out script.
    local before after
    before="$(git hash-object deploy.sh 2>/dev/null || true)"
    git fetch --quiet origin "$BRANCH"
    git reset --hard --quiet "origin/$BRANCH"
    after="$(git hash-object deploy.sh 2>/dev/null || true)"
    [[ -n "$before" && -n "$after" && "$before" != "$after" ]] && NEED_REEXEC=1
    ok "Working tree at $(git rev-parse --short HEAD)"
}

# ---------------------------------------------------------------- .env
read_env_value() {
    # Reads a single value from .env without echoing it.
    local key="$1"
    grep -E "^${key}=" .env | head -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//'
}

check_env_file() {
    [[ -f .env ]] || die ".env is missing at $APP_DIR/.env — create it from .env.example (it is gitignored)"
    local required=(APP_NAME APP_ENV APP_URL APP_KEY DB_CONNECTION DB_HOST DB_DATABASE DB_USERNAME DB_PASSWORD
                    SESSION_DRIVER CACHE_STORE REDIS_HOST REDIS_PORT REDIS_PREFIX)
    for k in "${required[@]}"; do
        grep -qE "^${k}=" .env || die ".env missing required key: $k"
    done
    [[ "$(read_env_value APP_KEY)" == base64:* ]] || die "APP_KEY is not generated"
    [[ "$(read_env_value APP_ENV)" == "production" ]] || warn "APP_ENV is not production"
    [[ "$(read_env_value APP_DEBUG)" == "false" ]] || warn "APP_DEBUG is not false"
    [[ "$(read_env_value DB_HOST)" == "127.0.0.1" ]] || die "DB_HOST must be 127.0.0.1"
    [[ "$(read_env_value DB_USERNAME)" == "newsbrige" ]] || die "DB_USERNAME must be the project account"
    [[ "$(read_env_value REDIS_PREFIX)" == newsbrige:* ]] || die "REDIS_PREFIX must start with newsbrige:"
    grep -qE '^(DB_PASSWORD|AI_API_KEY)=' .env || die ".env missing credential key"
    # Never print the values.
    ok ".env present with all required keys (values hidden)"
}

# Prints the path of a 0600 temp client config. NOTE: this runs in command
# substitution (a subshell), so the CALLER must add the returned path to
# TMPFILES in the parent shell — otherwise cleanup cannot remove it and an
# EXIT trap over an empty array also returns 1 (falsely failing the deploy).
mysql_cnf() {
    local f; f=$(mktemp /tmp/nbdeploy.XXXXXX); chmod 600 "$f"
    printf '[client]\nhost=127.0.0.1\nport=3306\nuser=%s\npassword=%s\n' \
        "$(read_env_value DB_USERNAME)" "$(read_env_value DB_PASSWORD)" > "$f"
    printf '%s' "$f"
}

verify_db_identity() {
    local cnf; cnf=$(mysql_cnf); TMPFILES+=("$cnf")
    local db; db=$(read_env_value DB_DATABASE)
    mysql --defaults-extra-file="$cnf" -Nse "SELECT 1" >/dev/null 2>&1 \
        || { warn "The existing database account does not accept the password in .env."; \
             warn "Per the deployment rules the account was NOT modified. Report this mismatch and confirm before continuing."; \
             die "database account/password mismatch"; }
    mysql --defaults-extra-file="$cnf" -Nse "SELECT 1 FROM information_schema.schemata WHERE schema_name='${db}'" | grep -q 1 \
        || die "database ${db} does not exist; create it manually — this script never creates or overwrites databases"
    local current; current=$(mysql --defaults-extra-file="$cnf" -Nse "SELECT CURRENT_USER()")
    log "Database account verified: ${current}"
    ok "Existing database and account reused unchanged"
}

# ---------------------------------------------------------------- dependencies
install_dependencies() {
    log "Installing PHP dependencies (no global installs)"
    composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev >/dev/null
    ok "Composer dependencies ready"
    log "Building front-end assets"
    if [[ -f package-lock.json ]]; then
        npm ci --no-audit --no-fund >/dev/null
    else
        npm install --no-audit --no-fund >/dev/null
    fi
    npm run build >/dev/null
    [[ -f public/build/manifest.json ]] || die "Vite build did not produce public/build/manifest.json"
    ok "Front-end assets built"
}

# ---------------------------------------------------------------- backup
backup_database() {
    local cnf; cnf=$(mysql_cnf); TMPFILES+=("$cnf")
    local db; db=$(read_env_value DB_DATABASE)
    mkdir -p "$BACKUP_DIR"; chmod 750 "$BACKUP_DIR"
    local out="$BACKUP_DIR/${db}_$(date '+%Y%m%d_%H%M%S').sql.gz"
    local err; err=$(mktemp /tmp/nbdeployerr.XXXXXX); chmod 600 "$err"; TMPFILES+=("$err")
    log "Backing up ${db} before any migration"
    if mysqldump --defaults-extra-file="$cnf" \
        --single-transaction --quick --routines --triggers --events \
        --no-tablespaces --default-character-set=utf8mb4 --hex-blob "$db" 2>"$err" | gzip > "$out"; then
        [[ -s "$out" ]] || die "backup produced an empty file"
        chmod 600 "$out"
        ok "Backup written: ${out} ($(du -h "$out" | cut -f1))"
        # MySQL 8.4 emits a benign PROCESS-privilege warning for the project
        # account even with --no-tablespaces. Surface any OTHER diagnostic.
        local extra
        extra=$(sed -E 's/(password=)[^[:space:]]+/\1<redacted>/Ig' "$err" \
                | grep -viE 'PROCESS privilege|when trying to dump tablespaces' || true)
        [[ -z "$extra" ]] || warn "mysqldump diagnostics: ${extra}"
    else
        rm -f "$out"
        sed -E 's/(password=)[^[:space:]]+/\1<redacted>/Ig' "$err" >&2 || true
        die "backup failed — aborting before migration, existing data untouched"
    fi
    # Retention: only this project's own backup files.
    find "$BACKUP_DIR" -maxdepth 1 -type f -name "${db}_*.sql.gz" -mtime +30 -delete 2>/dev/null || true
}

run_migrations() {
    [[ "$DO_MIGRATE" -eq 1 ]] || { warn "migrations skipped by --skip-migrate"; return; }
    backup_database
    log "Running Laravel migrations (additive only)"
    php artisan migrate --force --no-interaction
    ok "Migrations applied"
    log "Seeding idempotent initial data (admin, categories, config, releases, content)"
    php artisan db:seed --force --no-interaction
    ok "Seeders complete"
}

# ---------------------------------------------------------------- caches / perms
optimize_and_permissions() {
    log "Clearing and rebuilding caches (project-scoped Redis prefix only)"
    php artisan config:clear >/dev/null
    php artisan route:clear >/dev/null
    php artisan view:clear >/dev/null
    # NEVER run `artisan cache:clear`: Laravel's RedisStore::flush() issues
    # FLUSHDB, which would wipe other projects sharing this Redis instance.
    # Instead invalidate only this project's own site-config cache keys.
    log "Invalidating only Newsbrige site-config cache keys"
    local k
    while IFS= read -r k; do
        if [[ -n "$k" ]]; then
            redis-cli -h 127.0.0.1 -p 6379 DEL "$k" >/dev/null || true
        fi
    done < <(redis-cli -h 127.0.0.1 -p 6379 --scan --pattern '*newsbrige*site-config*' 2>/dev/null || true)
    ok "Project cache keys invalidated"
    php artisan config:cache >/dev/null
    php artisan route:cache >/dev/null
    php artisan view:cache >/dev/null
    ok "Caches rebuilt"

    chown -R "${WEB_USER}:${WEB_USER}" storage bootstrap/cache
    find storage bootstrap/cache -type d -exec chmod 775 {} \;
    find storage bootstrap/cache -type f -exec chmod 664 {} \;
    # The blanket chown/chmod above also touches the admin credentials file on
    # every update deploy (ensure_admin_credentials only runs on --install).
    # Reclaim it every time so it never becomes www-data-readable 664.
    local cred="$APP_DIR/storage/app/admin-credentials.txt"
    if [[ -f "$cred" ]]; then
        chown root:root "$cred"
        chmod 600 "$cred"
    fi
    [[ -L public/storage ]] || php artisan storage:link >/dev/null 2>&1 || true
    ok "Permissions set for storage/ and bootstrap/cache/"
}

# The AdminUserSeeder never prints or stores a generated password. On the first
# install, set a strong one and write it to a root-only, gitignored file. An
# existing account that has already been used is never overwritten.
ensure_admin_credentials() {
    [[ "$MODE" == "install" ]] || return 0
    local cred="$APP_DIR/storage/app/admin-credentials.txt"
    if [[ -f "$cred" ]]; then
        ok "Admin credentials file already present (untouched)"
        return 0
    fi
    local cnf; cnf=$(mysql_cnf); TMPFILES+=("$cnf")
    local db; db=$(read_env_value DB_DATABASE)
    local pending
    # "Never logged in and active" is the reliable signal for a freshly seeded
    # account. Do not compare created_at with NOW(): Laravel stores UTC while
    # MySQL NOW() uses the server's local time zone. -D selects the project DB.
    local err; err=$(mktemp /tmp/nbdeployerr.XXXXXX); chmod 600 "$err"; TMPFILES+=("$err")
    pending=$(mysql --defaults-extra-file="$cnf" -D "$db" -Nse \
        "SELECT COUNT(*) FROM admin_user WHERE last_login_at IS NULL AND status = 'ACTIVE'" 2>"$err" || echo 0)
    if [[ -s "$err" ]]; then
        warn "admin lookup diagnostics: $(sed -E 's/(password=)[^[:space:]]+/\1<redacted>/Ig' "$err" | head -2)"
    fi
    if [[ "$pending" != "1" ]]; then
        warn "Admin account already in use; password left unchanged. Reset with 'php artisan admin:password' if needed."
        return 0
    fi
    local pw
    pw=$(openssl rand -base64 36 | tr -dc 'A-Za-z0-9#@%+=_' | head -c 24)
    printf '%s' "$pw" | php artisan admin:password --email=admin@newsbrige.com >/dev/null
    umask 077
    {
        printf 'Newsbrige admin initial credentials (root-only, generated at deploy)\n'
        printf 'URL: https://newsbrige.com/admin\n'
        printf 'Email: admin@newsbrige.com\n'
        printf 'Password: %s\n' "$pw"
        printf 'Change this password at /admin/password after first login.\n'
    } > "$cred"
    chmod 600 "$cred"; chown root:root "$cred"
    ok "Admin initial credentials written to ${cred} (value never logged)"
}

configure_nginx() {
    local src="$APP_DIR/deploy/nginx/${SITE_NAME}"
    local dst="/etc/nginx/sites-available/${SITE_NAME}"
    [[ -f "$src" ]] || die "nginx config not found in repository: $src"
    if [[ -f "$dst" ]] && cmp -s "$src" "$dst"; then
        ok "Nginx site config unchanged"
    else
        cp "$src" "$dst"
        ln -sfn "$dst" "/etc/nginx/sites-enabled/${SITE_NAME}"
        ok "Nginx site config installed"
    fi
    nginx -t >/dev/null 2>&1 || die "nginx -t failed — existing sites were not modified"
    systemctl reload nginx
    systemctl restart "$FPM_SERVICE"
    ok "PHP-FPM restarted and Nginx reloaded"
}

health_check() {
    local host="newsbrige.com"
    local code
    for path in "/" "/admin/login" "/templates" "/tools-resources" "/case-studies" \
                "/sitemap.xml" "/robots.txt" "/about-us" "/contact"; do
        code=$(curl -sS -o /dev/null -w '%{http_code}' --max-time 20 \
                    -H "Host: ${host}" "http://127.0.0.1${path}" 2>/dev/null || echo 000)
        [[ "$code" == "200" ]] || die "health check failed: ${path} returned ${code}"
        ok "HTTP 200 ${path}"
    done
    # RSS is deliberately hidden; fail the deploy if it becomes public again.
    code=$(curl -sS -o /dev/null -w '%{http_code}' --max-time 20 \
                -H "Host: ${host}" "http://127.0.0.1/rss.xml" 2>/dev/null || echo 000)
    [[ "$code" == "404" ]] || die "RSS endpoint must stay hidden: /rss.xml returned ${code}"
    ok "HTTP 404 /rss.xml (RSS hidden)"
    code=$(curl -sS -o /dev/null -w '%{http_code}' --max-time 20 \
                -H "Host: ${host}" "http://127.0.0.1/this-page-does-not-exist" 2>/dev/null || echo 000)
    [[ "$code" == "404" ]] || die "404 handling failed (got ${code})"
    ok "HTTP 404 for unknown path"
}

main() {
    log "Newsbrige deploy starting (mode=${MODE})"
    check_environment
    [[ "$MODE" == "check" ]] && { ok "check mode complete"; exit 0; }
    fetch_code
    if [[ "$NEED_REEXEC" == "1" ]]; then
        log "deploy.sh was updated by git — restarting with the new version"
        exec bash "$APP_DIR/deploy.sh" "${DEPLOY_ARGS[@]}"
    fi
    check_env_file
    verify_db_identity
    install_dependencies
    run_migrations
    optimize_and_permissions
    ensure_admin_credentials
    configure_nginx
    health_check
    log "DEPLOY SUCCESS — no shared service modified, no data dropped, no Redis flush"
}

main "$@"
