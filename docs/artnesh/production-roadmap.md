# Artnesh Production Roadmap

Update terakhir: 11 Juni 2026, 23:59 WIB

Misi: push ke GitHub, otomatis deploy, lalu ada notifikasi kalau gagal.

## Status

| Area | Status |
| --- | --- |
| Infrastruktur | 100% |
| Supabase | 100% |
| Backend API | 70% |
| Frontend | 0% |
| Auto-deploy | 0% |
| Notifikasi | 0% |
| Rebrand panel | 40% |
| Keamanan | 50% |

## Yang Sudah Beres

| Item | Detail | URL |
| --- | --- | --- |
| VPS Contabo | vmi3275470, Ubuntu 24, 4 CPU / 8GB | 161.97.156.23 |
| DNS | `@`, `deploy`, `*` wildcard ke VPS | Hostinger |
| Panel deploy | Coolify v4 plus SSL otomatis | https://deploy.artnesh.cloud |
| Firewall Contabo | 22, 80, 443, 8000 terbuka | panel Contabo |
| Supabase | Postgres, Auth, Storage, MinIO internal | https://supabase.artnesh.cloud |
| Backend config | Dockerfile, domain API, DATABASE_URL ke Supabase | belum live |
| Rebrand UI | Branding dan navbar lokal | folder `deploy.artnesh/coolify` |

## Checklist Sisa

### P0 - Blocker

- Bedah log build backend yang gagal.
- Pastikan server tetap reachable dari luar.
- Backend live di `https://api.artnesh.cloud` dan `/health` mengembalikan 200.

### P1 - Push, Auto Deploy, Notifikasi

- Buat app frontend di Deploy: repo sama, base dir `/frontend`, static site, publish `dist`.
- Set domain frontend ke `https://artnesh.cloud`.
- Set `VITE_API_BASE_URL=https://api.artnesh.cloud`.
- Pasang GitHub App/webhook agar push ke `main` otomatis deploy.
- Aktifkan notifikasi gagal deploy, minimal Telegram atau email.
- Test end-to-end dengan commit kecil.

### P2 - Beres-Beres

- Hapus app duplikat `yourspace-DUPLIKAT-boleh-dihapus`.
- Hapus rule `allow-8000` di firewall Contabo setelah dashboard cukup lewat domain.
- Tambahkan backup otomatis untuk database Deploy dan Supabase Postgres.
- Push rebrand Deploy ke `github.com/artnesh06/deploy`.

### P3 - Nice To Have

- Pasang rebrand panel ke VPS.
- Tambah MinIO standalone kalau Supabase Storage kurang.
- Tambah uptime monitoring.

## Catatan Teknis

- Backend: FastAPI, SQLAlchemy, Dockerfile, port 8000, healthcheck `/health`.
- Database: Postgres Supabase via network internal, jangan pakai `127.0.0.1` di env container.
- Frontend: Vite static build. `VITE_API_BASE_URL` dibaca saat build, jadi perubahan API URL perlu rebuild.
- CORS backend harus mengizinkan `https://artnesh.cloud`.

## Link Cepat

- Deploy panel: https://deploy.artnesh.cloud
- Supabase Studio: https://supabase.artnesh.cloud
- YourSpace repo: https://github.com/artnesh06/yourspace
- Deploy repo: https://github.com/artnesh06/deploy
