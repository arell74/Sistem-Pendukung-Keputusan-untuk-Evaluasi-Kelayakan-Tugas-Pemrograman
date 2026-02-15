# 📝 Sistem Penilaian Kelayakan Tugas Pemrograman

Ini adalah aplikasi web simulasi yang menerapkan sistem pendukung keputusan untuk menilai kelayakan submisi tugas pemrograman. Aplikasi ini dibangun menggunakan Laravel dan mengimplementasikan logika proposisional untuk menentukan hasil penilaian.

## 📋 Deskripsi

Proyek ini adalah studi kasus untuk mata kuliah **Logika Informatika**. Tujuannya adalah untuk menyimulasikan bagaimana sebuah platform belajar online (seperti Dicoding, LeetCode, atau HackerRank) bisa secara otomatis menilai kualitas dan kelayakan sebuah submisi kode berdasarkan beberapa kriteria utama.

Logika dibagi menjadi 3 proposisi:
1.  **P (Syarat Utama)**: Jumlah *Test Case* yang lolos > 80%.
2.  **Q (Syarat Tambahan 1)**: Kode ditulis dengan rapi (mengikuti *style guide*).
3.  **R (Syarat Tambahan 2)**: Tugas disubmit tepat waktu.

## 🎯 Logika Keputusan

Keputusan penilaian didasarkan pada tiga hasil berikut:

### Nilai Sempurna (A)
- **Logika**: `P ∧ Q ∧ R`
- **Kondisi**: Lolos banyak tes, kode rapi, DAN submit tepat waktu.

### Nilai Cukup / Review Manual (B)
- **Logika**: `P ∧ ¬(Q ∧ R)`
- **Kondisi**: Lolos banyak tes, TAPI kode berantakan ATAU terlambat submit. Perlu pengecekan manual oleh asisten/dosen.

### Gagal / Remedial (D)
- **Logika**: `¬P`
- **Kondisi**: Jumlah *test case* yang lolos tidak memenuhi syarat utama. Kode dianggap salah dan perlu perbaikan.

## 📊 Tabel Kebenaran

| No | P (>80%) | Q (Rapi) | R (Tepat Waktu) | Logika Final     | Hasil Keputusan                 |
|:---|:--------:|:--------:|:---------------:|:-----------------|:--------------------------------|
| 1  |    T     |    T     |       T         | `P ∧ Q ∧ R`      | **Nilai Sempurna (A)**          |
| 2  |    T     |    T     |       F         | `P ∧ ¬(Q ∧ R)`   | **Nilai Cukup / Review Manual (B)** |
| 3  |    T     |    F     |       T         | `P ∧ ¬(Q ∧ R)`   | **Nilai Cukup / Review Manual (B)** |
| 4  |    T     |    F     |       F         | `P ∧ ¬(Q ∧ R)`   | **Nilai Cukup / Review Manual (B)** |
| 5  |    F     |    T     |       T         | `¬P`             | **Gagal / Remedial (D)**        |
| 6  |    F     |    T     |       F         | `¬P`             | **Gagal / Remedial (D)**        |
| 7  |    F     |    F     |       T         | `¬P`             | **Gagal / Remedial (D)**        |
| 8  |    F     |    F     |       F         | `¬P`             | **Gagal / Remedial (D)**        |

## 🚀 Instalasi

### Prasyarat
- PHP >= 8.1
- Composer
- Node.js & NPM (untuk Vite)

### Langkah-langkah

1.  Clone repository atau salin file-file yang diperlukan.

2.  Install dependencies PHP dan JavaScript:
    ```bash
    composer install
    npm install
    ```

3.  Salin file environment dan generate key aplikasi:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  Jalankan Vite development server (untuk kompilasi aset CSS/JS):
    ```bash
    npm run dev
    ```

5.  Di terminal lain, jalankan server Laravel:
    ```bash
    php artisan serve
    ```

6.  Buka aplikasi di browser pada alamat `http://localhost:8000`.

## 💻 Penggunaan

1.  **Input Data**: Masukkan tiga parameter pada form yang tersedia:
    - **Test Case Lolos (%)**: Angka dari 0 hingga 100.
    - **Kode Rapi?**: Pilih "Ya" atau "Tidak".
    - **Tepat Waktu?**: Pilih "Ya" atau "Tidak".

2.  **Proses Penilaian**: Klik tombol "Nilai Tugas ⚡".

3.  **Lihat Hasil**: Sistem akan menampilkan hasil keputusan beserta penjelasannya dan rincian evaluasi untuk setiap proposisi (P, Q, R).

4.  **Ulangi**: Klik tombol "↺ Ulangi Penilaian" untuk kembali ke form awal.

## 📁 Struktur File Penting

```
app/
└── Http/
    └── Controllers/
        └── CodeQualityController.php  # Controller utama yang berisi logika keputusan

resources/
└── views/
    └── index.blade.php            # File view untuk form dan tampilan hasil

routes/
└── web.php                        # Definisi route untuk aplikasi
```
---
**Catatan**: Aplikasi ini merupakan implementasi sederhana untuk tujuan edukatif dan tidak mencakup semua kompleksitas dalam sistem penilaian tugas otomatis di dunia nyata.