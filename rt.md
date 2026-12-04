# PRD — Website RT 05 Villa Balaraja

**Referensi:** rt08rw04malakajaya.com · **Stack:** Laravel 12, MySQL, Bootstrap 5, Sanctum · **Versi:** 1.0 · **Tanggal:** 3 Desember 2026

## 1. Ringkasan

Produk ini adalah website profil dan publikasi untuk organisasi Rukun Tetangga (RT/RW) yang berfokus pada kegiatan sosial, lingkungan, dan program keberlanjutan. Dokumen ini dibuat berdasarkan pengamatan terhadap website referensi, lalu diterjemahkan menjadi kebutuhan produk yang dapat dibangun dengan Laravel 12.

Website memiliki dua sisi: **situs publik** (profil, program, data, galeri, kontak) dan **panel admin** (CMS untuk mengelola seluruh konten tanpa menyentuh kode).

Untuk **RT 05 Villa Balaraja** (RW 06, Desa Saga, Kecamatan Balaraja), website ini ditambah layanan dokumen warga dan modul **Kas RT**: pencatatan iuran warga, pemasukan, pengeluaran, dan laporan keuangan yang transparan. Modul kas dijelaskan di bagian 7.4 dan layanan dokumen di bagian 7.5.

## 2. Latar Belakang dan Masalah

- Informasi kegiatan, data lingkungan, dan program RT tersebar di grup chat dan media sosial sehingga sulit dicari kembali.
- Mitra, donatur, dan CSR membutuhkan satu halaman kredibel untuk menilai organisasi.
- Pengurus membutuhkan cara mudah memperbarui konten dan menerima pesan dari warga maupun pihak luar.

## 3. Tujuan dan Indikator Keberhasilan

| Tujuan | Indikator |
|---|---|
| Menjadi etalase resmi organisasi | Semua halaman utama terbit dan bisa diakses publik |
| Memudahkan pengelolaan konten | Admin dapat menambah/mengubah berita, program, galeri tanpa developer |
| Menjaring komunikasi masuk | Pesan kontak tersimpan di database dan terlihat di panel admin |
| Mendukung kemitraan/CSR | Halaman Program & CSR menampilkan mitra, proyek, dan info donasi |
| Performa baik di mobile | Skor Lighthouse mobile minimal 80 |

## 4. Hasil Analisis Website Referensi

Dari halaman beranda yang diamati, struktur dan fitur yang terlihat adalah:

- **Navigasi utama:** Beranda, Data, Pengelolaan Limbah, Program & CSR, Kontak, Replikasi, serta menu tambahan bernama SAI.
- **Multi-bahasa:** Indonesia, Inggris, Mandarin, dan Arab (membutuhkan tata letak RTL).
- **Hero section:** nama organisasi, slogan, dan formulir kontak singkat (nama, email, telepon, pesan).
- **Bukti sosial:** rating Google dan jumlah ulasan, serta bagian testimoni "Kata Mereka".
- **Tentang organisasi:** visi, misi, dan komitmen program pencegahan krisis planet.
- **Model program terpadu:** Eco Edu Farm.
- **Proyek unggulan:** Replikasi pemberdayaan komunitas (didukung mitra) dan ketahanan energi lewat PLTS (didukung mitra).
- **Data lapangan:** misalnya pengukuran curah hujan dengan tanggal.
- **Survei warga:** tautan survei terbaru.
- **Galeri kegiatan:** foto momen sosial dan budaya.
- **Ajakan kolaborasi:** informasi rekening donasi/CSR dan tombol hubungi kami.
- **Profil yayasan:** penjelasan yayasan yang menaungi organisasi.

## 5. Pengguna dan Peran

| Peran | Deskripsi | Hak akses |
|---|---|---|
| Pengunjung | Warga, mitra, donatur, media | Melihat halaman publik, mengirim pesan, mengisi survei |
| Admin/Pengurus | Pengurus RT yang mengelola konten | CRUD semua konten, melihat pesan masuk |
| Super Admin | Pengelola sistem | Semua hak Admin + kelola pengguna, peran, dan pengaturan situs |

