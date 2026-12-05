# PRD BRIDAL BOX RENTAL

| Atribut | Keterangan |
| :--- | :--- |
| **Nama Sistem** | Bridal Box rental |
| **Objek** | TwinsArt |
| **Jenis Sistem** | Sistem Informasi Penyewaan Seserahan Berbasis Web |
| **Platform** | Website |
| **Teknologi** | Laravel, PHP, MySQL, HTML, CSS, dan JavaScript |

---

## 1. PRODUCT OVERVIEW

### 1.1 Latar Belakang
TwinsArt Florist bergerak di bidang produk florist dan penyewaan perlengkapan seserahan. Salah satu layanannya adalah penyewaan box seserahan dengan dekorasi bunga artificial untuk berbagai acara, khususnya pernikahan.

Pengelolaan manual berisiko menimbulkan kesalahan pencatatan pesanan, ketidaksesuaian stok, kesulitan memantau pembayaran, dan keterlambatan mengetahui jadwal pengembalian. Karena itu diperlukan sistem informasi berbasis web yang mengelola penyewaan secara terstruktur, dari pengajuan booking sampai pengembalian barang.

### 1.2 Deskripsi Produk
Rent Seserahan TwinsArt adalah sistem informasi berbasis web untuk mengelola penyewaan box seserahan TwinsArt. Sistem menyediakan katalog produk, formulir booking tanpa registrasi, pengecekan ketersediaan stok berdasarkan tanggal acara, pengelolaan pilihan dekorasi, pencatatan pembayaran, dan pengelolaan pengembalian barang.

Pengguna ada dua jenis: **pelanggan** (tanpa akun) dan **admin** (wajib login).

### 1.3 Visi Produk
Menyediakan sistem penyewaan seserahan yang memudahkan pelanggan mengajukan pemesanan dan membantu TwinsArt mengelola pesanan, stok, pembayaran, dan pengembalian barang secara terstruktur.

### 1.4 Tujuan Produk
1. Memudahkan pelanggan melihat produk dan mengajukan penyewaan secara online.
2. Membantu admin mengelola data pesanan dan pelanggan.
3. Mengurangi risiko bentrok jadwal dan kelebihan alokasi stok.
4. Mempermudah pencatatan pembayaran DP dan pelunasan.
5. Memudahkan pemantauan status penyewaan dan pengembalian barang.

### 1.5 Konvensi Umum [BARU]
- Zona waktu: Asia/Jakarta (WIB). Semua batas waktu dihitung dalam WIB.
- Mata uang: Rupiah, bilangan bulat, ditampilkan dengan format Rp 1.250.000.
- Bahasa antarmuka: Bahasa Indonesia.
- Tanggal ditampilkan dengan format 5 Desember 2026.

---

## 2. PRODUCT GOALS AND OBJECTIVES

1. Menyediakan katalog Hidden Box dan Crystal Box.
2. Menyediakan formulir pengajuan penyewaan tanpa akun pelanggan.
3. Menampilkan ketersediaan stok berdasarkan periode akhir pekan.
4. Menyimpan pilihan warna dekorasi sesuai jenis produk.
5. Mengelola pembayaran DP sebesar 20% dan pelunasan.
6. Menyediakan verifikasi pembayaran oleh admin.
7. Menyediakan pengelolaan status pesanan dan pengembalian.
8. Menyediakan dashboard admin untuk memantau aktivitas penyewaan.

---

## 3. TARGET USERS AND USER PERSONAS

### 3.1 Pelanggan
Individu yang ingin menyewa box seserahan TwinsArt untuk acara. Kebutuhan: melihat katalog, mengetahui stok, memilih produk/jumlah/warna, booking tanpa akun, mengetahui total biaya dan DP, mengunggah bukti pembayaran, dan melihat status booking dengan kode booking + nomor WhatsApp.

Karakteristik [BARU]: sebagian besar mengakses dari ponsel dan terbiasa berkomunikasi lewat WhatsApp, sehingga tampilan harus ramah layar kecil dan formulir harus singkat.

### 3.2 Admin
Pihak yang mengelola sistem penyewaan. Kebutuhan: login, mengelola produk dan stok, mengelola pesanan, memverifikasi pembayaran, mengelola status penyewaan, mencatat pengembalian, memantau pesanan yang perlu tindak lanjut, dan melihat laporan.

Catatan [BARU]: hanya ada satu peran admin dengan hak akses penuh. Akun admin dibuat lewat seeder atau langsung di database. Tidak ada fitur pendaftaran admin dari antarmuka.

### 3.3 Hak Akses Pengguna

| Aktivitas | Pelanggan | Admin |
| :--- | :--- | :--- |
| Melihat katalog | Ya | Ya |
| Mengecek stok | Ya | Ya |
| Mengajukan booking | Ya | Tidak |
| Melihat booking milik sendiri | Ya, dengan verifikasi | Ya |
| Mengelola produk | Tidak | Ya |
| Mengelola pesanan | Tidak | Ya |
| Mengunggah bukti pembayaran DP | Ya | Tidak |
| Mencatat pelunasan [BARU] | Tidak | Ya |
| Memverifikasi pembayaran | Tidak | Ya |
| Mengelola pengembalian | Tidak | Ya |
| Mengelola pengaturan dan daftar warna [BARU] | Tidak | Ya |
| Melihat laporan | Tidak | Ya |

---

## 4. PRODUCT SCOPE

### 4.1 In Scope
1. Halaman beranda dan informasi TwinsArt.
2. Katalog produk penyewaan (Hidden Box dan Crystal Box).
3. Formulir booking tanpa registrasi pelanggan.
4. Pengecekan ketersediaan stok berdasarkan periode akhir pekan.
5. Pemilihan warna bunga dan kain sesuai jenis produk.
6. Perhitungan total biaya, DP, dan sisa pembayaran.
7. Pengunggahan bukti pembayaran.
8. Verifikasi pembayaran oleh admin.
9. Pengelolaan data pesanan dan status penyewaan.
10. Pengelolaan pengembalian barang.
11. Dashboard dan laporan sederhana untuk admin.
12. Pengecekan status booking menggunakan kode booking dan nomor WhatsApp.
13. Pengelolaan pengaturan sistem dan daftar warna oleh admin [BARU].

### 4.2 Out of Scope
1. Penjualan produk florist.
2. Penyewaan Display Mahar dan Ring Box.
3. Penyewaan hand bouquet.
4. Penyewaan furniture, dekorasi ruangan, dan perlengkapan acara lainnya.
5. Payment gateway atau pembayaran otomatis.
6. Registrasi dan login pelanggan.
7. Integrasi otomatis dengan WhatsApp.
8. Pelacakan kurir atau pengiriman barang.
9. Aplikasi mobile.
10. Sistem akuntansi dan pembukuan keuangan lengkap.
11. Perhitungan denda keterlambatan dan ganti rugi otomatis [BARU]. Kerusakan dan keterlambatan hanya dicatat, penyelesaiannya dilakukan manual antara admin dan pelanggan.
12. Pengembalian dana (refund) otomatis [BARU]. Sistem hanya mencatat status pembatalan.

---

## 5. PRODUCT FEATURES AND FUNCTIONAL REQUIREMENTS

### 5.1 Halaman Beranda
Menampilkan informasi singkat TwinsArt, penjelasan layanan penyewaan, produk yang tersedia, cara penyewaan, serta kontak dan WhatsApp admin.

[BARU] Bagian "Cara Penyewaan" memuat ringkasan alur: pilih tanggal, booking, bayar DP dalam 48 jam, unggah bukti, ambil barang H-1 dengan pelunasan, kembalikan maksimal H+2. Beranda juga menampilkan ketentuan singkat (DP 20%, batas pengembalian) serta alamat dan jam operasional pengambilan/pengembalian dari pengaturan sistem.

### 5.2 Katalog Produk

#### A. Hidden Box
Box seserahan dengan dekorasi bunga artificial dan kain dekorasi. Informasi: nama, foto, deskripsi, harga sewa, stok fisik, pilihan dekorasi. Pilihan dekorasi: warna bunga artificial, warna kain dekorasi, catatan/permintaan khusus.

#### B. Crystal Box
Box seserahan dengan desain transparan. Informasi sama dengan Hidden Box. Pilihan dekorasi: warna bunga artificial dan catatan/permintaan khusus. **Crystal Box tidak menyediakan pilihan warna kain.**

Pilihan warna mengikuti persediaan bahan dan perlu dikonfirmasi admin.

