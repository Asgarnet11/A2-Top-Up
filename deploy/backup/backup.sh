#!/usr/bin/env bash
# Encrypted Database Backup Script for A2 Topup Game
# Conforming to docs/SECURITY.md Section 2 (Control 14) & Section 4.5

set -euo pipefail

BACKUP_DIR="${BACKUP_DIR:-/var/backups/a2topup}"
PROJECT_ROOT="${PROJECT_ROOT:-/var/www/a2topup}"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
BACKUP_FILE="${BACKUP_DIR}/a2topup_db_${TIMESTAMP}.sql.gz.enc"

# Read DB credentials from .env if not explicitly set in environment
if [ -f "${PROJECT_ROOT}/.env" ]; then
    DB_USER=$(grep -E '^database\.default\.username' "${PROJECT_ROOT}/.env" | cut -d '=' -f2 | tr -d ' "')
    DB_PASS=$(grep -E '^database\.default\.password' "${PROJECT_ROOT}/.env" | cut -d '=' -f2 | tr -d ' "')
    DB_NAME=$(grep -E '^database\.default\.database' "${PROJECT_ROOT}/.env" | cut -d '=' -f2 | tr -d ' "')
    DB_HOST=$(grep -E '^database\.default\.hostname' "${PROJECT_ROOT}/.env" | cut -d '=' -f2 | tr -d ' "')
    BACKUP_KEY=$(grep -E '^BACKUP_ENCRYPTION_KEY' "${PROJECT_ROOT}/.env" | cut -d '=' -f2 | tr -d ' "' || true)
fi

DB_USER="${DB_USER:-a2_topup}"
DB_PASS="${DB_PASS:-}"
DB_NAME="${DB_NAME:-a2_topup}"
DB_HOST="${DB_HOST:-127.0.0.1}"
BACKUP_KEY="${BACKUP_KEY:-A2TopUpSuperSecretBackupKey2026}"

mkdir -p "${BACKUP_DIR}"
chmod 700 "${BACKUP_DIR}"

echo "[$(date)] Starting encrypted database backup for ${DB_NAME}..."

# Export, compress, and AES-256-CBC encrypt database in a single streaming pipeline
mysqldump \
    --host="${DB_HOST}" \
    --user="${DB_USER}" \
    --password="${DB_PASS}" \
    --single-transaction \
    --quick \
    --routines \
    --triggers \
    --default-character-set=utf8mb4 \
    "${DB_NAME}" \
    | gzip -9 \
    | openssl enc -aes-256-cbc -salt -pbkdf2 -iter 100000 -pass pass:"${BACKUP_KEY}" -out "${BACKUP_FILE}"

chmod 600 "${BACKUP_FILE}"

echo "[$(date)] Backup completed successfully: ${BACKUP_FILE} ($(du -h "${BACKUP_FILE}" | cut -f1))"

# Prune backups older than 30 days
find "${BACKUP_DIR}" -type f -name "a2topup_db_*.sql.gz.enc" -mtime +30 -delete
echo "[$(date)] Old backups older than 30 days cleaned up."

# -----------------------------------------------------------------------------
# RESTORE INSTRUCTION:
# To decrypt and restore this backup:
# openssl enc -d -aes-256-cbc -pbkdf2 -iter 100000 -pass pass:"${BACKUP_KEY}" -in /path/to/backup.sql.gz.enc \
#   | gunzip \
#   | mysql -h 127.0.0.1 -u a2_topup -p a2_topup
# -----------------------------------------------------------------------------

