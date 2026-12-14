#!/bin/sh
BACKUP_FILE=/backup/backup_$(date +%Y%m%d_%H%M%S).sql.gz
PGPASSWORD=$(cat /run/secrets/db_password) pg_dump -h db -U rindi_user -d rindi_db | gzip > $BACKUP_FILE
find /backup -name "backup_*.sql.gz" -mtime +7 -delete
echo "Backup Rindi selesai: $BACKUP_FILE"