**Peran tambahan untuk modul kas:** *Bendahara* (mencatat iuran, pemasukan, dan pengeluaran, menutup periode) dan *Ketua RT* (menyetujui pengeluaran besar dan mengaudit laporan). Warga tidak memiliki akun: seluruh halaman untuk warga bersifat publik, dan hanya pengurus yang login. Super Admin tetap mengelola pengguna dan peran.

## 6. Ruang Lingkup

**Termasuk (MVP):** halaman publik, CMS admin, formulir kontak, galeri, data/statistik sederhana, program & mitra, testimoni, survei dasar, multi-bahasa (ID dan EN, struktur siap menambah bahasa lain), autentikasi pengurus dengan Sanctum, modul Kas RT (iuran, pemasukan, pengeluaran, laporan).

**Tahap lanjutan:** bahasa Mandarin dan Arab (RTL), integrasi pembayaran donasi online, portal login warga, notifikasi email/WhatsApp, dashboard data real-time dari sensor.

**Di luar cakupan:** aplikasi mobile native, e-commerce, pembayaran iuran online lewat payment gateway (iuran dicatat manual oleh Bendahara terlebih dahulu).

## 7. Kebutuhan Fungsional

### 7.1 Situs Publik

| ID | Fitur | Deskripsi |
|---|---|---|
| FR-01 | Beranda | Hero, slogan, ringkasan misi, proyek unggulan, testimoni, galeri pilihan, CTA kolaborasi |
| FR-02 | Tentang/Profil | Visi, misi, struktur pengurus, profil yayasan |
| FR-03 | Data | Halaman data lingkungan (curah hujan, limbah, dll.) dalam tabel dan grafik, dengan tanggal pengukuran |
| FR-04 | Pengelolaan Limbah | Konten edukasi dan program pengelolaan limbah |
| FR-05 | Program & CSR | Daftar program/proyek, mitra pendukung, status, dan detail per program |
| FR-06 | Replikasi | Panduan dan studi kasus agar RT lain dapat mereplikasi model |
| FR-07 | Galeri | Album kegiatan dengan foto, keterangan, dan tanggal; lightbox |
| FR-08 | Testimoni | Daftar testimoni yang sudah dimoderasi |
| FR-09 | Kontak | Formulir (nama, email, telepon, pesan), validasi, proteksi spam (honeypot + throttle) |
| FR-10 | Survei | Daftar survei aktif; pengisian tanpa login; satu respons per perangkat/IP dalam periode tertentu |
| FR-11 | Donasi/CSR | Informasi rekening dan cara berkolaborasi (ditampilkan dari pengaturan situs) |
| FR-12 | Multi-bahasa | Pengalih bahasa; konten statis lewat file bahasa Laravel, konten dinamis lewat kolom/tabel terjemahan |
| FR-13 | SEO | Meta title/description, Open Graph, sitemap.xml, URL ramah SEO |

### 7.2 Panel Admin

| ID | Fitur | Deskripsi |
|---|---|---|
| AD-01 | Login/logout | Email + password, remember me, reset password |
| AD-02 | Dashboard | Ringkasan jumlah pesan baru, program, galeri, respons survei |
| AD-03 | Kelola halaman/seksi | Edit teks beranda, visi-misi, slogan, hero image |
| AD-04 | Kelola program | CRUD program/proyek, mitra, status, gambar |
| AD-05 | Kelola galeri | Unggah banyak foto, album, urutan, hapus |
| AD-06 | Kelola data | CRUD dataset dan entri pengukuran, impor CSV |
| AD-07 | Kelola testimoni | Tambah, setujui, sembunyikan |
| AD-08 | Pesan masuk | Daftar, filter status (baru/dibaca/dibalas), hapus, ekspor |
| AD-09 | Kelola survei | Buat pertanyaan, aktif/nonaktif, lihat dan ekspor hasil |
| AD-10 | Pengaturan situs | Nama organisasi, kontak, rekening, sosial media, logo |
| AD-11 | Kelola pengguna | (Super Admin) tambah admin, atur peran |
| AD-12 | Log aktivitas | Riwayat perubahan konten dan login |

