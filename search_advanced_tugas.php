<?php
session_start();

// 1. Data Buku (12 Data)
$buku_list = [
    ['kode' => 'B001', 'judul' => 'Pemrograman PHP Modern', 'kategori' => 'Teknologi', 'pengarang' => 'Budi Raharjo', 'penerbit' => 'Informatika', 'tahun' => 2022, 'harga' => 150000, 'stok' => 5],
    ['kode' => 'B002', 'judul' => 'Belajar Laravel 10', 'kategori' => 'Teknologi', 'pengarang' => 'Andi Susanto', 'penerbit' => 'Elex Media', 'tahun' => 2023, 'harga' => 185000, 'stok' => 0],
    ['kode' => 'B003', 'judul' => 'Filosofi Teras', 'kategori' => 'Filsafat', 'pengarang' => 'Henry Manampiring', 'penerbit' => 'Kompas', 'tahun' => 2019, 'harga' => 95000, 'stok' => 12],
    ['kode' => 'B004', 'judul' => 'Laskar Pelangi', 'kategori' => 'Fiksi', 'pengarang' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun' => 2005, 'harga' => 89000, 'stok' => 7],
    ['kode' => 'B005', 'judul' => 'Bumi Manusia', 'kategori' => 'Fiksi', 'pengarang' => 'Pramoedya Ananta Toer', 'penerbit' => 'Lentera Dipantara', 'tahun' => 2005, 'harga' => 125000, 'stok' => 3],
    ['kode' => 'B006', 'judul' => 'Algoritma & Struktur Data', 'kategori' => 'Teknologi', 'pengarang' => 'Rinaldi Munir', 'penerbit' => 'Informatika', 'tahun' => 2011, 'harga' => 110000, 'stok' => 8],
    ['kode' => 'B007', 'judul' => 'Atomic Habits', 'kategori' => 'Self-Help', 'pengarang' => 'James Clear', 'penerbit' => 'Gramedia', 'tahun' => 2018, 'harga' => 128000, 'stok' => 15],
    ['kode' => 'B008', 'judul' => 'Sapiens', 'kategori' => 'Sejarah', 'pengarang' => 'Yuval Noah Harari', 'penerbit' => 'KPG', 'tahun' => 2014, 'harga' => 195000, 'stok' => 4],
    ['kode' => 'B009', 'judul' => 'Negeri 5 Menara', 'kategori' => 'Fiksi', 'pengarang' => 'A. Fuadi', 'penerbit' => 'Gramedia', 'tahun' => 2009, 'harga' => 75000, 'stok' => 0],
    ['kode' => 'B010', 'judul' => 'Clean Code', 'kategori' => 'Teknologi', 'pengarang' => 'Robert C. Martin', 'penerbit' => 'Pearson', 'tahun' => 2008, 'harga' => 450000, 'stok' => 2],
    ['kode' => 'B011', 'judul' => 'Mantappu Jiwa', 'kategori' => 'Self-Help', 'pengarang' => 'Jerome Polin', 'penerbit' => 'Gramedia', 'tahun' => 2019, 'harga' => 95000, 'stok' => 10],
    ['kode' => 'B012', 'judul' => 'Pulang', 'kategori' => 'Fiksi', 'pengarang' => 'Leila S. Chudori', 'penerbit' => 'KPG', 'tahun' => 2012, 'harga' => 110000, 'stok' => 6],
];

// 2. Ambil Parameter GET
$keyword = $_GET['keyword'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$min_harga = $_GET['min_harga'] ?? '';
$max_harga = $_GET['max_harga'] ?? '';
$tahun = $_GET['tahun'] ?? '';
$status = $_GET['status'] ?? 'semua';
$sort = $_GET['sort'] ?? 'judul';

// 3. Validasi
$errors = [];
if (!empty($min_harga) && !empty($max_harga) && $min_harga > $max_harga) {
    $errors[] = "Harga minimum tidak boleh lebih besar dari harga maksimum.";
}
if (!empty($tahun) && ($tahun < 1900 || $tahun > date("Y"))) {
    $errors[] = "Tahun terbit harus antara 1900 hingga " . date("Y") . ".";
}

// 4. Filtering Data
$hasil = [];
if (empty($errors)) {
    foreach ($buku_list as $buku) {
        // Filter Keyword
        if ($keyword !== '' && stripos($buku['judul'], $keyword) === false && stripos($buku['pengarang'], $keyword) === false)
            continue;
        // Filter Kategori
        if ($kategori !== '' && $buku['kategori'] !== $kategori)
            continue;
        // Filter Harga
        if ($min_harga !== '' && $buku['harga'] < $min_harga)
            continue;
        if ($max_harga !== '' && $buku['harga'] > $max_harga)
            continue;
        // Filter Tahun
        if ($tahun !== '' && $buku['tahun'] != $tahun)
            continue;
        // Filter Status
        if ($status === 'tersedia' && $buku['stok'] <= 0)
            continue;
        if ($status === 'habis' && $buku['stok'] > 0)
            continue;

        $hasil[] = $buku;
    }

    // 5. Sorting
    usort($hasil, function ($a, $b) use ($sort) {
        if ($sort == 'harga')
            return $a['harga'] <=> $b['harga'];
        if ($sort == 'tahun')
            return $a['tahun'] <=> $b['tahun'];
        return strcasecmp($a['judul'], $b['judul']);
    });

    // Bonus: Simpan ke Session (Recent Searches)
    if (!empty($keyword)) {
        if (!isset($_SESSION['recent']))
            $_SESSION['recent'] = [];
        if (!in_array($keyword, $_SESSION['recent'])) {
            array_unshift($_SESSION['recent'], $keyword);
            $_SESSION['recent'] = array_slice($_SESSION['recent'], 0, 5); // Simpan 5 terakhir
        }
    }
}

// Fitur Highlight
function highlight($text, $search)
{
    if (!$search)
        return $text;
    return preg_replace('/(' . preg_quote($search, '/') . ')/i', '<mark class="p-0">$1</mark>', $text);
}

// Export CSV Logic
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="hasil_pencarian.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Kode', 'Judul', 'Kategori', 'Pengarang', 'Tahun', 'Harga', 'Stok']);
    foreach ($hasil as $row)
        fputcsv($output, $row);
    fclose($output);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sistem Pencarian Buku Lanjutan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container my-5">
        <h2 class="mb-4 text-center">Pencarian Katalog Perpustakaan</h2>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Keyword</label>
                            <input type="text" name="keyword" class="form-control"
                                value="<?= htmlspecialchars($keyword) ?>" placeholder="Judul atau pengarang...">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                <?php
                                $cats = array_unique(array_column($buku_list, 'kategori'));
                                foreach ($cats as $c)
                                    echo "<option value='$c' " . ($kategori == $c ? 'selected' : '') . ">$c</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Min Harga</label>
                            <input type="number" name="min_harga" class="form-control" value="<?= $min_harga ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Max Harga</label>
                            <input type="number" name="max_harga" class="form-control" value="<?= $max_harga ?>">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Tahun</label>
                            <input type="number" name="tahun" class="form-control" value="<?= $tahun ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">Status Ketersediaan</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" value="semua"
                                    <?= $status == 'semua' ? 'checked' : '' ?>> Semua
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" value="tersedia"
                                    <?= $status == 'tersedia' ? 'checked' : '' ?>> Tersedia
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" value="habis"
                                    <?= $status == 'habis' ? 'checked' : '' ?>> Habis
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Urutkan Berdasarkan</label>
                            <select name="sort" class="form-select">
                                <option value="judul" <?= $sort == 'judul' ? 'selected' : '' ?>>Judul (A-Z)</option>
                                <option value="harga" <?= $sort == 'harga' ? 'selected' : '' ?>>Harga Terendah</option>
                                <option value="tahun" <?= $sort == 'tahun' ? 'selected' : '' ?>>Tahun Terbit</option>
                            </select>
                        </div>

                        <div class="col-md-5 d-flex align-items-end justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary">Cari Buku</button>
                            <a href="search_advanced.php" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $e)
                    echo "<li>$e</li>"; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['recent'])): ?>
            <p class="small text-muted">Pencarian terakhir:
                <?php foreach ($_SESSION['recent'] as $s): ?>
                    <a href="?keyword=<?= urlencode($s) ?>"
                        class="badge bg-secondary text-decoration-none"><?= htmlspecialchars($s) ?></a>
                <?php endforeach; ?>
            </p>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Ditemukan: <strong><?= count($hasil) ?></strong> buku</h5>
            <?php if (count($hasil) > 0): ?>
                <a href="?<?= $_SERVER['QUERY_STRING'] ?>&export=csv" class="btn btn-sm btn-success">Download CSV</a>
            <?php endif; ?>
        </div>

        <div class="table-responsive bg-white p-3 border rounded">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Harga</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($hasil) > 0): ?>
                        <?php foreach ($hasil as $b): ?>
                            <tr>
                                <td><?= $b['kode'] ?></td>
                                <td><?= highlight($b['judul'], $keyword) ?></td>
                                <td><?= highlight($b['pengarang'], $keyword) ?></td>
                                <td><span class="badge bg-info text-dark"><?= $b['kategori'] ?></span></td>
                                <td><?= $b['tahun'] ?></td>
                                <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <?= $b['stok'] > 0
                                        ? "<span class='text-success'>Tersedia ({$b['stok']})</span>"
                                        : "<span class='text-danger'>Habis</span>" ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>