#### C. Aturan Katalog dan Pengelolaan Produk oleh Admin [BARU]
- Admin dapat menambah, mengubah, dan menonaktifkan produk. Hanya produk berstatus **Aktif** yang tampil di katalog dan formulir.
- Produk yang sudah pernah dipesan **tidak boleh dihapus**, hanya dinonaktifkan. Produk yang belum pernah dipesan boleh dihapus.
- Perubahan harga sewa tidak mengubah pesanan lama, karena harga disalin ke detail pesanan saat booking (snapshot).
- Stok fisik tidak boleh diubah ke angka yang lebih kecil dari alokasi terbesar pada periode akhir pekan mendatang. Jika kurang, sistem menolak dan menampilkan periode yang bermasalah.
- Jika ada unit rusak dan tidak dapat disewakan, admin menurunkan stok fisik secara manual (lihat Risiko di Bagian 12).
- Foto produk: JPG/PNG/WebP, maksimal 2 MB, wajib untuk produk aktif.
- Harga sewa adalah harga **per unit per akhir pekan/acara** (satu kali sewa dengan siklus pengambilan H-1 dan pengembalian maksimal H+2), tanpa tarif tambahan per hari.

### 5.3 Formulir Booking
Pelanggan mengajukan penyewaan tanpa membuat akun. Data yang diisi: nama pelanggan, nomor WhatsApp, tanggal acara, produk dan jumlah, pilihan warna dekorasi sesuai produk, catatan tambahan (opsional). Satu pesanan dapat berisi Hidden Box dan Crystal Box sekaligus.

#### Struktur Item Pesanan [DIPERJELAS]
Satu baris item = satu produk + satu kombinasi warna + jumlah. Jika pelanggan ingin Hidden Box dengan warna berbeda, ia menambah baris baru untuk produk yang sama. Contoh satu pesanan:

| Baris | Produk | Jumlah | Warna bunga | Warna kain |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Hidden Box | 6 | Dusty Pink | Putih |
| 2 | Hidden Box | 4 | Peach | Cream |
| 3 | Crystal Box | 5 | Putih | tidak ada |

Total baris 3, total unit 15. Ketersediaan stok dihitung dari **total jumlah per produk**, bukan per baris.

#### Aturan Validasi Input [BARU]

| Field | Aturan |
| :--- | :--- |
| Nama pelanggan | Wajib, 3 sampai 100 karakter, hanya huruf, spasi, titik, apostrof, tanda hubung |
| Nomor WhatsApp | Wajib, diterima dalam format `08xx`, `+62xx`, atau `62xx`; disimpan dinormalisasi ke `62xxxxxxxxxx`; panjang 10 sampai 15 digit |
| Tanggal acara | Wajib; tidak boleh sebelum hari booking + 3 hari [ASUMSI, parameter `min_hari_booking`]; tidak boleh lebih dari 365 hari ke depan [ASUMSI, parameter `maks_hari_booking`] |
| Produk | Wajib minimal 1 baris; produk harus berstatus Aktif |
| Jumlah | Bilangan bulat minimal 1; total per produk tidak boleh melebihi sisa stok periode |
| Warna bunga | Wajib untuk semua produk; dipilih dari daftar warna aktif |
| Warna kain | Wajib untuk Hidden Box; tidak tersedia (`NULL`) untuk Crystal Box |
| Catatan dekorasi per baris | Opsional, maksimal 500 karakter |
| Catatan tambahan pesanan | Opsional, maksimal 1000 karakter |

Batas minimal 3 hari dipilih agar batas DP 48 jam selalu jatuh sebelum hari pengambilan H-1.

#### Proses Setelah Formulir Dikirim
1. Memvalidasi data pelanggan.
2. Memvalidasi tanggal acara.
3. Memeriksa ketersediaan stok (pemeriksaan ulang otoritatif di dalam transaksi database, lihat 9.4).
4. Menghitung total biaya sewa.
5. Menghitung nominal DP 20%.
6. Menyimpan data pesanan ke database.
7. Menghasilkan kode booking unik.
8. Menetapkan status Menunggu Pembayaran DP.
9. Menahan alokasi stok untuk periode yang dipilih.

#### Kode Booking dan Halaman Sukses [BARU]
- Format: `TWA-` diikuti 8 karakter acak huruf besar dan angka, tanpa karakter yang mudah tertukar (`0`, `O`, `1`, `I`). Contoh: `TWA-7K3M9QXP`. Kode tidak berurutan, harus unik, dan dibuat ulang bila terjadi duplikasi.
- Halaman sukses menampilkan: kode booking, ringkasan item, total biaya, nominal DP, sisa pembayaran, batas waktu pembayaran (tanggal dan jam), rekening tujuan, dan tombol menuju halaman pembayaran.
- Halaman sukses juga menyediakan tautan "Simpan lewat WhatsApp" yang membuka WhatsApp dengan pesan berisi kode booking (tindakan manual pelanggan, bukan integrasi API).

### 5.4 Pengecekan Ketersediaan Stok
Pengecekan berdasarkan tanggal acara yang dipilih pelanggan.

| Produk | Stok Fisik |
| :--- | :--- |
| Hidden Box | 30 unit |
| Crystal Box | 15 unit |

Perhitungan menggunakan periode akhir pekan yang sama, yaitu Sabtu dan Minggu.

Contoh: pelanggan memilih 5 Desember 2026. Sistem memeriksa total alokasi periode 5-6 Desember 2026. Jika ada pesanan Hidden Box 10 unit (5 Desember) dan 8 unit (6 Desember), total teralokasi 18 unit, sisa 30 - 18 = 12 unit. Pelanggan yang memilih tanggal 5 maupun 6 Desember memakai ketersediaan periode yang sama. Sistem harus mencegah pesanan melebihi stok tersedia.

#### Aturan Periode Stok [DIPERJELAS]
- Tanggal acara **Sabtu atau Minggu**: periode = akhir pekan yang memuat tanggal itu (Sabtu sampai Minggu). Sistem menyimpan tanggal Sabtu pada pesanan sebagai `periode_stok` agar penghitungan cepat dan konsisten.
- Tanggal acara **Senin sampai Jumat** [ASUMSI]: periode = tanggal itu sendiri. Stok dihitung hanya terhadap pesanan lain di tanggal yang sama.
- Rumus: `tersedia = stok_fisik - jumlah unit pada semua pesanan berstatus penahan stok dengan periode_stok yang sama`. Dihitung terpisah untuk setiap produk.

#### Status yang Menahan Stok [BARU]

| Menahan stok | Tidak menahan stok |
| :--- | :--- |
| Menunggu Pembayaran DP (selama belum melewati batas pembayaran), Menunggu Verifikasi, Disetujui, Menunggu Pengambilan, Sedang Disewa, Menunggu Pemeriksaan | Ditolak, Kedaluwarsa, Dibatalkan, Selesai |

Pesanan Menunggu Pembayaran DP yang sudah melewati batas dan belum mengunggah bukti **tidak dihitung** sebagai penahan stok walaupun scheduler belum sempat mengubah statusnya. Pesanan berstatus Menunggu Verifikasi tetap menahan stok walaupun batas waktu sudah lewat (BR-19).

#### Tampilan Ketersediaan [BARU]
Saat pelanggan memilih tanggal, sistem menampilkan sisa stok kedua produk. Produk dengan sisa 0 ditandai "Tidak tersedia" dan tidak bisa ditambahkan. Angka yang tampil bersifat informasi; validasi final tetap terjadi saat formulir dikirim.

### 5.5 Pengelolaan Booking Sementara
Setelah formulir lolos validasi, sistem membuat booking sementara.
- Status awal: Menunggu Pembayaran DP. Stok ditahan.
- Pelanggan memiliki 48 jam (2 x 24 jam) sejak waktu booking untuk membayar DP. `batas_pembayaran = waktu booking + 48 jam`.
- Pelanggan mengunggah bukti lewat halaman pembayaran.
- Bukti diunggah sebelum batas: status menjadi Menunggu Verifikasi, stok tetap ditahan sampai admin selesai verifikasi.
- Tidak ada pembayaran sampai batas: booking menjadi Kedaluwarsa dan stok dilepas.
- Bukti tidak valid: admin dapat **menolak** atau **meminta pelanggan mengirim bukti yang benar**.