### 7.3 API (Sanctum)

API dipakai oleh panel admin berbasis SPA/AJAX dan memungkinkan integrasi di masa depan (misalnya aplikasi mobile atau sensor).

| Metode | Endpoint | Akses | Fungsi |
|---|---|---|---|
| POST | /api/login | Publik | Mengembalikan token Sanctum |
| POST | /api/logout | Auth | Mencabut token |
| GET | /api/programs, /api/programs/{slug} | Publik | Daftar dan detail program |
| GET | /api/gallery | Publik | Daftar galeri |
| GET | /api/datasets/{slug} | Publik | Data pengukuran |
| POST | /api/contact | Publik (throttle) | Kirim pesan |
| POST | /api/surveys/{id}/responses | Publik (throttle) | Kirim jawaban survei |
| CRUD | /api/admin/programs, /gallery, /testimonials, /datasets, /settings | Auth + peran | Pengelolaan konten |
| GET/PATCH/DELETE | /api/admin/messages | Auth + peran | Pesan masuk |
| CRUD | /api/admin/users | Super Admin | Pengelolaan pengguna |

### 7.4 Modul Kas RT (RT 05 Villa Balaraja)

Modul kas mencatat semua uang masuk dan keluar RT, menyimpan bukti, dan menampilkan laporan ke warga. Saldo kas selalu dihitung dari transaksi, tidak pernah diketik manual.

| ID | Fitur | Deskripsi |
|---|---|---|
| KS-01 | Data rumah dan warga | Daftar rumah (blok, nomor), nama kepala keluarga, kontak, status hunian (menetap/rumah sendiri atau kontrak), dan jumlah anggota keluarga |
| KS-02 | Kategori kas | Pemasukan: iuran keamanan, iuran kebersihan, kas bulanan, sumbangan, dana kegiatan. Pengeluaran: honor satpam, kebersihan, listrik lampu jalan, perbaikan, konsumsi rapat, kegiatan sosial dan 17 Agustus |
| KS-03 | Tarif iuran | Nominal per jenis iuran, bisa berbeda per status hunian, dengan tanggal mulai berlaku |
| KS-04 | Tagihan bulanan | Dibuat otomatis tiap awal bulan per rumah lewat Laravel Scheduler; status belum bayar, sebagian, atau lunas |
| KS-05 | Pencatatan pembayaran iuran | Bendahara input tanggal, nominal, metode (tunai/transfer), dan bukti; mendukung bayar beberapa bulan sekaligus |
| KS-06 | Pemasukan lain | Sumbangan atau donasi di luar iuran, lengkap dengan keterangan |
| KS-07 | Pengeluaran | Kategori, nominal, tanggal, penerima, keterangan, dan unggah foto nota |
| KS-08 | Buku kas | Jurnal kronologis dengan saldo awal dan saldo berjalan, filter periode dan kategori |
| KS-09 | Laporan | Rekap bulanan dan tahunan, rekap tunggakan per rumah, ekspor PDF dan Excel |
| KS-10 | Transparansi publik | Halaman publik menampilkan laporan kas bulanan (total masuk, total keluar, saldo, dan pengeluaran per kategori) tanpa data per rumah |
| KS-11 | Persetujuan dan penguncian | Pengeluaran di atas batas tertentu menunggu persetujuan Ketua RT; periode bulan dikunci setelah laporan dipublikasikan |
| KS-12 | Tanpa akun warga | Warga tidak perlu login; tagihan dan tunggakan hanya dikelola Bendahara dan dilihat pengurus |
| KS-13 | Pengingat tunggakan | Daftar penunggak dan tautan pesan WhatsApp siap kirim; pengiriman otomatis di tahap lanjutan |

**KS-14 Daftar warga per status hunian.** Data rumah dibagi menjadi dua daftar terpisah yang masing-masing punya halaman di panel admin:

