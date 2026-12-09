# Rencana Eksekusi Bertahap (todo.md)

- [ ] Task 1: Siapkan proyek Laravel + MySQL, konfigurasi `.env` (timezone Asia/Jakarta, locale id), install Breeze, Tailwind, dan dompdf, serta buat `config/store.php` untuk info toko.
- [ ] Task 2: Buat migration, Model, dan relasi Eloquent untuk User, Category, Product, Customer, Sale, SaleItem, StockMovement (uang bilangan bulat, FK restrict, soft delete produk), plus seeder admin, kasir, dan data contoh.
- [ ] Task 3: Implementasikan autentikasi berbasis username, middleware peran admin/kasir, blokir akun nonaktif, dan menu per peran (kasir akses URL admin menghasilkan 403).
- [ ] Task 4: Buat CRUD master data khusus Admin (pengguna, kategori, produk, pelanggan) dengan Form Request, validasi SKU unik, harga >= 0, serta pencegahan penghapusan admin terakhir.
- [ ] Task 5: Buat `StockService` untuk penambahan stok manual dan pencatatan `StockMovement`, beserta halaman riwayat stok per produk.
- [ ] Task 6: Buat `InvoiceNumberGenerator` (format `INV-YYYYMMDD-NNNN`, aman dari bentrok) dan `SaleService::checkout()` dalam database transaction dengan `lockForUpdate` (validasi stok, harga dari master, snapshot item, kurangi stok), patuh SRP.
- [ ] Task 7: Buat layar kasir (cari produk, keranjang, pilih pelanggan, input tunai, kembalian) dengan Controller tipis yang hanya memanggil Service.
- [ ] Task 8: Buat template invoice PDF (info toko, item, total, tunai, kembalian, garansi per item, penanda DIBATALKAN) beserta fitur cetak ulang dari riwayat.
- [ ] Task 9: Buat riwayat transaksi (kasir: miliknya; admin: semua) dan fitur void khusus Admin (alasan wajib, cegah void ganda, kembalikan stok, catat `StockMovement`).
- [ ] Task 10: Buat laporan penjualan harian dan bulanan khusus Admin (jumlah transaksi, omzet, daftar invoice; transaksi void dikecualikan).
- [ ] Task 11: Tulis Feature Test untuk skenario normal dan tidak valid (checkout sukses, stok kurang, uang kurang, harga dari klien diabaikan, balapan stok terakhir, void, otorisasi peran, total laporan).
- [ ] Task 12: Rapikan format Rupiah dan pesan Bahasa Indonesia, uji manual alur lengkap (login kasir, transaksi, invoice, login admin, void, laporan), lalu tulis README (instalasi dan akun demo).
