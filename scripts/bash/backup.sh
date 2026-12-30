#!/usr/bin/env bash
# Newsbrige project-only database backup.
# Backs up the single `newsbrige` database; never touches other databases,
# the MySQL/Redis services, or any Redis data. Credentials come from .env only.
set -Eeuo pipefail
APP_DIR="${APP_DIR:-/opt/newsbrige-business-resource}"
BACKUP_DIR="${BACKUP_DIR:-/var/backups/newsbrige}"
RETENTION_DAYS="${BACKUP_RETENTION_DAYS:-30}"
cd "$APP_DIR"
[[ -f .env ]] || { echo "FAIL .env missing"; exit 1; }

get() { grep -E "^$1=" .env | head -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//'; }
DB="$(get DB_DATABASE)"; USER="$(get DB_USERNAME)"; PASS="$(get DB_PASSWORD)"
[[ "$DB" == "newsbrige" ]] || { echo "FAIL refusing to back up a non-project database"; exit 1; }

CNF=$(mktemp /tmp/nbbackup.XXXXXX); chmod 600 "$CNF"
trap 'rm -f "$CNF"' EXIT
printf '[client]\nhost=127.0.0.1\nport=3306\nuser=%s\npassword=%s\n' "$USER" "$PASS" > "$CNF"

mkdir -p "$BACKUP_DIR"; chmod 750 "$BACKUP_DIR"
OUT="$BACKUP_DIR/${DB}_$(date '+%Y%m%d_%H%M%S').sql.gz"
if mysqldump --defaults-extra-file="$CNF" --single-transaction --quick \
    --routines --triggers --events --no-tablespaces \
    --default-character-set=utf8mb4 --hex-blob \
    "$DB" | gzip > "$OUT"; then
    [[ -s "$OUT" ]] || { rm -f "$OUT"; echo "FAIL empty backup"; exit 1; }
    chmod 600 "$OUT"
    echo "[$(date '+%F %T')] OK backup: $OUT ($(du -h "$OUT" | cut -f1))"
else
    rm -f "$OUT"; echo "FAIL mysqldump"; exit 1
fi
# Only this project's own dated backup files are eligible for deletion.
find "$BACKUP_DIR" -maxdepth 1 -type f -name "${DB}_*.sql.gz" -mtime "+${RETENTION_DAYS}" -delete 2>/dev/null || true