| Daftar | Isi | Kolom utama |
|---|---|---|
| Warga menetap (rumah sendiri) | Rumah yang dihuni pemiliknya | Blok dan nomor rumah, nama kepala keluarga, jumlah anggota, kontak, tanggal mulai tinggal |
| Warga kontrak | Rumah yang dihuni penyewa | Blok dan nomor rumah, nama penyewa, kontak, nama dan kontak pemilik rumah, tanggal mulai dan akhir kontrak, status kontrak (aktif, hampir habis, berakhir) |

- Kedua daftar bisa dicari, difilter per blok, dan diekspor ke Excel dan PDF.
- Rumah dapat dipindah dari satu daftar ke daftar lain saat status hunian berubah; riwayat perubahan tercatat di log aktivitas.
- Daftar kontrak menandai kontrak yang akan habis dalam 30 hari agar pengurus bisa menindaklanjuti.
- Hanya Ketua RT dan Bendahara yang dapat melihat daftar rinci; halaman publik hanya menampilkan jumlah rumah per status.

**Aturan bisnis**

- Nominal disimpan sebagai bilangan bulat rupiah (BIGINT), bukan desimal.
- Transaksi yang sudah disetujui atau berada di periode terkunci tidak boleh diubah atau dihapus; koreksi dibuat sebagai transaksi pembalik yang tercatat di log.
- Setiap pengeluaran wajib memiliki kategori dan, bila memungkinkan, bukti nota.
- Pembayaran yang melebihi tagihan bulan berjalan otomatis dialokasikan ke tagihan bulan berikutnya.
- Setiap perubahan transaksi masuk ke log aktivitas (siapa, kapan, nilai lama dan baru).

**Endpoint API modul kas**

| Metode | Endpoint | Akses | Fungsi |
|---|---|---|---|
| GET | /api/cash/summary | Publik | Ringkasan total masuk, keluar, dan saldo per periode |
| GET | /api/admin/invoices, /api/admin/payments | Bendahara, Ketua RT | Tagihan dan riwayat bayar per rumah |
| GET | /api/cash/transactions | Publik | Buku kas dengan filter periode dan kategori, tanpa data per rumah |
| CRUD | /api/admin/households | Bendahara, Ketua RT | Data rumah dan warga |
| CRUD | /api/admin/fee-rates | Bendahara | Tarif iuran |
| POST | /api/admin/invoices/generate | Bendahara | Buat tagihan bulanan manual |
| POST | /api/admin/payments | Bendahara | Catat pembayaran iuran |
| CRUD | /api/admin/transactions | Bendahara | Pemasukan dan pengeluaran lain |
| POST | /api/admin/transactions/{id}/approve | Ketua RT | Setujui pengeluaran |
| POST | /api/admin/periods/{period}/lock | Bendahara, Ketua RT | Kunci periode |
| GET | /api/admin/reports/{type} | Pengurus | Laporan dan ekspor |

| Metode | Endpoint | Akses | Fungsi |
|---|---|---|---|
| GET | /api/admin/households?occupancy=menetap | Bendahara, Ketua RT | Daftar warga menetap (rumah sendiri) |
| GET | /api/admin/households?occupancy=kontrak | Bendahara, Ketua RT | Daftar warga kontrak |
| CRUD | /api/admin/tenancies | Bendahara, Ketua RT | Data kontrak: pemilik, periode, status |
| GET | /api/admin/households/export | Bendahara, Ketua RT | Ekspor daftar per status hunian |

### 7.5 Dokumen dan Formulir Warga

Pengurus RT mengunggah format surat dan dokumen layanan, lalu warga mengunduhnya dari halaman publik tanpa login.

