---
trigger: glob
globs: "**/*.blade.php, **/*.css, **/*.js"
description: Panduan desain UI PaketIN - karakter ramah dan profesional, token warna, tipografi, motif label resi, dan panduan bahasa antarmuka.
---

# Panduan desain UI PaketIN

## Karakter: humble, ramah, profesional

"Humble" berarti **rendah hati dan membantu**: bahasa sederhana, tidak sok teknis, tidak menggurui, tidak pamer efek. Bukan kekanak-kanakan dan bukan candaan. Ini alat kerja harian, jadi harus **tenang, rapi, dan jelas**.

- **Satu hal yang diingat, sisanya tenang.** Elemen khas PaketIN adalah motif label resi dan jalur pengiriman (lihat Motif khas). Jangan menyebar dekorasi.
- **Hangat lewat kata-kata dan ruang**, bukan efek: sapaan manusiawi, kalimat yang menolong, ruang napas lega, sudut sedikit lebih lembut.
- **Konsisten**: satu kata untuk satu aksi di seluruh alur, satu komponen untuk satu fungsi.
- **Struktur visual harus bermakna.** Garis, border, dan penanda membawa informasi, bukan hiasan.

## Hindari (tanda tampilan generik)

- Semua konten dipotong jadi kartu identik dengan radius dan bayangan yang sama.
- Label ALL CAPS berspasi lebar di setiap judul bagian dan header tabel (saat ini banyak dipakai). Ganti ke sentence case semi-bold; singkatan seperti COD tetap kapital.
- Gradien dekoratif, glassmorphism, emoji sebagai ikon, animasi masuk di setiap section, hover animasi di setiap kartu.
- Satu kata beraksen warna di judul; penanda angka (01/02/03) pada konten yang bukan urutan.

## Token (definisikan di `@theme` pada `resources/css/app.css`; jangan pakai hex acak di view)

| Token | Nilai awal | Pakai untuk |
|---|---|---|
| navy-900 | `#0F2942` | sidebar, judul, teks tombol di atas emas |
| navy-50 | `#EEF3F8` | latar info lembut |
| gold-500 | `#C88A2E` | aksen: ikon, garis, titik timeline, latar tombol utama |
| gold-700 | `#8A5A0F` | teks emas di atas putih, atau latar tombol bila teks putih |
| gold-50 | `#FBF3E4` | sorotan lembut |
| bg | `#F7F8FA` | latar halaman |
| line | `#DFE4EA` | border |
| ink / muted | `#1E293B` / `#52606D` | teks utama / sekunder |
| success | `#135D33` di `#E6F4EA` | status Terkirim |
| info | `#1B4B98` di `#E8F0FE` | status Dikirim |
| warning | `#92400E` di `#FEF3C7` | status Diterima, Transit |
| danger | `#991B1B` di `#FEE2E2` | Gagal Kirim, Retur, aksi berbahaya |

- **Kontras tombol utama wajib ≥ 4,5:1.** Teks putih di atas `#C88A2E` hanya 2,95:1. Pilih satu dan terapkan konsisten: (A, disarankan) teks navy `#0F2942` di atas emas `#C88A2E` (±5:1), atau (B) latar `gold-700` dengan teks putih (±5,9:1). Hitung rasionya dan tulis di laporan.
- **Radius**: kartu 12px, input dan tombol 10px, badge penuh. Bayangan hanya untuk elemen melayang (modal, dropdown, toast); kartu cukup border.
- **Tipografi**: satu keluarga sans yang ramah (Plus Jakarta Sans sudah dipakai di layout admin), **dimuat lokal**, bukan dari Google Fonts. Skala 12/14/16/20/24/30; teks isi 14–15px; line-height 1,5; panjang baris < 80 karakter.
- **Spasi**: kelipatan 4px; padding kartu 20–24px.
- **Gerak**: hanya respons terhadap aksi (modal buka/tutup, toast, tombol ditekan), 150–200ms. Hormati `prefers-reduced-motion`.
- **Aksesibilitas**: kontras teks ≥ 4,5:1, penanda fokus terlihat, target sentuh ≥ 44×44px di mobile, tombol ikon punya `aria-label`, status tidak hanya dibedakan warna.

## Motif khas: label resi dan jalur pengiriman

Gunakan hanya di tiga tempat ini:

1. **Ilustrasi SVG buatan sendiri** (kardus dan garis rute putus-putus, dua warna navy dan emas) di panel kiri login dan hero Cek Resi. Bukan gambar stok.
2. **Nomor resi** tampil seperti label: font tabular/mono, kotak garis putus-putus, di detail paket dan hasil Cek Resi.
3. **Timeline status** berupa garis rute vertikal dengan titik; titik status terbaru berwarna emas.

## Panduan bahasa (microcopy)

- Pakai "Anda", kalimat aktif, sentence case, tanpa emoji, tanpa tanda seru berlebihan.
- Tombol menyebut apa yang terjadi, dan nama aksi sama di seluruh alur (tombol "Simpan paket" menghasilkan notifikasi "Paket berhasil disimpan").
- Pesan error menyebut **masalahnya dan cara memperbaikinya**, tanpa meminta maaf berlebihan.
- Keadaan kosong adalah ajakan bertindak, bukan teks polos.
- Hindari istilah internal di layar pengguna ("Dari/Ke", "status_zona", "manual").

| Sekarang | Menjadi |
|---|---|
| "Masuk ke akun Anda." | "Selamat datang kembali. Masuk untuk mengelola pengiriman." |
| Tombol "Simpan" | "Simpan paket" / "Simpan pelanggan" / "Simpan kurir" |
| "Belum ada data paket." | "Belum ada paket. Tambahkan paket pertama untuk mulai mencatat pengiriman." + tombol |
| "Nomor resi tidak ditemukan." | "Nomor resi tidak ditemukan. Periksa penulisannya, contoh: PKE-261122-0001." |
| Kolom riwayat "Dari / Ke" | Satu kolom "Status" + catatan |
| (setelah simpan) | "Paket PKE-… berhasil disimpan." |

Sapaan di dashboard menyesuaikan waktu (Selamat pagi/siang/sore/malam, zona waktu Asia/Jakarta).