#### Detail Mekanisme [BARU]
- **Kedaluwarsa otomatis**: tugas terjadwal (Laravel Scheduler) berjalan tiap 5 menit, mengubah pesanan Menunggu Pembayaran DP yang melewati batas menjadi Kedaluwarsa, dan mencatatnya di riwayat status dengan pelaku "sistem" (`id_pengguna` NULL).
- **Unggah setelah batas**: ditolak sistem dengan pesan bahwa booking kedaluwarsa dan pelanggan diminta membuat booking baru atau menghubungi admin.
- **Minta bukti ulang**: catatan pembayaran bertanda Ditolak beserta alasannya, pesanan kembali ke Menunggu Pembayaran DP, dan pelanggan dapat mengunggah ulang. Batas waktu unggah ulang adalah 24 jam sejak penolakan atau sisa batas awal, mana yang lebih lama [ASUMSI, parameter `jam_unggah_ulang`]. Stok tetap ditahan selama periode itu.
- **Tolak booking**: pesanan menjadi Ditolak (status final), stok dilepas, alasan penolakan wajib diisi dan tampil di halaman status pelanggan.
- Admin dapat melihat sisa waktu pembayaran pada daftar pesanan, diurutkan dari yang paling mendesak.

### 5.6 Pengelolaan Pembayaran
Ketentuan:
- DP wajib 20% dari total biaya sewa; pelunasan 80%.
- DP dibayar saat booking; pelunasan saat pengambilan barang (H-1).
- Pembayaran secara langsung melalui transfer kepada TwinsArt.
- Pelanggan wajib mengunggah bukti pembayaran DP; admin memverifikasi manual.

Informasi yang ditampilkan: total biaya, nominal DP, sisa pembayaran, status pembayaran, riwayat pembayaran.

Status pembayaran: Belum Dibayar, Menunggu Verifikasi, DP Terverifikasi, Ditolak, Lunas. Satu pesanan dapat memiliki lebih dari satu catatan pembayaran (DP dan Pelunasan).

#### Penerapan Status Pembayaran [DIPERJELAS]
Kolom `status_pembayaran` pada **catatan pembayaran** berisi salah satu dari: Menunggu Verifikasi, DP Terverifikasi, Lunas, Ditolak. Status **Belum Dibayar** berarti pesanan belum punya catatan pembayaran DP yang aktif. Aturan penggunaannya:

| Jenis catatan | Status yang mungkin |
| :--- | :--- |
| DP | Menunggu Verifikasi, DP Terverifikasi, Ditolak |
| Pelunasan | Lunas (dicatat langsung oleh admin) |

Status pembayaran **yang ditampilkan untuk pesanan** diambil dari catatan terbaru yang berlaku: tanpa catatan = Belum Dibayar; catatan DP terakhir Ditolak dan belum ada pengganti = Ditolak; ada catatan Lunas = Lunas.

#### Perhitungan [BARU]
- `total_biaya = jumlah (subtotal semua baris)`, dengan `subtotal = jumlah unit x harga sewa saat booking`.
- `nominal_dp = 20% x total_biaya`, dibulatkan ke atas ke rupiah penuh. `sisa_pembayaran = total_biaya - nominal_dp`.
- Persentase DP disimpan sebagai parameter (`persen_dp`, default 20) tetapi nilainya pada pesanan lama tidak berubah.
- Nominal transfer DP harus sama dengan `nominal_dp`. Admin mencocokkan saat verifikasi. Pembayaran kurang atau lebih tidak diproses otomatis; admin menolak dan meminta pelanggan menyesuaikan.

#### Unggah Bukti [BARU]
- Format JPG, PNG, atau PDF, maksimal 2 MB.
- Pelanggan mengisi: nama pengirim (opsional) dan tanggal transfer.
- File disimpan di penyimpanan privat dan hanya dapat dibuka admin yang login.
- Selama status Menunggu Verifikasi, pelanggan tidak dapat mengunggah bukti baru kecuali admin meminta unggah ulang.

#### Verifikasi Admin [BARU]
Admin melihat bukti, nominal, dan tanggal transfer, lalu memilih: **Setujui** (DP Terverifikasi, pesanan menjadi Disetujui), **Minta kirim ulang** (dengan catatan), atau **Tolak booking** (dengan alasan). Catatan verifikasi, waktu verifikasi, dan identitas admin tersimpan.

#### Pelunasan [BARU]
- Pelunasan dicatat oleh admin saat pengambilan (H-1), dengan nominal sama persis dengan `sisa_pembayaran`.
- Pelanggan boleh mentransfer lebih dulu dan menunjukkan bukti saat pengambilan, atau membayar langsung saat pengambilan. Admin mengisi jumlah, tanggal, dan (bila ada) mengunggah foto bukti. Catatan langsung berstatus Lunas karena dicatat oleh admin sendiri.
- Status pesanan tidak dapat menjadi Sedang Disewa sebelum pelunasan tercatat (BR-14).

### 5.7 Pengelolaan Pesanan
Admin dapat melihat seluruh pesanan, detail pelanggan, tanggal acara, produk dan jumlah, pilihan dekorasi, status pembayaran, serta menyetujui/menolak pesanan dan memperbarui status penyewaan.

[BARU] Daftar pesanan mendukung:
- Pencarian: kode booking, nama pelanggan, nomor WhatsApp.
- Filter: status pesanan, status pembayaran, rentang tanggal acara.
- Urutan bawaan: tanggal acara terdekat.
- Tombol "Hubungi via WhatsApp" yang membuka tautan `wa.me` dengan nomor pelanggan (tindakan manual).
- Halaman detail memuat seluruh item, permintaan dekorasi per baris, riwayat pembayaran, riwayat status, dan data pengembalian.
- Pada pesanan berstatus Disetujui ke atas, admin dapat menandai konfirmasi ketersediaan warna (lihat risiko "Warna dekorasi tidak tersedia") lewat catatan internal.

### 5.8 Pengelolaan Pengembalian
Ketentuan:
- Pelanggan mengambil barang maksimal H-1 sebelum acara.
- Pelanggan mengembalikan barang maksimal H+2 setelah acara.
- Admin mencatat pengembalian dan memeriksa kondisi barang.
- Barang yang sudah diperiksa dan siap digunakan dapat dialokasikan kembali untuk periode berikutnya.

Informasi pengembalian: tanggal pengembalian yang diharapkan, tanggal pengembalian aktual, status pengembalian, kondisi barang, catatan admin bila ada kerusakan atau kekurangan.

#### Detail [BARU]
- Catatan pengembalian dibuat otomatis saat pesanan berstatus **Disetujui**, dengan `tanggal_pengembalian_rencana = tanggal_acara + 2 hari`.
- Nilai `status_pengembalian`: **Belum Dikembalikan**, **Menunggu Pemeriksaan**, **Sudah Diperiksa**.
- Nilai `kondisi_barang` (diisi saat pemeriksaan): **Baik**, **Rusak Ringan**, **Rusak Berat**, **Tidak Lengkap**. Bila kondisi bukan Baik, catatan admin wajib diisi.
- **Keterlambatan** tidak disimpan sebagai status, melainkan ditandai otomatis: pesanan berstatus Sedang Disewa yang sudah melewati `tanggal_pengembalian_rencana` ditampilkan "Terlambat n hari" di dashboard dan daftar pesanan.
- Alur: admin mengisi tanggal aktual (bawaan hari ini) sehingga pesanan menjadi Menunggu Pemeriksaan; setelah pemeriksaan, admin mengisi kondisi dan menyimpan sehingga pesanan menjadi Selesai.
- Pengambilan "maksimal H-1" berarti paling lambat H-1. Pengambilan lebih awal diperbolehkan atas persetujuan admin; sistem tidak membatasi, dan waktu pengambilan aktual tercatat di riwayat status.
- Pengembalian dilakukan di lokasi TwinsArt (alamat dari pengaturan sistem); pengiriman dan penjemputan di luar lingkup.
- Sanksi atau denda keterlambatan dan kerusakan tidak dihitung oleh sistem (lihat 4.2 dan Bagian 19).

### 5.9 Pengingat Persiapan Pesanan
Dashboard admin menandai pesanan yang mendekati tanggal acara, sekitar H-7, agar admin menghubungi pelanggan dan memastikan persiapan dekorasi. Pengiriman pengingat dilakukan manual melalui WhatsApp oleh admin.

[BARU] Detail:
- Syarat tampil: status Disetujui atau Menunggu Pengambilan dan `tanggal_acara - hari ini <= 7` (parameter `hari_pengingat`).
- Pesanan ditampilkan sebagai daftar "Perlu Dihubungi" berurutan dari acara terdekat, lengkap dengan tombol WhatsApp dan ringkasan dekorasi.
- Admin dapat menandai "Sudah Dihubungi" (catatan internal dan waktu), sehingga pesanan keluar dari daftar pengingat tetapi tetap terlihat di daftar pesanan.
- Pengingat serupa ditampilkan untuk **H-1** (jadwal pengambilan dan pelunasan) dan **hari pengembalian** (H+2).