| ID | Fitur | Deskripsi |
|---|---|---|
| DK-01 | Unggah dokumen | Pengurus mengunggah file (PDF, DOC/DOCX, XLS/XLSX, JPG/PNG, maksimal 5 MB) dengan judul, kategori, deskripsi, dan syarat pengurusan |
| DK-02 | Halaman Layanan Warga | Daftar dokumen per kategori, kolom pencarian, tombol unduh, dan tanggal pembaruan |
| DK-03 | Panduan singkat | Syarat dan langkah pengurusan ditulis pengurus pada tiap dokumen, misalnya berkas yang perlu disiapkan |
| DK-04 | Kelola dokumen | Ganti file dengan versi baru, aktifkan atau nonaktifkan, atur urutan, dan hapus |
| DK-05 | Statistik unduhan | Jumlah unduhan per dokumen untuk membantu pengurus menilai kebutuhan warga |

**Kategori awal**

| Kategori | Contoh dokumen |
|---|---|
| Perpindahan penduduk | Format surat pengantar pindah dan datang |
| Pengurusan KTP/KK | Format surat pengantar pengurusan KTP dan KK, daftar syarat |
| Pengurusan lingkungan | Format surat dan formulir terkait urusan lingkungan |
| Lainnya | Pengumuman, notulen rapat, dan formulir umum RT |

Kategori dapat ditambah oleh pengurus dari panel admin.

**Keamanan unggahan:** validasi tipe dan ukuran file, nama file diacak saat disimpan, file disimpan di folder yang tidak dapat dieksekusi, dan dokumen publik tidak boleh memuat data pribadi warga.

| Tabel | Kolom utama |
|---|---|
| document_categories | id, name, slug, order |
| documents | id, category_id, title, description, requirements, file_path, file_type, file_size, version, is_active, download_count, uploaded_by, published_at |

| Metode | Endpoint | Akses | Fungsi |
|---|---|---|---|
| GET | /api/documents | Publik | Daftar dokumen aktif dengan filter kategori dan pencarian |
| GET | /api/documents/{id}/download | Publik | Unduh file dan tambah hitungan unduhan |
| CRUD | /api/admin/documents | Pengurus | Unggah, ganti versi, nonaktifkan, hapus |
| CRUD | /api/admin/document-categories | Pengurus | Kelola kategori |

## 8. Kebutuhan Non-Fungsional

- **Keamanan:** CSRF, validasi server-side, hash password (bcrypt/argon), rate limiting pada login dan formulir publik, sanitasi input (cegah XSS), validasi tipe dan ukuran unggahan, HTTPS wajib, token Sanctum dengan kedaluwarsa dan abilities per peran.
- **Performa:** caching route/config/view, eager loading untuk mencegah N+1, gambar dikompres dan memakai lazy loading, target muat halaman di bawah 3 detik pada koneksi 4G.
- **Responsif:** mobile-first memakai Bootstrap 5; didukung browser modern dua versi terakhir.
- **Aksesibilitas:** kontras warna memadai, atribut alt pada gambar, navigasi keyboard.
- **Ketersediaan dan backup:** backup database terjadwal, log error terpusat.
- **Skalabilitas data:** kapasitas awal cukup untuk ribuan pesan dan ratusan foto; penyimpanan gambar bisa dipindah ke object storage.

## 9. Arsitektur dan Teknologi

| Komponen | Pilihan |
|---|---|
| Backend | Laravel 12 (PHP 8.2 atau lebih baru) |
| Database | MySQL 8 |
| Frontend | Blade + Bootstrap 5 (varian RTL untuk Arab), JavaScript ringan; Chart.js untuk grafik |
| Autentikasi | Laravel Sanctum (sesi/cookie untuk panel admin, personal access token untuk klien API) |
| Otorisasi | Gate/Policy berbasis peran (atau paket spatie/laravel-permission) |
| Penyimpanan file | Laravel Storage (disk public, siap dipindah ke S3) |
| Antrean/email | Laravel Queue + Mail (notifikasi pesan masuk) |
| Deploy | VPS/shared hosting dengan Nginx/Apache, PHP-FPM, SSL |

Pola: MVC dengan Form Request untuk validasi, Service class untuk logika bisnis, dan API Resource untuk format respons JSON.

## 10. Rancangan Database (Ringkas)

