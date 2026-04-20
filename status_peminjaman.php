<?php
// Data Anggota
$nama_anggota = "Budi Santoso";
$total_pinjaman = 2;
$buku_terlambat = 1;
$hari_keterlambatan = 5; // hari

// Aturan
$maks_pinjaman = 3;
$denda_per_hari = 1000;
$maks_denda = 50000;


// HITUNG DENDA

$total_denda = 0;

if ($buku_terlambat > 0) {
    $total_denda = $buku_terlambat * $hari_keterlambatan * $denda_per_hari;

    // Batasi maksimal denda
    if ($total_denda > $maks_denda) {
        $total_denda = $maks_denda;
    }
}


// CEK STATUS PEMINJAMAN

$status = "";

if ($buku_terlambat > 0) {
    $status = "Tidak bisa meminjam (masih ada buku terlambat)";
} elseif ($total_pinjaman >= $maks_pinjaman) {
    $status = "Tidak bisa meminjam (sudah mencapai batas maksimal)";
} else {
    $status = "Bisa meminjam buku";
}


// LEVEL MEMBER (SWITCH)

$level = "";

switch (true) {
    case ($total_pinjaman >= 0 && $total_pinjaman <= 5):
        $level = "Bronze";
        break;
    case ($total_pinjaman >= 6 && $total_pinjaman <= 15):
        $level = "Silver";
        break;
    case ($total_pinjaman > 15):
        $level = "Gold";
        break;
    default:
        $level = "Tidak diketahui";
        break;
}


// FUNGSI RUPIAH

function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ',', '.');
}


// OUTPUT

?>

<!DOCTYPE html>
<html>

<head>
    <title>Status Peminjaman</title>
</head>

<body>

    <h2>Informasi Anggota</h2>
    <p><strong>Nama:</strong> <?= $nama_anggota ?></p>
    <p><strong>Total Pinjaman:</strong> <?= $total_pinjaman ?></p>
    <p><strong>Level Member:</strong> <?= $level ?></p>

    <hr>

    <h3>Status Peminjaman</h3>
    <p><?= $status ?></p>

    <?php if ($buku_terlambat > 0): ?>
        <p><strong>Peringatan:</strong> Anda memiliki keterlambatan!</p>
        <p><strong>Jumlah Buku Terlambat:</strong> <?= $buku_terlambat ?></p>
        <p><strong>Hari Keterlambatan:</strong> <?= $hari_keterlambatan ?> hari</p>
        <p><strong>Total Denda:</strong> <?= rupiah($total_denda) ?></p>
    <?php else: ?>
        <p>Tidak ada keterlambatan.</p>
    <?php endif; ?>

</body>

</html>