### 5.10 Dashboard Admin
Ringkasan yang ditampilkan: jumlah pesanan, booking menunggu pembayaran DP, bukti pembayaran menunggu verifikasi, pesanan yang telah disetujui, pesanan sedang disewa, pesanan belum dikembalikan, pesanan mendekati tanggal acara, dan ringkasan stok produk.

#### Definisi Widget [BARU]

| Widget | Definisi |
| :--- | :--- |
| Jumlah pesanan | Total pesanan; dapat difilter bulan berjalan |
| Menunggu pembayaran DP | Pesanan berstatus Menunggu Pembayaran DP, dengan sisa waktu |
| Menunggu verifikasi | Pesanan berstatus Menunggu Verifikasi, diurutkan dari yang paling lama menunggu |
| Disetujui | Pesanan berstatus Disetujui dan Menunggu Pengambilan |
| Sedang disewa | Pesanan berstatus Sedang Disewa |
| Belum dikembalikan | Sedang Disewa yang melewati tanggal pengembalian rencana, plus yang akan jatuh tempo dalam 2 hari |
| Mendekati acara | Sesuai 5.9 |
| Ringkasan stok | Untuk akhir pekan terdekat dan 3 akhir pekan berikutnya: stok fisik, teralokasi, dan sisa untuk tiap produk |

Setiap widget dapat diklik menuju daftar pesanan yang sudah terfilter.

### 5.11 Laporan Penyewaan
Laporan sederhana berisi data pesanan, jumlah produk yang disewa, tanggal acara, total biaya, status pembayaran, dan status pengembalian.

[BARU] Detail:
- Filter: rentang tanggal acara (wajib), status pesanan, status pembayaran, produk.
- Kolom: kode booking, nama pelanggan, tanggal acara, rincian produk dan jumlah, total biaya, DP, pelunasan, status pembayaran, status pengembalian, kondisi barang.
- Ringkasan di atas tabel: jumlah pesanan, jumlah unit Hidden Box dan Crystal Box, total nilai sewa.
- Pesanan berstatus Ditolak, Kedaluwarsa, dan Dibatalkan tidak dihitung ke total nilai sewa; tampil hanya jika filter status memilihnya.
- Laporan dapat dicetak dari browser. Ekspor CSV bersifat opsional (prioritas menengah).

### 5.12 Pembatalan dan Perubahan Pesanan [BARU]
Pelanggan tidak memiliki akun dan tidak dapat membatalkan atau mengubah pesanan sendiri. Semua pembatalan dan perubahan diminta lewat WhatsApp dan dilakukan oleh admin.
- **Pembatalan** dapat dilakukan admin pada status Menunggu Pembayaran DP, Disetujui, dan Menunggu Pengambilan. Alasan wajib diisi. Stok dilepas (BR-18). Pesanan berstatus Sedang Disewa tidak dapat dibatalkan.
- **Kebijakan DP saat batal**: DP yang sudah terverifikasi dikembalikan atau tidak sesuai kebijakan TwinsArt [ASUMSI: ditentukan admin, dicatat pada keterangan pembatalan; sistem tidak memproses refund].
- **Perubahan** (jumlah, warna, tanggal acara) dapat dilakukan admin selama pesanan belum Sedang Disewa. Setiap perubahan memicu validasi stok ulang, penghitungan ulang total/DP/sisa, dan dicatat pada riwayat. Bila total berubah setelah DP terverifikasi, selisih disesuaikan pada pelunasan.
- Alternatif yang lebih sederhana [ASUMSI]: perubahan setelah DP terverifikasi hanya untuk dekorasi dan catatan; perubahan jumlah dan tanggal dilakukan dengan membatalkan dan membuat booking baru.

### 5.13 Cek Status Booking oleh Pelanggan [BARU]
Pelanggan membuka halaman "Cek Booking" dan mengisi **kode booking** dan **nomor WhatsApp** (BR-21). Jika cocok, sistem menampilkan:
- Status pesanan dengan penjelasan singkat dan langkah selanjutnya.
- Tanggal acara, jadwal pengambilan (H-1), dan batas pengembalian (H+2).
- Rincian item, warna dekorasi, total biaya, DP, sisa pembayaran, dan status pembayaran.
- Batas waktu pembayaran DP dan tombol "Unggah Bukti Pembayaran" bila status Menunggu Pembayaran DP (termasuk saat admin meminta unggah ulang).
- Alasan penolakan atau pembatalan bila ada.
- Tombol WhatsApp admin.

Tidak ditampilkan: foto bukti pembayaran, data pelanggan lain, dan catatan internal admin. Jika kode dan nomor tidak cocok, sistem menampilkan pesan umum yang sama (tanpa menyebut mana yang salah). Akses dibatasi 5 percobaan per menit per alamat IP (lihat 9.3). Setelah verifikasi berhasil, akses pelanggan berlaku untuk sesi browser tersebut saja.

### 5.14 Pengaturan Sistem dan Master Data [BARU]
Admin mengelola data berikut tanpa mengubah kode:

| Parameter | Nilai awal | Keterangan |
| :--- | :--- | :--- |
| `persen_dp` | 20 | Persentase DP untuk pesanan baru |
| `batas_pembayaran_jam` | 48 | Batas waktu DP |
| `jam_unggah_ulang` | 24 | Waktu unggah ulang setelah bukti diminta ulang |
| `min_hari_booking` | 3 | Selisih minimal hari booking ke hari acara |
| `maks_hari_booking` | 365 | Selisih maksimal |
| `hari_pengingat` | 7 | Penanda persiapan |
| `hari_batas_kembali` | 2 | Batas pengembalian setelah acara (H+n) |
| `nomor_wa_admin` | (diisi) | Untuk tombol kontak |
| `info_rekening` | (diisi) | Bank, nomor rekening, atas nama |
| `alamat_pengambilan` dan `jam_operasional` | (diisi) | Tampil di beranda dan halaman status |

Parameter berlaku untuk pesanan **baru**; pesanan lama tetap memakai nilai yang tersimpan pada pesanannya.

**Daftar warna**: admin mengelola daftar warna bunga dan warna kain (tambah, ubah nama, aktif/nonaktif). Warna nonaktif tidak tampil di formulir tetapi tetap terbaca pada pesanan lama. Warna yang ditampilkan mencerminkan bahan yang tersedia; konfirmasi akhir tetap oleh admin (BR-10).

### 5.15 Autentikasi Admin [BARU]
- Login menggunakan username dan password; password disimpan ter-hash (bcrypt).
- Sesi berakhir setelah 120 menit tidak aktif; tersedia tombol logout.
- Setelah 5 kali gagal login berturut-turut, login dari IP/username tersebut ditahan sementara 5 menit.
- Admin dapat mengganti password sendiri.
- Semua halaman dashboard dan berkas bukti pembayaran hanya dapat diakses setelah login.

---

## 6. BUSINESS RULES