| Tabel | Kolom utama |
|---|---|
| users | id, name, email, password, role (super_admin/admin), timestamps |
| personal_access_tokens | bawaan Sanctum |
| site_settings | id, key, value (JSON), group |
| pages / sections | id, slug, title_id, title_en, body_id, body_en, image, order, is_active |
| programs | id, slug, title_id, title_en, summary_id, summary_en, content_id, content_en, cover_image, status, started_at, partner_id |
| partners | id, name, logo, website, description |
| galleries | id, title, album, image_path, caption_id, caption_en, taken_at, order |
| testimonials | id, name, role, content_id, content_en, photo, is_published |
| datasets | id, slug, name_id, name_en, unit, description |
| dataset_entries | id, dataset_id, measured_at, value, location, note |
| contact_messages | id, name, email, phone, message, status (new/read/replied), ip_address, created_at |
| surveys | id, title, description, is_active, starts_at, ends_at |
| survey_questions | id, survey_id, question, type (text/choice/rating), options (JSON), order |
| survey_responses | id, survey_id, respondent_hash, submitted_at |
| survey_answers | id, response_id, question_id, answer |
| activity_logs | id, user_id, action, subject_type, subject_id, properties (JSON), created_at |

Catatan: untuk multi-bahasa, tahap awal memakai kolom per bahasa (`_id`, `_en`). Jika bahasa bertambah (Mandarin, Arab), migrasi ke tabel terjemahan terpisah atau paket seperti spatie/laravel-translatable.

**Tabel tambahan modul kas**

| Tabel | Kolom utama |
|---|---|
| users (perluasan) | kolom role ditambah: bendahara, ketua_rt (warga biasa tidak memiliki akun) |
| households | id, block, house_number, head_name, phone, occupancy_status (menetap/kontrak), is_active |
| cash_categories | id, type (income/expense), name, is_iuran, is_active |
| fee_rates | id, category_id, amount, occupancy_status (nullable), effective_from, effective_to |
| invoices | id, household_id, fee_rate_id, period (YYYY-MM), amount, paid_amount, status (unpaid/partial/paid), due_date |
| cash_transactions | id, type, category_id, household_id (nullable), invoice_id (nullable), amount, trx_date, method, description, receipt_path, status (pending/approved), created_by, approved_by, reversed_of_id (nullable), period |
| cash_periods | id, period (YYYY-MM), opening_balance, closing_balance, locked_at, locked_by |

| Tabel | Kolom utama |
|---|---|
| tenancies (khusus rumah kontrak) | id, household_id, tenant_name, tenant_phone, owner_name, owner_phone, start_date, end_date, status (active/expiring/ended), notes |

## 11. Alur Pengguna Utama

1. **Kirim pesan:** pengunjung mengisi formulir, sistem memvalidasi, menyimpan ke `contact_messages`, mengirim email notifikasi ke admin, dan menampilkan pesan sukses.
2. **Admin menerbitkan program:** login, buka Kelola Program, isi konten dua bahasa, unggah gambar, simpan sebagai draft atau terbitkan; halaman publik langsung memuat data terbaru.
3. **Isi survei:** pengunjung membuka survei aktif, menjawab pertanyaan, sistem mencatat respons dengan hash perangkat untuk mencegah duplikasi.
4. **Ganti bahasa:** pengunjung memilih bahasa, preferensi disimpan di sesi/cookie, seluruh teks dan arah tata letak menyesuaikan.

## 12. Panduan UI/UX

- Tema hijau/alam sesuai identitas keberlanjutan; tipografi bersih dan terbaca.
- Beranda berurutan: hero + formulir cepat, misi, proyek unggulan, data/dampak, testimoni, galeri, CTA kolaborasi, footer kontak.
- Navbar tetap (sticky) dengan pengalih bahasa; komponen Bootstrap standar (card, carousel, accordion, modal) agar konsisten.
- Panel admin memakai layout sidebar dengan tabel, filter, dan pagination.

## 13. Rencana Rilis

