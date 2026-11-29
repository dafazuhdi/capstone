# Dokumentasi Teknis

## 1. Arsitektur
Monolit Laravel MVC (Blade + Tailwind 4 + Alpine.js, Vite 8), MySQL.

| Lapisan | Lokasi |
|---|---|
| Route + middleware role | `routes/web.php`, `app/Http/Middleware/EnsureRole.php` (`role:asisten`), `SecurityHeaders.php` |
| Controller per role | `app/Http/Controllers/{Mahasiswa,Asisten,Dosen,Laboran}` + `AuthController` |
| Logika bisnis (service) | `app/Services/NilaiService` (kehadiran, nilai, predikat), `MahasiswaService`, `AsistenService`, `KelasStatsService`, `RekapService` |
| Model & relasi | `app/Models` (14 model) |
| Konfigurasi domain | `config/lab.php` (bobot, skala, ruang, kategori, token, batas kehadiran) |
| Ekspor/impor XLSX tanpa library | `app/Support/Xlsx.php` |
| View (desain Figma dipertahankan) | `resources/views/{auth,mahasiswa,asisten,dosen,laboran,components,layouts,partials,errors}` |

Dosen memakai ulang view Monitoring, Riwayat, Rekap dan Hasil Rekap milik Asisten (variabel `$role`), dengan data dibatasi ke kelas yang diampunya.

## 2. Hak akses
Otorisasi berlapis: (1) middleware `role` per grup route (403 bila salah role); (2) pembatasan data pada setiap query lewat `User::kelasAkses()` + trait `ResolvesKelas` (kelas yang bukan miliknya → 403); (3) pemeriksaan kepemilikan pada tiap aksi tulis/unduh.

| Role | Dapat | Tidak dapat |
|---|---|---|
| Mahasiswa | Lihat jadwal/nilai/perkembangan kelasnya, check-in presensi, kumpul tugas, evaluasi anonim, lapor & lihat kendala | Mengakses kelas/tugas kelas lain, halaman role lain |
| Asisten | Kelola praktikan, token & presensi, terbitkan tugas, nilai, monitoring, riwayat, rekap (hanya kelas yang diampu) | Kelas asisten lain, halaman Dosen/Laboran |
| Dosen | Dashboard, monitoring, evaluasi agregat, riwayat, rekap (baca-saja, kelas yang diampu) | Mengubah data |
| Laboran | Dashboard, tinjau & ubah status kendala, masukan anonim | Data akademik |

## 3. Database (MySQL)
`users` (+role, identifier, phone, angkatan, status), `mata_praktikum`, `kelas`, `kelas_mahasiswa`, `modul`, `pertemuan` (token check-in), `presensi`, `tugas`, `pengumpulan`, `nilai_komponen` (kuis/proyek/ujian), `evaluasi` (anonim, tanpa `user_id`), `evaluasi_peserta` (pencegah isi ganda), `kendala`, `activity_logs`, `laporan_arsip`; tabel Laravel: `sessions`, `cache`, `jobs`. Relasi memakai foreign key + indeks unik (mis. satu presensi per praktikan per pertemuan).

## 4. Aturan bisnis & asumsi
Spesifikasi tidak diberikan lengkap; seluruh nilai berikut diturunkan dari prototype/Figma dan dapat diubah di `config/lab.php`. **Mohon dikonfirmasi.**

1. **Nilai akhir** = Σ bobot × nilai komponen. Bobot (dari halaman Nilai): kehadiran 10%, tugas 35%, kuis 15%, proyek 20%, ujian 20%. Komponen yang belum ada dihitung 0 dan ditandai "Belum".
2. **Kehadiran** = jumlah status *hadir* ÷ pertemuan yang sudah berlangsung. Izin/sakit tidak dihitung hadir. Batas minimum 75%.
3. **Nilai tugas** = rata-rata tugas bernilai; tugas lewat tenggat tanpa pengumpulan = 0; terkumpul tetapi belum dinilai diabaikan.
4. **Predikat**: A ≥85, A- ≥84, B+ ≥80, B ≥70, C+ ≥65, C ≥55, D ≥40, E. Lulus ≥55 (C). Target nilai minimum 70 (tampil di halaman Nilai). *Selaras dengan data contoh prototype.*
5. **Presensi**: token 6 karakter, berlaku 30 menit, dibuat asisten per pertemuan. Praktikan tanpa catatan dianggap *alpha* saat asisten menyimpan lembar presensi.
6. **Tugas**: pengumpulan terlambat tetap diterima dan ditandai "Terlambat" tanpa pemotongan otomatis; dapat dikumpulkan ulang sampai dinilai. Format/ukuran sesuai pengaturan tugas.
7. **Evaluasi**: anonim (jawaban tanpa identitas), satu kali per praktikan per kelas. Pengalaman/saran terlihat oleh Dosen (agregat) dan Laboran.
8. **Kendala**: semua pengguna praktikum dapat melaporkan; seluruh laporan terlihat oleh praktikan (seperti prototype); Laboran mengubah status Baru → Diproses → Selesai.
9. **Hapus praktikan** = mengeluarkan dari kelas; akun dan nilai tetap tersimpan.
10. **Praktikan berisiko** (Monitoring): kehadiran ≤ batas + 5% atau ≥2 tugas lewat tenggat belum dikumpulkan.
11. **Akun**: password awal praktikan baru = NIM; asisten dapat mereset ke NIM. Impor CSV/XLSX kolom: `NIM, Nama, Email, WhatsApp, Angkatan`.
12. **PDF** dihasilkan lewat cetak peramban ("Cetak / Cetak PDF"); Excel (.xlsx) dan CSV dihasilkan server.

## 5. Hasil pengujian
- `php artisan test`: **53 tes lulus (363 assertion)** — autentikasi & rate-limit, matriks akses 4 role × 29 halaman (tamu dan lintas role ditolak), check-in token (valid/kedaluwarsa/ganda/kelas lain), unggah tugas (format, ukuran, kepemilikan), penilaian (rentang, kepemilikan), perhitungan nilai & predikat, evaluasi anonim, kendala, impor/ekspor, rekap 4 jenis.
- Uji HTTP manual terhadap MySQL (login, check-in, unggah, penilaian, impor, status kendala) berhasil.

## 6. Keterbatasan / tindak lanjut
- Tampilan halaman **Dosen (kecuali Dashboard)** dan **Laboran** dibangun dari pola Figma yang ada dan frame Dashboard Dosen; perlu pemeriksaan visual terhadap frame aslinya. Halaman Dosen Monitoring/Riwayat/Rekap memakai tampilan Asisten.
- Tidak ada halaman profil/ubah password mandiri dan "lupa password" otomatis (tidak ada di Figma); reset dilakukan asisten.
- Verifikasi visual per piksel dan uji peramban belum dilakukan (sandbox tanpa peramban).
- Build Vite memakai plugin font Bunny (butuh internet saat `npm run build`).