| Kode | Aturan Bisnis |
| :--- | :--- |
| BR-01 | Sistem hanya menyediakan penyewaan Hidden Box dan Crystal Box. |
| BR-02 | Stok fisik Hidden Box sebanyak 30 unit. |
| BR-03 | Stok fisik Crystal Box sebanyak 15 unit. |
| BR-04 | Stok Sabtu dan Minggu dalam satu akhir pekan dihitung sebagai satu alokasi periode. |
| BR-05 | Pelanggan dapat melakukan booking tanpa membuat akun. |
| BR-06 | Admin wajib login untuk mengakses dashboard pengelolaan. |
| BR-07 | Satu pesanan dapat berisi Hidden Box dan Crystal Box sekaligus. |
| BR-08 | Hidden Box menyediakan pilihan warna bunga dan kain. |
| BR-09 | Crystal Box hanya menyediakan pilihan warna bunga, tanpa pilihan warna kain. |
| BR-10 | Pilihan dekorasi mengikuti ketersediaan bahan TwinsArt. |
| BR-11 | Pengambilan barang dilakukan maksimal H-1 sebelum acara. |
| BR-12 | Pengembalian barang dilakukan maksimal H+2 setelah acara. |
| BR-13 | DP wajib sebesar 20% dari total biaya penyewaan. |
| BR-14 | Pelunasan sebesar 80% dilakukan saat pengambilan barang. |
| BR-15 | Pelanggan wajib mengunggah bukti pembayaran DP. |
| BR-16 | Admin wajib memverifikasi bukti pembayaran sebelum menyetujui booking. |
| BR-17 | Booking sementara memiliki batas pembayaran DP selama 48 jam. |
| BR-18 | Booking yang kedaluwarsa, ditolak, atau dibatalkan akan melepaskan alokasi stok. |
| BR-19 | Booking yang bukti pembayarannya sudah diunggah sebelum batas waktu tetap menahan stok sampai verifikasi selesai. |
| BR-20 | Barang yang telah dikembalikan harus diperiksa sebelum dinyatakan siap disewakan kembali. |
| BR-21 | Pelanggan mengakses status booking menggunakan kode booking dan nomor WhatsApp. |
| BR-22 | Sistem menghitung biaya berdasarkan harga sewa dan jumlah produk yang dipesan. |
| BR-23 [BARU] | Satu baris item pesanan terdiri dari satu produk, satu kombinasi warna, dan satu jumlah; stok dihitung dari total per produk. |
| BR-24 [BARU] | Harga sewa disalin ke detail pesanan saat booking dan tidak berubah meskipun harga produk diubah. |
| BR-25 [BARU] | Pesanan dengan status final (Ditolak, Kedaluwarsa, Dibatalkan, Selesai) tidak dapat diubah statusnya lagi. |
| BR-26 [BARU] | Pesanan tidak dapat menjadi Sedang Disewa sebelum pelunasan tercatat. |
| BR-27 [BARU] | Setiap perubahan status pesanan wajib tercatat pada riwayat beserta waktu dan pelakunya. |
| BR-28 [BARU] | Penolakan booking, pembatalan, dan penolakan bukti pembayaran wajib disertai alasan. |
| BR-29 [BARU] | Pelanggan tidak dapat mengubah atau membatalkan pesanan sendiri; semuanya melalui admin. |
| BR-30 [BARU] | Produk yang sudah pernah dipesan hanya dapat dinonaktifkan, tidak dihapus. |

---

## 7. USER FLOW AND PROCESS WORKFLOW

### 7.1 Alur Pelanggan
1. Pelanggan membuka website Rent Seserahan TwinsArt.
2. Pelanggan melihat katalog produk.
3. Pelanggan memilih tanggal acara.
4. Sistem menampilkan ketersediaan stok periode tersebut.
5. Pelanggan memilih produk dan jumlah.
6. Pelanggan mengisi pilihan dekorasi.
7. Pelanggan mengisi identitas dan nomor WhatsApp.
8. Pelanggan mengirim formulir booking.
9. Sistem menyimpan data dan menghasilkan kode booking.
10. Sistem menampilkan total biaya dan nominal DP.
11. Pelanggan melakukan transfer DP.
12. Pelanggan mengunggah bukti pembayaran.
13. Admin memverifikasi pembayaran.
14. Pelanggan dapat melihat status booking menggunakan kode booking dan nomor WhatsApp.
15. Pelanggan melakukan pelunasan saat pengambilan barang H-1.
16. Pelanggan mengembalikan barang maksimal H+2.

### 7.2 Alur Admin
1. Admin login ke sistem.
2. Admin melihat dashboard.
3. Admin memeriksa booking baru.
4. Admin memeriksa bukti pembayaran DP.
5. Admin menyetujui atau menolak booking.
6. Admin mengelola persiapan dekorasi.
7. Admin memperbarui status pembayaran pelunasan.
8. Admin memperbarui status pengambilan dan penyewaan.
9. Admin mencatat pengembalian barang.
10. Admin memeriksa kondisi barang.
11. Admin menandai barang siap disewakan kembali.
12. Admin melihat laporan penyewaan.

### 7.3 Status Pesanan

| Status | Keterangan |
| :--- | :--- |
| Menunggu Pembayaran DP | Booking berhasil dibuat, menunggu pembayaran |
| Menunggu Verifikasi | Bukti pembayaran telah diunggah |
| Disetujui | Pembayaran DP telah diverifikasi |
| Ditolak | Booking ditolak oleh admin |
| Kedaluwarsa | Booking melewati batas pembayaran |
| Menunggu Pengambilan | Pesanan siap diambil pelanggan |
| Sedang Disewa | Barang sudah diambil pelanggan |
| Menunggu Pemeriksaan | Barang sudah dikembalikan dan menunggu pemeriksaan |
| Selesai | Barang sudah diperiksa dan proses penyewaan selesai |
| Dibatalkan | Pesanan dibatalkan |

Status pembayaran dan status pesanan dikelola terpisah agar informasi keduanya tidak tercampur.

#### Aturan Perpindahan Status [BARU]

| No | Dari | Ke | Pemicu | Pelaku | Syarat |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | (baru) | Menunggu Pembayaran DP | Formulir booking sukses | Sistem | Validasi dan stok lolos |
| 2 | Menunggu Pembayaran DP | Menunggu Verifikasi | Bukti DP diunggah | Pelanggan | Belum lewat batas pembayaran |
| 3 | Menunggu Pembayaran DP | Kedaluwarsa | Lewat batas tanpa bukti | Sistem | Tidak ada bukti masuk |
| 4 | Menunggu Pembayaran DP | Dibatalkan | Permintaan pelanggan | Admin | Alasan wajib |
| 5 | Menunggu Verifikasi | Disetujui | Bukti valid, nominal sesuai | Admin | Catatan DP menjadi DP Terverifikasi |
| 6 | Menunggu Verifikasi | Menunggu Pembayaran DP | Bukti tidak valid, diminta kirim ulang | Admin | Catatan DP menjadi Ditolak, alasan wajib |
| 7 | Menunggu Verifikasi | Ditolak | Booking ditolak | Admin | Alasan wajib |
| 8 | Disetujui | Menunggu Pengambilan | Dekorasi siap diambil | Admin | Warna sudah dikonfirmasi |
| 9 | Disetujui, Menunggu Pengambilan | Dibatalkan | Permintaan pelanggan atau tidak diambil | Admin | Alasan wajib |
| 10 | Menunggu Pengambilan | Sedang Disewa | Barang diserahkan | Admin | Pelunasan tercatat (BR-26) |
| 11 | Sedang Disewa | Menunggu Pemeriksaan | Barang dikembalikan | Admin | Tanggal aktual terisi |
| 12 | Menunggu Pemeriksaan | Selesai | Pemeriksaan selesai | Admin | Kondisi barang terisi |

Status final (tidak dapat berubah lagi): Ditolak, Kedaluwarsa, Dibatalkan, Selesai. Perpindahan di luar tabel ditolak sistem.

```mermaid
stateDiagram-v2
    [*] --> MenungguDP: Booking dibuat
    MenungguDP --> MenungguVerifikasi: Bukti DP diunggah
    MenungguDP --> Kedaluwarsa: Lewat 48 jam
    MenungguDP --> Dibatalkan: Dibatalkan admin
    MenungguVerifikasi --> Disetujui: DP valid
    MenungguVerifikasi --> MenungguDP: Minta kirim ulang
    MenungguVerifikasi --> Ditolak: Booking ditolak
    Disetujui --> MenungguPengambilan: Dekorasi siap
    Disetujui --> Dibatalkan
    MenungguPengambilan --> SedangDisewa: Pelunasan + serah terima
    MenungguPengambilan --> Dibatalkan
    SedangDisewa --> MenungguPemeriksaan: Barang kembali
    MenungguPemeriksaan --> Selesai: Diperiksa
    Selesai --> [*]
```

---

## 8. DATA REQUIREMENTS AND DATABASE DESIGN

Delapan tabel utama tetap dipertahankan. Ditambahkan dua tabel pendukung [BARU]: `opsi_warna` dan `pengaturan`. Semua tabel memiliki `created_at` dan `updated_at` kecuali dinyatakan lain. Tipe data berikut adalah usulan untuk MySQL/Laravel.

### 8.1 Tabel `pengguna`
Menyimpan akun admin.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_pengguna` | BIGINT UNSIGNED, PK | Auto increment |
| `nama` | VARCHAR(100) | Wajib |
| `username` | VARCHAR(50) | Unik |
| `password` | VARCHAR(255) | Hash bcrypt |
| `created_at`, `updated_at` | TIMESTAMP | |

### 8.2 Tabel `produk`

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_produk` | BIGINT UNSIGNED, PK | |
| `nama_produk` | VARCHAR(100) | Unik |
| `jenis` | ENUM('hidden_box','crystal_box') | [BARU] Menentukan apakah warna kain tersedia |
| `deskripsi` | TEXT | |
| `harga_sewa` | DECIMAL(12,0) | Per unit per sewa, minimal 0 |
| `stok_fisik` | INT UNSIGNED | Awal: Hidden Box 30, Crystal Box 15 |
| `foto_produk` | VARCHAR(255) | Path berkas |
| `status_produk` | ENUM('aktif','nonaktif') | |

