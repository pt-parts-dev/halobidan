# Production Readiness (Audit Singkat)

## Status Saat Ini

- Aplikasi sudah Laravel modern dan siap ditingkatkan.
- Database sudah diarahkan ke PostgreSQL.
- Rate limit login sudah ada.
- PWA dan asset sudah dirapikan.

## Perbaikan yang Sudah Diterapkan

1. Default cache di config diarahkan ke Redis (`config/cache.php`).
2. Default session di config diarahkan ke Redis (`config/session.php`).
3. Default queue di config diarahkan ke Redis (`config/queue.php`).
4. Fallback queue batching dan failed jobs diarahkan ke PostgreSQL, bukan SQLite (`config/queue.php`).
5. `.env.example` diperbarui untuk baseline production (Redis + cookie secure).

> Catatan: nilai di `.env` aktif tetap menjadi sumber utama. Jadi perubahan default config tidak akan mengubah behavior jika `.env` sudah set nilai lain.

## Rekomendasi Tahap Lanjut (Prioritas)

1. Aktifkan Redis di environment production.
2. Jalankan queue worker terpisah (Supervisor/systemd/container).
3. Pindahkan `FILESYSTEM_DISK` ke object storage (S3 compatible) untuk file upload.
4. Aktifkan log harian (`LOG_STACK=daily`) + retensi.
5. Tambah PostgreSQL read-replica untuk trafik baca tinggi.
6. Tambah monitoring: error rate, slow query, queue latency, disk, memory.

## Nilai `.env` Baseline Production (Contoh)

```env
APP_ENV=production
APP_DEBUG=false

DB_CONNECTION=pgsql

CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

SESSION_SECURE_COOKIE=true
LOG_CHANNEL=stack
LOG_STACK=daily
LOG_LEVEL=info
```

