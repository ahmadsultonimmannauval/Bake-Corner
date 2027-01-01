BAKE CORNER PHP - UAS WEBSITE 3 SEGMEN
========================================
Versi pengembangan dari aplikasi Bake Corner sebelumnya.

FITUR 3 SEGMEN
1. USER TAMU
   - Beranda/dashboard publik, profil bisnis, galeri, Contact Us, registrasi, pemesanan kue.
2. USER LOGIN
   - Dashboard member, profil dan upload foto, CRUD artikel, CRUD galeri.
3. ADMIN
   - Dashboard admin, laporan, grafik pesanan per bulan, tabel pengguna,
     CRUD pengguna, CRUD artikel, CRUD foto/galeri, laporan pesanan.

REGISTRASI
Nama, NPM, alamat, telepon, email tervalidasi, password, konfirmasi password,
CAPTCHA aritmetika, upload foto JPG/PNG/WEBP maksimal 2 MB.
Password disimpan memakai password_hash.

INSTALASI XAMPP
1. Backup database lama sebelum melakukan perubahan.
2. Ekstrak folder Bake_Corner_PHP ke C:\xampp\htdocs\Bake_Corner_PHP
3. Jalankan Apache dan MySQL.
4. Buka phpMyAdmin -> pilih database toko_roti -> tab Import -> pilih database.sql.
   File SQL memakai CREATE TABLE IF NOT EXISTS, sehingga tabel transaksi lama tidak dihapus.
   Jika database lama memiliki struktur berbeda, sesuaikan migrasi terlebih dahulu.
5. Pastikan config.php sesuai pengaturan MySQL lokal.
6. Buka http://localhost/Bake_Corner_PHP/

LOGIN ADMIN DEMO
Email: admin@bakecorner.local
Password: admin123
Akun admin dibuat otomatis saat website pertama kali dibuka.
Ganti ADMIN_PASSWORD di config.php sebelum dipublikasikan.

UPLOAD
Pastikan folder uploads/profiles dan uploads/gallery dapat ditulisi oleh PHP.
Batas upload aplikasi 2 MB. PHP upload_max_filesize dan post_max_size di php.ini
harus disetel minimal 2M (disarankan 4M), lalu restart Apache.

CATATAN PENTING
- Ini aplikasi lokal/demo UAS. Sebelum hosting, ganti kredensial admin dan database,
  gunakan HTTPS, serta review konfigurasi keamanan hosting.
- Link Contact Us dan nomor WhatsApp merupakan placeholder yang bisa diganti.
- Data user baru tidak otomatis menjadi admin. Admin mengatur role lewat Manajemen Pengguna.
- Grafik menggunakan data pesanan Bake Corner yang tersimpan di tabel pemesanan.
- Bila database lama sudah punya tabel users/articles/gallery dengan kolom berbeda,
  jangan jalankan migrasi begitu saja; cocokkan skemanya dahulu.
