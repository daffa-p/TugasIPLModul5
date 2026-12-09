# Product Requirements Document (PRD): Aplikasi Kasir (POS) Toko Komputer

## 1. Core User Flows
1. Pengguna login sebagai Admin atau Kasir; hak akses dibatasi sesuai peran:
   - Admin: kelola pengguna, kategori, produk, stok, pelanggan, void transaksi, dan laporan.
   - Kasir: membuat transaksi, mencetak ulang invoice, dan melihat riwayat transaksi miliknya sendiri.
2. Kasir mencari produk berdasarkan nama atau SKU (tanpa barcode), lalu menambahkannya ke keranjang beserta jumlahnya.
3. Sistem memvalidasi setiap item: produk aktif, jumlah bilangan bulat lebih dari nol, dan stok mencukupi. Penjualan melebihi stok diblokir.
4. Kasir memilih pelanggan (wajib di setiap transaksi; hanya dari daftar yang dibuat Admin), lalu memasukkan uang tunai yang diterima.
5. Sistem menghitung total secara otomatis dari harga master produk (tanpa diskon dan PPN; harga tidak dapat diubah kasir) dan menghitung kembalian. Uang diterima harus lebih besar atau sama dengan total.
6. Sistem menyimpan transaksi dengan nomor invoice otomatis `INV-YYYYMMDD-NNNN`, mengurangi stok dalam satu database transaction, lalu menghasilkan invoice PDF yang memuat garansi per item ("Garansi N bulan").
7. Transaksi tidak dapat diedit atau dihapus. Jika terjadi salah input, hanya Admin yang dapat membatalkan (void) dengan alasan wajib; stok dikembalikan otomatis dan transaksi dikeluarkan dari laporan.
8. Admin menambah stok secara manual (jumlah + catatan) dan melihat laporan penjualan harian atau bulanan.

## 2. Data Model & Schema
- Entity User: id (bigint), name (string), username (string, unique), password (string, hash), role (enum: admin, kasir), is_active (boolean)
- Entity Category: id (bigint), name (string, unique)
- Entity Product: id (bigint), category_id (FK), sku (string, unique), name (string), cost_price (unsigned bigint), sell_price (unsigned bigint), stock (unsigned int), warranty_months (unsigned smallint, 0 = tanpa garansi), deleted_at (soft delete)
- Entity Customer: id (bigint), name (string), phone (string), address (string, nullable)
- Entity Sale: id (bigint), invoice_number (string, unique), customer_id (FK), user_id (FK kasir), total (unsigned bigint), paid_amount (unsigned bigint), change_amount (unsigned bigint), status (enum: completed, voided), voided_at (timestamp, nullable), voided_by (FK, nullable), void_reason (string, nullable), created_at (timestamp)
- Entity SaleItem: id (bigint), sale_id (FK), product_id (FK), sku (string), product_name (string), price (unsigned bigint), qty (unsigned int), subtotal (unsigned bigint), warranty_months (unsigned smallint). Kolom sku, product_name, price, dan warranty_months adalah snapshot saat transaksi.
- Entity StockMovement: id (bigint), product_id (FK), user_id (FK), type (enum: in, sale, void), qty (int), stock_after (unsigned int), note (string, nullable), created_at (timestamp)
- Catatan: seluruh nilai uang disimpan sebagai bilangan bulat Rupiah (tanpa desimal). Relasi FK memakai `restrict` agar riwayat tidak hilang.

## 3. Tech Stack & Constraints
- Bahasa: PHP (versi yang kompatibel dengan Laravel stabil terbaru) / Framework: Laravel / Database: MySQL / Struktur Arsitektur: MVC (Model-View-Controller) dengan Service Layer
- Pendukung: Blade + Tailwind CSS, Laravel Breeze (autentikasi), `barryvdh/laravel-dompdf` (invoice PDF)
- Zona waktu `Asia/Jakarta`; format tampilan mata uang `Rp 1.250.000`; satu server, diasumsikan selalu online (tanpa mode offline).
- Larangan Keras (Anti-Patterns):
  - Dilarang menaruh logika bisnis (hitung total, kurangi stok, buat nomor invoice, void) di Controller atau Blade; wajib di Service class seperti `SaleService`, `StockService`, dan `InvoiceNumberGenerator` (patuh Single Responsibility Principle).
  - Dilarang memercayai harga, total, atau kembalian yang dikirim dari browser; server wajib menghitung ulang dari master produk.
  - Dilarang mengubah stok atau menyimpan transaksi di luar database transaction (wajib `lockForUpdate` untuk mencegah stok negatif akibat transaksi bersamaan).
  - Dilarang memakai tipe float/double untuk nilai uang.
  - Dilarang menghapus permanen produk yang sudah pernah terjual, serta mengedit atau menghapus transaksi yang sudah selesai.

## 4. Acceptance Criteria
- Penjualan dengan qty melebihi stok selalu ditolak, dan stok tidak pernah bernilai negatif, termasuk saat dua transaksi berebut stok terakhir.
- Input qty <= 0, qty bukan bilangan bulat, harga jual < 0, SKU duplikat, keranjang kosong, atau uang diterima kurang dari total ditolak melalui validasi server (Form Request) dengan pesan error jelas.
- Perubahan harga atau nama pada master produk tidak mengubah isi transaksi dan invoice yang sudah ada (snapshot).
- Void hanya dapat dilakukan Admin, wajib beralasan, tidak dapat dilakukan dua kali, mengembalikan stok tepat sesuai qty, dan transaksinya tidak dihitung di laporan.
- Kasir tidak dapat mengakses fitur Admin, baik lewat menu maupun URL langsung (respons 403).
- Invoice PDF memuat info toko, nomor invoice, kasir, pelanggan, item, total, tunai, kembalian, dan garansi per item; kegagalan pembuatan PDF tidak membatalkan transaksi.
- Total laporan harian dan bulanan sama dengan jumlah seluruh transaksi berstatus completed.
- Seluruh nama class memakai PascalCase, nama variabel dan method memakai camelCase, dan kolom database memakai snake_case sesuai konvensi Laravel dan disiplin Clean Code.