Data awal: Hidden Box dan Crystal Box.

### 8.3 Tabel `pesanan`

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_pesanan` | BIGINT UNSIGNED, PK | |
| `kode_booking` | VARCHAR(12) | Unik, indeks |
| `nama_pelanggan` | VARCHAR(100) | |
| `nomor_whatsapp` | VARCHAR(15) | Format 62xxx, indeks |
| `tanggal_acara` | DATE | |
| `periode_stok` | DATE | [BARU] Tanggal Sabtu untuk akhir pekan, atau tanggal acara itu sendiri untuk hari kerja; indeks |
| `tanggal_booking` | DATETIME | Waktu booking dibuat |
| `batas_pembayaran` | DATETIME | `tanggal_booking + 48 jam` (atau hasil perpanjangan unggah ulang) |
| `total_biaya` | DECIMAL(12,0) | |
| `nominal_dp` | DECIMAL(12,0) | Dibulatkan ke atas |
| `sisa_pembayaran` | DECIMAL(12,0) | `total_biaya - nominal_dp` |
| `persen_dp` | TINYINT UNSIGNED | [BARU] Snapshot persentase DP yang dipakai |
| `catatan_pelanggan` | TEXT NULL | [BARU] Catatan tambahan dari formulir |
| `catatan_admin` | TEXT NULL | [BARU] Catatan internal, konfirmasi warna, tanda "Sudah Dihubungi" |
| `status_pesanan` | ENUM(10 status pada 7.3) | Indeks |

### 8.4 Tabel `detail_pesanan`

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_detail_pesanan` | BIGINT UNSIGNED, PK | |
| `id_pesanan` | FK ke `pesanan` | ON DELETE CASCADE |
| `id_produk` | FK ke `produk` | ON DELETE RESTRICT |
| `jumlah` | INT UNSIGNED | Minimal 1 |
| `harga_sewa` | DECIMAL(12,0) | Snapshot harga saat booking |
| `subtotal` | DECIMAL(12,0) | `jumlah x harga_sewa` |

[DIPERJELAS] Tidak ada batasan unik pada pasangan (`id_pesanan`, `id_produk`) karena satu produk dapat muncul pada beberapa baris dengan warna berbeda (BR-23).

### 8.5 Tabel `permintaan_dekorasi`

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_permintaan_dekorasi` | BIGINT UNSIGNED, PK | |
| `id_detail_pesanan` | FK ke `detail_pesanan` | Unik (hubungan 1 ke 1), ON DELETE CASCADE |
| `warna_bunga` | VARCHAR(50) | Wajib. Disimpan sebagai teks salinan nama warna agar pesanan lama tidak berubah bila daftar warna diedit |
| `warna_kain` | VARCHAR(50) NULL | Hidden Box diisi, Crystal Box NULL |
| `catatan_dekorasi` | VARCHAR(500) NULL | |

### 8.6 Tabel `pembayaran`

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_pembayaran` | BIGINT UNSIGNED, PK | |
| `id_pesanan` | FK ke `pesanan` | |
| `jenis_pembayaran` | ENUM('DP','Pelunasan') | |
| `jumlah_pembayaran` | DECIMAL(12,0) | |
| `tanggal_pembayaran` | DATE | Tanggal transfer/pembayaran |
| `nama_pengirim` | VARCHAR(100) NULL | [BARU] |
| `bukti_pembayaran` | VARCHAR(255) NULL | Path berkas privat; wajib untuk DP, opsional untuk Pelunasan |
| `status_pembayaran` | ENUM('Menunggu Verifikasi','DP Terverifikasi','Lunas','Ditolak') | Lihat 5.6 |
| `tanggal_verifikasi` | DATETIME NULL | |
| `id_pengguna_verifikator` | FK ke `pengguna` NULL | Admin yang memverifikasi atau mencatat |
| `catatan_verifikasi` | TEXT NULL | Wajib bila Ditolak |

### 8.7 Tabel `pengembalian`

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_pengembalian` | BIGINT UNSIGNED, PK | |
| `id_pesanan` | FK ke `pesanan` | Unik (1 pesanan 1 catatan) |
| `tanggal_pengembalian_rencana` | DATE | `tanggal_acara + 2 hari` |
| `tanggal_pengembalian_aktual` | DATE NULL | |
| `status_pengembalian` | ENUM('Belum Dikembalikan','Menunggu Pemeriksaan','Sudah Diperiksa') | |
| `kondisi_barang` | ENUM('Baik','Rusak Ringan','Rusak Berat','Tidak Lengkap') NULL | Diisi saat pemeriksaan |
| `catatan_admin` | TEXT NULL | Wajib bila kondisi bukan Baik |

### 8.8 Tabel `catatan_status_pesanan`

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_catatan` | BIGINT UNSIGNED, PK | |
| `id_pesanan` | FK ke `pesanan` | |
| `status_sebelumnya` | VARCHAR(30) NULL | NULL untuk catatan pertama |
| `status_baru` | VARCHAR(30) | |
| `waktu_perubahan` | DATETIME | |
| `id_pengguna` | FK ke `pengguna` NULL | NULL berarti dilakukan sistem atau pelanggan |
| `pelaku` | ENUM('admin','pelanggan','sistem') | [BARU] |
| `keterangan` | TEXT NULL | [BARU] Alasan penolakan, pembatalan, atau catatan lain |

Tabel ini hanya ditambah, tidak pernah diubah atau dihapus.

