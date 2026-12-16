# Kebijakan Keamanan

## Melaporkan Celah

Jangan membuka issue publik untuk masalah keamanan. Laporkan secara privat ke pemilik repositori
dengan deskripsi, langkah reproduksi, dan dampaknya.

## Data Sensitif

- `.env` (kredensial database, `APP_KEY`) tidak boleh di-commit.
- `vendor/`, `node_modules/`, dan file build tidak termasuk repositori.
- Proyek ini aplikasi latihan; jangan pakai kredensial produksi di sini.
