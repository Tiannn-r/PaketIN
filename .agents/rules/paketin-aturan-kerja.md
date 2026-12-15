---
trigger: always_on
description: Aturan kerja perbaikan UI/UX PaketIN - satu langkah per percakapan, rencana dulu, jangan ubah logika bisnis, jangan commit sendiri, ingatkan commit di akhir langkah.
---

# Aturan kerja: perbaikan UI/UX PaketIN

## Konteks

PaketIN adalah sistem operasional ekspedisi (Laravel, Blade, Tailwind CSS v4 lewat Vite). Peran: admin, manager (baca-saja untuk data operasional), kurir (hanya lewat API), dan halaman publik Cek Resi. Bahasa antarmuka: **Bahasa Indonesia**.

Pemilik proyek ingin tampilan yang **ramah (humble), mudah dipakai, tidak kaku, tetapi tetap profesional**. Panduan visual dan bahasa ada di `.agents/rules/paketin-desain-ui.md`. **Baca file itu sebelum mengubah view, CSS, atau JS.**

## Sebelum mulai (setiap percakapan baru)

- `AGENTS.md` termuat otomatis. **`CLAUDE.md` tidak termuat otomatis**: baca `CLAUDE.md` di root repo dan ikuti konvensinya.
- Skills proyek ada di `.agents/skills/` (laravel-best-practices, tailwindcss-development, testing-best-practices). Gunakan bila relevan.
- Jika aturan ini bertentangan dengan `AGENTS.md` atau `CLAUDE.md`, berhenti dan tanyakan.

## Cara kerja

1. **Satu langkah per percakapan**, sesuai yang saya minta. Jangan loncat atau menggabungkan langkah.
2. **Buat Implementation Plan dulu** dan tunggu saya menyetujuinya (Proceed) sebelum mengubah file.
3. **Jangan mengubah logika bisnis**: `PaketStateMachine`, `TarifKalkulator`, layanan `Wilayah`, import CSV, dan API kurir (`routes/api.php`, `Controllers/Api/*`). Perubahan backend hanya yang disebut eksplisit di prompt langkah.
4. **Jangan membuka, menampilkan, atau mengubah `.env`.**
5. **Jangan mengarang data bisnis** (estimasi hari pengiriman, angka statistik, testimoni). Jika datanya tidak ada di kode, tanyakan atau pakai teks netral.
6. **Jangan menambah dependensi besar** (Bootstrap, jQuery, library chart berat) dan jangan memuat skrip dari CDN. Pakai Blade component, Tailwind, dan JavaScript biasa.
7. **Jangan menghapus file** sebelum memastikan lewat pencarian bahwa tidak ada yang masih memakainya.

## Verifikasi (wajib)

- Jalankan aplikasi dan **lihat hasilnya di browser** pada lebar **375px, 768px, dan 1440px** (halaman lokal, mis. `http://127.0.0.1:8000`). Simpan sebagai artifact Screenshots.
- Jangan menyatakan selesai hanya karena kode sudah ditulis. Jika browser atau data uji tidak tersedia, katakan terus terang apa yang belum diperiksa.
- Jalankan `npm run build` dan `php artisan test`; laporkan hasilnya apa adanya, termasuk yang gagal.

## Isi Walkthrough di akhir langkah

1. Yang diubah (daftar file singkat + alasan)
2. Cara memeriksa (halaman dan lebar layar yang sudah dicek, hasil build dan test)
3. Hal yang belum beres atau perlu keputusan saya
4. Pengingat commit + saran pesan commit