| Fase | Cakupan | Estimasi |
|---|---|---|
| 1. Fondasi | Setup Laravel 12, MySQL, migrasi, seeder, auth Sanctum, layout Bootstrap | 1 minggu |
| 2. Situs publik inti | Beranda, tentang, program & CSR, kontak, galeri | 2 minggu |
| 3. Panel admin | CRUD konten, pesan masuk, pengaturan situs, peran | 2 minggu |
| 4. Data dan survei | Dataset + grafik, survei, impor CSV | 1–2 minggu |
| 5. Multi-bahasa dan SEO | ID/EN, sitemap, meta tag; Mandarin/Arab bila diperlukan | 1 minggu |
| 6. QA dan rilis | Uji fungsional, keamanan, performa, deploy | 1 minggu |

Modul Kas RT ditambahkan sebagai **Fase 3b** (sekitar 2 minggu) setelah panel admin selesai, karena memakai autentikasi dan peran yang sama; layanan dokumen warga (bagian 7.5) dikerjakan pada fase yang sama. Total estimasi proyek menjadi sekitar 9–11 minggu.

## 14. Kriteria Penerimaan (MVP)

- Semua halaman publik pada FR-01 sampai FR-09 dan FR-12 dapat diakses dan tampil benar di desktop dan mobile.
- Admin dapat login, mengelola program, galeri, testimoni, dan melihat pesan masuk.
- Formulir kontak menolak input tidak valid dan dibatasi rate limit.
- Endpoint admin menolak akses tanpa token/sesi yang sah dan tanpa peran yang sesuai.
- Pergantian bahasa Indonesia dan Inggris berfungsi di seluruh halaman.
- Tidak ada kerentanan kritis pada pemindaian dasar (XSS, SQL injection, unggahan berbahaya).

**Tambahan untuk modul kas:**

- Bendahara dapat mencatat pembayaran iuran dan pengeluaran dengan bukti, dan saldo buku kas sesuai jumlah transaksi.
- Tagihan bulanan terbentuk otomatis untuk semua rumah aktif.
- Transaksi di periode terkunci tidak bisa diubah atau dihapus.
- Pengeluaran di atas batas persetujuan tidak masuk saldo sebelum disetujui Ketua RT.
- Halaman publik menampilkan laporan kas bulanan tanpa data per rumah, sedangkan tagihan dan daftar warga hanya bisa dilihat pengurus.
- Laporan bulanan dapat diekspor ke PDF dan Excel.
- Daftar warga menetap dan daftar warga kontrak tampil terpisah, bisa dicari, difilter per blok, dan diekspor.
- Kontrak yang akan habis dalam 30 hari ditandai di daftar warga kontrak.
- Pengurus dapat mengunggah, mengganti, dan menonaktifkan dokumen, dan warga dapat mengunduhnya tanpa login.

## 15. Risiko dan Asumsi

| Risiko/Asumsi | Mitigasi |
|---|---|
| Konten dua sampai empat bahasa menambah beban penerjemahan | Mulai ID dan EN; bahasa lain tahap lanjutan |
| Spam pada formulir publik | Honeypot, throttle, opsional CAPTCHA |
| Ukuran gambar galeri membengkakkan penyimpanan | Kompresi saat unggah, batas ukuran, thumbnail |
| Data survei dan pesan memuat data pribadi | Akses hanya admin, kebijakan privasi, hapus data berkala |
| Informasi rekening donasi salah tampil | Kelola dari Pengaturan Situs dengan log perubahan |
| Asumsi | Konten, logo, dan foto disediakan oleh pengurus; hosting dan domain tersedia |

## 16. Keputusan Awal

- Bahasa Mandarin dan Arab tidak wajib di rilis pertama; cukup Indonesia dan Inggris, dengan struktur yang siap menambah bahasa.
- Donasi hanya berupa informasi rekening yang diperbarui manual lewat Pengaturan Situs, tanpa pembayaran online.
- Warga tidak memerlukan akun login; semua halaman untuk warga bersifat publik dan hanya pengurus yang login.
- Data lingkungan diinput manual oleh pengurus, tanpa sensor atau API eksternal.