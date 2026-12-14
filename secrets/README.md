# 🏗️ Rindi End-to-End — CPMK-4
- Mata Kuliah: Teknologi Platform
- Pertemuan: 14
- Nama: Maria Rindiani Gonas
- NIM: 26110004
- Kelas: A Sistem Informasi
- Proyek: Rindi

## Cara Menjalankan
### Docker Compose
docker compose up -d --build
# Buka http://localhost:8080

### Kubernetes
kubectl apply -f k8s/
kubectl get pods -n rindi
# Buka http://localhost:30080