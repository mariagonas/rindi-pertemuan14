# 📖 Panduan Cadangan & Pemulihan - Rindi
- Jadwal: Setiap hari pukul 02.00 Asia/Makassar
- Lokasi: folder backup/
- Format: backup_TANGGAL_WAKTU.sql.gz
- Retensi: 7 hari
- Cara Backup Manual: kubectl create job --from=cronjob/backup-cron backup-manual -n rindi
- Cara Restore: gunzip -c backup/backup_xxx.sql.gz | psql -h localhost -U rindi_user -d rindi_db