-- ============================================
-- DATA TESTING PRODUK BLOOMCRAFT
-- ============================================
-- File ini digunakan untuk mengisi data awal
-- produk pada website pemesanan buket BloomCraft.
--
-- Catatan:
-- Query ini hanya dijalankan satu kali pada
-- database yang belum memiliki data produk ini.
-- Jangan jalankan ulang jika produk sudah ada.
-- ============================================

USE pemesanan_buket;

INSERT INTO produk
(nama_produk, deskripsi, harga, stok, gambar, status_produk, kategori)
VALUES
('Buket Mawar Pink',
 'Buket bunga mawar pink untuk hadiah ulang tahun dan anniversary.',
 150000, 10, '', 'tersedia', 'Bunga Segar'),

('Buket Uang Mini',
 'Buket uang mini untuk hadiah wisuda dan momen spesial.',
 200000, 8, '', 'tersedia', 'Buket Uang'),

('Buket Snack Ceria',
 'Buket snack dengan berbagai pilihan camilan untuk hadiah.',
 120000, 12, '', 'tersedia', 'Buket Snack'),

('Buket Bunga Artifisial',
 'Buket bunga artifisial untuk hadiah dan dekorasi.',
 175000, 7, '', 'tersedia', 'Bunga Artifisial'),

('Buket Custom',
 'Buket custom yang dapat dibuat sesuai permintaan pelanggan.',
 250000, 5, '', 'tersedia', 'Custom');