### 8.9 Tabel `opsi_warna` [BARU]

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id_warna` | BIGINT UNSIGNED, PK | |
| `jenis_warna` | ENUM('bunga','kain') | |
| `nama_warna` | VARCHAR(50) | Unik per `jenis_warna` |
| `status` | ENUM('aktif','nonaktif') | |

Jika TwinsArt lebih suka daftar warna tetap, tabel ini dapat diganti dengan konfigurasi; usulan tabel dipilih karena PRD menyatakan daftar warna dapat dikelola.

### 8.10 Tabel `pengaturan` [BARU]
Kolom: `kunci` (`VARCHAR(50)`, PK) dan `nilai` (`TEXT`). Berisi parameter pada 5.14.

### 8.11 Relasi Antar Tabel
- Satu `pesanan` memiliki banyak `detail_pesanan`; satu `produk` muncul pada banyak `detail_pesanan`.
- Satu `detail_pesanan` memiliki tepat satu `permintaan_dekorasi`.
- Satu `pesanan` memiliki banyak catatan `pembayaran` (paling banyak satu DP aktif dan satu Pelunasan, ditambah DP yang ditolak).
- Satu `pesanan` memiliki satu catatan `pengembalian`.
- Satu `pesanan` memiliki banyak riwayat perubahan status.
- Satu admin dapat memverifikasi banyak `pembayaran` dan melakukan banyak perubahan status.
- Tabel `opsi_warna` dan `pengaturan` berdiri sendiri tanpa kunci asing (warna disalin sebagai teks).

Rancangan ini menjadi dasar pembuatan ERD dan implementasi database MySQL.

```mermaid
erDiagram
    pengguna ||--o{ pembayaran : memverifikasi
    pengguna ||--o{ catatan_status_pesanan : mengubah
    pesanan ||--|{ detail_pesanan : berisi
    produk ||--o{ detail_pesanan : dipesan
    detail_pesanan ||--|| permintaan_dekorasi : memiliki
    pesanan ||--o{ pembayaran : dibayar
    pesanan ||--|| pengembalian : dikembalikan
    pesanan ||--o{ catatan_status_pesanan : riwayat
```

---

## 9. NON-FUNCTIONAL REQUIREMENTS

### 9.1 Usability
Antarmuka mudah dipahami pelanggan maupun admin. [BARU] Formulir booking dapat diselesaikan dalam satu halaman, pesan galat ditulis dalam Bahasa Indonesia dan menunjuk field yang salah, dan tombol aksi utama jelas di layar ponsel.

### 9.2 Performance
Katalog, data pesanan, dan informasi stok tampil dengan waktu respons wajar. [BARU] Target: halaman katalog dan pengecekan stok dimuat kurang dari 3 detik pada koneksi seluler normal; daftar pesanan memakai pagination (20 data per halaman); kolom `kode_booking`, `nomor_whatsapp`, `periode_stok`, dan `status_pesanan` diberi indeks.

### 9.3 Security
Sistem harus:
- Menggunakan autentikasi untuk admin dan melindungi dashboard dari akses tanpa login.
- Memvalidasi data formulir di sisi server.
- Menggunakan kode booking unik yang tidak mudah ditebak.
- Memverifikasi kode booking bersama nomor WhatsApp untuk akses pelanggan.
- Membatasi percobaan akses halaman cek booking.
- Membatasi tipe dan ukuran file bukti pembayaran.
- Menyimpan bukti pembayaran secara privat.
- Melindungi dari akses dan perubahan data yang tidak sah.

[BARU] Detail teknis:
- Pembatasan cek booking dan login: 5 percobaan per menit per IP, kemudian ditahan sementara (Laravel rate limiter).
- Unggah file: periksa tipe MIME sebenarnya (bukan hanya ekstensi), ganti nama dengan nama acak, simpan di `storage/app/private`, dan sajikan hanya lewat rute yang mensyaratkan login admin.
- Perlindungan CSRF pada semua formulir, escaping keluaran (XSS), dan query lewat Eloquent/parameter terikat (SQL injection).
- Akses HTTPS; cookie sesi berflag `HttpOnly` dan `Secure`.
- Data pribadi pelanggan (nama, nomor WhatsApp) hanya ditampilkan kepada admin dan kepada pelanggan yang lolos verifikasi kode+nomor; tidak muncul di URL.
- Aksi admin penting (verifikasi, ubah status, ubah stok) tercatat di riwayat.

### 9.4 Reliability
Data pesanan dan pembayaran tersimpan konsisten dan alokasi stok tidak melebihi jumlah tersedia.

[BARU] Pencegahan stok ganda (T-14): penyimpanan booking, pemeriksaan stok, dan pembuatan detail dilakukan dalam **satu transaksi database**. Di dalam transaksi, baris produk terkait dikunci (`SELECT ... FOR UPDATE`), stok periode dihitung ulang, lalu pesanan disimpan hanya jika masih cukup. Dengan begitu dua pelanggan yang memesan stok terakhir secara bersamaan tidak keduanya lolos. Perubahan status harus idempoten: menekan tombol dua kali tidak membuat catatan pembayaran ganda. Cadangan (backup) database harian disarankan.

### 9.5 Maintainability
Struktur kode dan database terorganisasi. [BARU] Gunakan migration, seeder, form request untuk validasi, serta pemisahan logika bisnis (perhitungan stok, DP, perpindahan status) ke kelas service agar mudah diuji.

### 9.6 Compatibility
Dapat diakses melalui browser desktop dan perangkat mobile. [BARU] Didukung: dua versi terbaru Chrome, Edge, Firefox, dan Safari; desain responsif mulai lebar 360 px.

---

## 10. SYSTEM CONSTRAINTS AND ASSUMPTIONS

1. Sistem dikembangkan menggunakan Laravel dan MySQL.
2. Pelanggan tidak diwajibkan memiliki akun.
3. Admin adalah pengguna yang memiliki akses pengelolaan.
4. Pembayaran dilakukan manual melalui transfer.
5. Verifikasi pembayaran dilakukan admin.
6. Pengingat pelanggan dilakukan manual melalui WhatsApp.
7. Stok fisik Hidden Box dan Crystal Box bersifat tetap sesuai data yang dimasukkan admin.
8. Penggunaan stok dihitung berdasarkan periode akhir pekan yang sama.
9. Barang yang dikembalikan perlu diperiksa sebelum dapat digunakan kembali.
10. Tidak ada integrasi payment gateway maupun WhatsApp API.
11. Harga sewa dan daftar warna dapat dikelola sesuai kebijakan TwinsArt.
12. [BARU] Tugas terjadwal (scheduler) harus aktif di server agar kedaluwarsa otomatis berjalan (cron tiap menit memanggil `schedule:run`).
13. [BARU] Pengambilan dan pengembalian dilakukan langsung di lokasi TwinsArt.
14. [BARU] Setiap pelanggan satu nomor WhatsApp aktif; nomor tidak diverifikasi OTP (kode booking + nomor dianggap cukup untuk lingkup proyek).

---

## 11. ACCEPTANCE CRITERIA

Sistem dinyatakan memenuhi kebutuhan apabila:
1. Pelanggan dapat melihat katalog Hidden Box dan Crystal Box.
2. Pelanggan dapat mengajukan booking tanpa login.
3. Sistem menghasilkan kode booking unik.
4. Sistem memvalidasi ketersediaan stok.
5. Sistem menghitung total biaya dan DP 20%.
6. Sistem menyimpan data booking meskipun pelanggan keluar dari browser.
7. Pelanggan dapat melanjutkan pembayaran memakai kode booking dan nomor WhatsApp.
8. Pelanggan dapat mengunggah bukti pembayaran.
9. Admin dapat memverifikasi pembayaran.
10. Sistem mengelola batas waktu DP 48 jam.
11. Sistem melepas alokasi stok pada booking yang kedaluwarsa, ditolak, atau dibatalkan.
12. Sistem dapat mengelola pembayaran pelunasan.
13. Admin dapat memperbarui status pengambilan dan pengembalian.
14. Sistem menampilkan riwayat perubahan status pesanan.
15. Sistem menampilkan laporan penyewaan sederhana.

### Kriteria Terukur Tambahan [BARU]
16. Pesanan Hidden Box yang melebihi sisa stok periode ditolak dengan pesan jumlah sisa.
17. Pelanggan yang memilih Sabtu dan pelanggan lain yang memilih Minggu pada akhir pekan yang sama melihat sisa stok yang sama.
18. Crystal Box tidak menampilkan pilihan warna kain, dan data warna kain tersimpan NULL.
19. Satu pesanan dapat berisi beberapa baris Hidden Box dengan warna berbeda dan satu atau lebih baris Crystal Box.
20. Setelah 48 jam tanpa bukti, status pesanan menjadi Kedaluwarsa dan stok kembali tersedia tanpa tindakan admin.
21. Pesanan dengan bukti terunggah sebelum batas tidak kedaluwarsa dan tetap menahan stok.
22. Perpindahan status di luar aturan 7.3 ditolak.
23. Pesanan tidak dapat menjadi Sedang Disewa jika pelunasan belum tercatat.
24. File bukti selain JPG/PNG/PDF atau lebih dari 2 MB ditolak; berkas tidak dapat dibuka tanpa login admin.
25. Percobaan keenam cek booking dalam satu menit dari IP yang sama ditolak sementara.
26. Setiap perubahan status memiliki catatan riwayat lengkap dengan waktu dan pelaku.

---

## 12. RISKS AND MITIGATION

| Risiko | Penanganan |
| :--- | :--- |
| Booking melebihi stok | Validasi stok sebelum menyimpan, dikunci dalam transaksi database (9.4) |
| Pelanggan tidak membayar DP | Kedaluwarsa otomatis setelah 48 jam oleh scheduler |
| Admin terlambat memverifikasi | Dashboard menampilkan antrean pembayaran dengan penanda lama menunggu |
| Bukti pembayaran tidak valid | Admin dapat menolak atau meminta bukti yang benar, dengan alasan tercatat |
| Pelanggan lupa kode booking | Kode ditampilkan setelah booking dan dapat dikirim ulang manual lewat WhatsApp oleh admin |
| Barang terlambat dikembalikan | Dashboard menandai "Terlambat n hari" |
| Barang rusak setelah disewa | Admin mencatat kondisi saat pemeriksaan |
| Warna dekorasi tidak tersedia | Admin mengonfirmasi bahan sebelum persiapan; daftar warna dapat dinonaktifkan |
| Scheduler tidak berjalan di server [BARU] | Perhitungan stok tidak menghitung pesanan melewati batas (5.4) sehingga stok tidak tertahan; dokumentasikan setup cron |
| Barang rusak mengurangi stok nyata [BARU] | Admin menurunkan stok fisik secara manual; sistem menolak bila bertabrakan dengan alokasi mendatang |
| Pelanggan menebak kode booking [BARU] | Kode acak 8 karakter, wajib nomor WhatsApp, pembatasan percobaan |
| Salah input nominal pembayaran [BARU] | Admin mencocokkan dengan nominal DP yang tampil di halaman verifikasi |

---

## 13. DEVELOPMENT PRIORITY

### 13.1 Prioritas Utama
Autentikasi admin; CRUD produk; katalog produk; formulir booking; validasi stok; perhitungan total biaya dan DP; penyimpanan booking; unggah dan verifikasi bukti pembayaran; pengelolaan pesanan; pengelolaan pengembalian. [BARU] Ditambah: kedaluwarsa otomatis, riwayat status (dibutuhkan oleh aturan perpindahan status), dan pengaturan dasar (rekening, persentase DP).

### 13.2 Prioritas Menengah
Pengecekan status booking pelanggan; dashboard ringkasan; pengingat persiapan pesanan; laporan penyewaan; [BARU] pengelolaan daftar warna; ekspor CSV laporan.

### 13.3 Pengembangan Selanjutnya
Integrasi WhatsApp API; notifikasi otomatis; pengelolaan kondisi dan perawatan inventaris lebih terperinci; sistem pembayaran online; [BARU] inventaris per unit, denda keterlambatan, dan pengembalian dana.

---

## 14. PROJECT SUCCESS CRITERIA

1. Seluruh proses utama penyewaan dapat dilakukan melalui sistem.
2. Pelanggan dapat booking tanpa registrasi.
3. Sistem menghitung dan memvalidasi ketersediaan stok.
4. Sistem mencatat pembayaran DP dan pelunasan.
5. Admin dapat mengelola pesanan dan pengembalian.
6. Sistem menyimpan data secara terstruktur.
7. Seluruh fitur utama dapat diuji dan berjalan sesuai kebutuhan.
8. [BARU] Seluruh skenario uji pada Bagian 17 lulus.

---

## 15. FUTURE DEVELOPMENT

Integrasi WhatsApp untuk notifikasi otomatis, sistem pembayaran online, pengelolaan inventaris per unit, dan laporan lebih lengkap. Pengembangan tersebut bukan bagian dari ruang lingkup utama proyek UAS.

---

## 16. DAFTAR HALAMAN [BARU]

### 16.1 Halaman Publik (Pelanggan)

| Halaman | Fungsi |
| :--- | :--- |
| Beranda | Informasi TwinsArt, cara sewa, kontak (5.1) |
| Katalog | Daftar produk aktif dan detailnya (5.2) |
| Form Booking | Pilih tanggal, cek stok, isi item, identitas (5.3, 5.4) |
| Booking Berhasil | Kode booking, total, DP, batas bayar, rekening |
| Cek Booking | Input kode booking + nomor WhatsApp (5.13) |
| Status Booking | Rincian dan status pesanan |
| Pembayaran | Informasi DP dan unggah bukti (5.6) |

### 16.2 Halaman Admin (wajib login)

| Halaman | Fungsi |
| :--- | :--- |
| Login | Autentikasi (5.15) |
| Dashboard | Ringkasan dan pengingat (5.9, 5.10) |
| Produk | CRUD dan stok (5.2C) |
| Daftar Pesanan | Cari, filter, urutkan (5.7) |
| Detail Pesanan | Item, dekorasi, pembayaran, riwayat, aksi status |
| Verifikasi Pembayaran | Antrean bukti dan keputusan (5.6) |
| Pengembalian | Catat kembali dan pemeriksaan (5.8) |
| Laporan | Filter dan ringkasan (5.11) |
| Pengaturan | Parameter, rekening, daftar warna (5.14) |
| Ganti Password | Akun admin |

---

## 17. SKENARIO UJI UTAMA [BARU]

| No | Skenario | Hasil yang diharapkan |
| :--- | :--- | :--- |
| 1 | Booking normal 10 Hidden Box untuk 5 Des 2026 | Pesanan tersimpan, kode terbentuk, DP 20% benar, status Menunggu Pembayaran DP |
| 2 | Booking 6 Des 2026 ketika 5 Des sudah teralokasi 18 unit Hidden Box | Sisa stok tampil 12; pesanan 13 unit ditolak |
| 3 | Dua pelanggan memesan stok terakhir bersamaan | Hanya satu yang berhasil |
| 4 | Crystal Box dengan warna kain | Tidak tersedia/ditolak validasi |
| 5 | Booking tanpa melunasi DP selama 48 jam | Status Kedaluwarsa, stok kembali |
| 6 | Unggah bukti di jam ke-47, lalu admin verifikasi di hari ke-4 | Stok tertahan sampai verifikasi; pesanan Disetujui |
| 7 | Admin meminta kirim ulang bukti | Pembayaran Ditolak, pesanan kembali Menunggu Pembayaran DP, pelanggan dapat unggah ulang |
| 8 | Admin menolak booking | Status Ditolak, stok dilepas, alasan tampil di status pelanggan |
| 9 | Pelunasan dicatat lalu barang diserahkan | Pembayaran Lunas; status Sedang Disewa |
| 10 | Menandai Sedang Disewa tanpa pelunasan | Ditolak sistem |
| 11 | Barang belum kembali melewati H+2 | Dashboard menampilkan Terlambat n hari |
| 12 | Pengembalian dengan kondisi Rusak Ringan tanpa catatan | Ditolak; catatan wajib |
| 13 | Cek booking dengan nomor salah 6 kali | Dibatasi sementara |
| 14 | Unggah file `.exe` atau 5 MB sebagai bukti | Ditolak |
| 15 | Buka URL berkas bukti tanpa login | Ditolak |
| 16 | Admin mengubah harga produk | Pesanan lama tidak berubah |
| 17 | Admin menonaktifkan warna | Warna hilang dari formulir; pesanan lama tetap terbaca |
| 18 | Tanggal acara hari Rabu | Stok dihitung per tanggal itu (asumsi 5.4) |

---

## 18. GLOSARIUM [BARU]

| Istilah | Arti |
| :--- | :--- |
| Seserahan | Hantaran/hadiah yang dibawa mempelai pada rangkaian pernikahan |
| Hidden Box | Box seserahan dengan dekorasi bunga artificial dan kain |
| Crystal Box | Box seserahan transparan dengan dekorasi bunga artificial |
| DP | Uang muka 20% dari total biaya sewa |
| Pelunasan | Pembayaran 80% sisanya saat pengambilan |
| H-1 / H+2 | Satu hari sebelum acara / dua hari setelah acara |
| Periode stok | Satuan penghitungan stok: satu akhir pekan (Sabtu-Minggu) |
| Kode booking | Kode unik pesanan untuk akses pelanggan |
| Booking sementara | Booking yang menunggu DP dan menahan stok sementara |
| Kedaluwarsa | Booking yang melewati batas pembayaran tanpa bukti |

---

## 19. ASUMSI DAN PERTANYAAN TERBUKA [BARU]

Hal berikut tidak tertulis di PRD v2.0 sehingga diisi dengan usulan. Mohon dikonfirmasi TwinsArt. Jawaban yang berbeda hanya mengubah parameter atau aturan kecil, bukan alur bisnis utama.

| No | Pertanyaan | Usulan di dokumen ini |
| :--- | :--- | :--- |
| 1 | Bagaimana perhitungan stok untuk acara hari Senin-Jumat? | Dihitung per tanggal itu sendiri (5.4) |
| 2 | Berapa selisih minimal hari booking ke tanggal acara? | Minimal 3 hari, agar DP 48 jam selesai sebelum H-1 (5.3) |
| 3 | Berapa lama pelanggan boleh mengirim ulang bukti yang ditolak? | 24 jam sejak penolakan atau sisa batas awal (5.5) |
| 4 | Apakah DP dikembalikan bila pelanggan membatalkan? | Ditentukan admin, hanya dicatat (5.12) |
| 5 | Apakah ada denda keterlambatan atau ganti rugi kerusakan? | Tidak dihitung sistem; hanya dicatat (5.8) |
| 6 | Apakah perubahan jumlah/tanggal setelah DP terverifikasi diizinkan? | Opsi A: admin boleh mengubah dengan hitung ulang; Opsi B: batal dan booking baru (5.12) |
| 7 | Apakah satu harga sewa berlaku per sewa (tanpa tambahan hari)? | Ya, harga per unit per sewa (5.2C) |
| 8 | Apakah pengambilan lebih awal dari H-1 boleh? | Boleh atas persetujuan admin (5.8) |
| 9 | Apakah pelunasan boleh ditransfer sebelum pengambilan? | Boleh; admin tetap mencatat (5.6) |
| 10 | Apakah daftar warna perlu dikelola dari aplikasi? | Ya, lewat tabel `opsi_warna` (8.9) |
