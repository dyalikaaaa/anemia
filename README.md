# SIM ANEMIA

Website berbasis **PHP Native** dan **MySQL** untuk pengelolaan data parameter darah (`Hemoglobin`, `Hematokrit`, `MCV`, `MCH`, `MCHC`) serta riwayat diagnosis anemia sesuai laporan proyek mata kuliah Basis Data.

## Struktur Folder
- `config/koneksi.php` — Koneksi PDO ke MySQL (`db_anemia`) dan helper URL dasar.
- `database/db_anemia.sql` — Skema 4 tabel (`users`, `pasien`, `pemeriksaan_darah`, `riwayat_diagnosis`) beserta constraint dan data sampel simulasi.
- `includes/` — Autentikasi, kontrol role (`admin` / `tenaga_kesehatan`), header, sidebar, footer.
- `assets/` — Stylesheet utama (`style.css`) dan JavaScript interaksi (`app.js`).
- `pasien/`, `pemeriksaan/`, `diagnosis/`, `laporan/`, `pengaturan/` — Seluruh modul fitur website.

## Cara Menjalankan di Laragon
1. Salin folder `anemia` ke `C:\laragon\www\anemia`.
2. Jalankan **Apache** dan **MySQL** dari Laragon.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), lalu impor file `database/db_anemia.sql`.
4. Buka browser dan akses `http://localhost/anemia/`.

## Akun Simulasi Default
- **Administrator**: `admin` / `admin123`
- **Tenaga Kesehatan 1**: `nakes1` / `nakes123`
- **Tenaga Kesehatan 2**: `nakes2` / `nakes123`
