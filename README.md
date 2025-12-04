📋 README - Sistem UMKM Desa Panjang
🌾 Deskripsi Proyek
Sistem UMKM Desa Panjang adalah platform digital yang dirancang untuk menampilkan, mengelola, dan memberdayakan usaha mikro, kecil, dan menengah (UMKM) di tingkat desa. Platform ini memfasilitasi transparansi, publikasi produk, dan validasi pengajuan UMKM secara terpusat.


✨ Fitur Utama
👥 Untuk Pemilik Usaha / User
Ajukan UMKM - Daftar usaha dengan data lengkap dan lokasi terukur
Kelola Produk - Tambah, edit, dan hapus produk UMKM
Upload Dokumen - Unggah dokumen pendukung (PDF, JPG, PNG, GIF)
Galeri UMKM - Tampilkan foto dan video produk
Tracking Status - Pantau status pengajuan dan validasi

👨‍💼 Untuk Staff Desa
Data Ajuan - Lihat dan kelola semua pengajuan UMKM
Validasi UMKM - Setujui atau tolak pengajuan
Kelola User - Tambah, edit, dan hapus pengguna
Data Produk - Lihat semua produk yang didaftarkan
Data Dokumen - Pantau dokumen pendukung
Galeri - Lihat galeri semua UMKM

🏠 Untuk Pengunjung (Public)
Beranda - Lihat daftar UMKM yang sudah disetujui
Filter Kategori - Cari UMKM berdasarkan kategori usaha
Lihat Detail - Informasi lengkap UMKM dan produknya
Fitur - Pelajari fitur sistem

🗂️ Struktur File
umkm/
├── index.php                    # Halaman beranda publik
├── login.php                    # Halaman login
├── register.php                 # Halaman registrasi
├── dashboard.php                # Dashboard utama (user/staff)
├── logout.php                   # Logout
│
├── 📄 User - Pengajuan UMKM
├── dashboard_ajuan_umkm.php     # Form & daftar pengajuan UMKM
├── daftar_ajuan.php             # Daftar pengajuan UMKM (alternatif)
├── daftar_validasi.php          # Status validasi pengajuan
│
├── 📦 User - Produk
├── dashboard_produk.php         # Kelola produk UMKM
├── add_produk.php               # Tambah produk baru
├── edit_produk.php              # Edit produk
├── delete_produk.php            # Hapus produk
├── produk_umkm.php              # Kelola produk (alternatif)
├── dashboard_jenis_produk.php   # Kelola jenis produk
│
├── 📁 User - Dokumen & Galeri
├── dashboard_dokumen.php        # Upload & kelola dokumen
├── dokumen.php                  # Lihat dokumen (alternatif)
├── upload_dokumen.php           # Upload dokumen
├── galeri_user.php              # Galeri UMKM user
├── dashboard_umkm.php           # Dashboard UMKM yang disetujui
│
├── 🔐 Staff - Manajemen
├── staff_data_ajuan.php         # Data pengajuan UMKM
├── staff_data_produk.php        # Data produk semua UMKM
├── staff_data_dokumen.php       # Data dokumen semua UMKM
├── galeri_staff.php             # Galeri semua UMKM
├── kelola_user.php              # Kelola pengguna
│
├── 🛠️ Admin & Utility
├── admin_umkm.php               # Admin panel UMKM
├── aksi_status.php              # Proses update status
├── config.php                   # Konfigurasi database
├── generate_id.php              # Fungsi generate ID unik
├── autocomplete.php             # Autocomplete lokasi (Nominatim)
├── nominatim.php                # Proxy Nominatim
├── change_password.php          # Ganti password
├── delete_user.php              # Hapus user
├── add_user.php                 # Tambah user (admin)
│
├── 📱 Frontend
├── fitur.html                   # Halaman fitur sistem
│
├── 💾 Database
├── db_umkmp.sql                 # Schema database
│
├── 📂 uploads/                  # Folder untuk file upload
└── .gitignore                   # Git ignore

🔐 Tipe User & Akses
Role	Akses
Pemilik Usaha	Ajukan UMKM, Kelola Produk, Upload Dokumen, Galeri
User Biasa	Lihat UMKM publik, filter kategori
Staff Desa	Validasi pengajuan, kelola user, lihat data semua UMKM
Admin	Kelola status UMKM