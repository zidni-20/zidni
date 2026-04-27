SELECT COUNT(*) AS total_buku
FROM buku;
SELECT SUM(harga * stok) AS total_nilai_inventaris
FROM buku;
SELECT AVG(harga) AS rata_rata_harga
FROM buku;
SELECT judul, harga
FROM buku
ORDER BY harga DESC
LIMIT 1;
SELECT judul, stok
FROM buku
ORDER BY stok DESC
LIMIT 1;


SELECT *
FROM buku
WHERE kategori = 'Programming'
  AND harga < 100000;

SELECT *
FROM buku
WHERE judul LIKE '%PHP%'
   OR judul LIKE '%MySQL%';

SELECT *
FROM buku
WHERE tahun_terbit = 2024;

SELECT *
FROM buku
WHERE stok BETWEEN 5 AND 10;

SELECT *
FROM buku
WHERE pengarang = 'Budi Raharjo';


SELECT 
    kategori,
    COUNT(*) AS jumlah_buku,
    SUM(stok) AS total_stok
FROM buku
GROUP BY kategori;

SELECT 
    kategori,
    AVG(harga) AS rata_rata_harga
FROM buku
GROUP BY kategori;

SELECT 
    kategori,
    SUM(harga * stok) AS total_nilai_inventaris
FROM buku
GROUP BY kategori
ORDER BY total_nilai_inventaris DESC
LIMIT 1;


SELECT * FROM buku
WHERE kategori = 'Programming';
SELECT * FROM buku
WHERE stok < 5;

UPDATE buku
SET harga = harga * 1.05
WHERE kategori = 'Programming';

UPDATE buku
SET stok = stok + 10
WHERE stok < 5;


SELECT judul, stok
FROM buku
WHERE stok < 5
ORDER BY stok ASC;

SELECT judul, harga
FROM buku
ORDER BY harga DESC
LIMIT 5;