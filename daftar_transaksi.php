<?php
// Statistik
$total_transaksi = 0;
$dipinjam = 0;
$dikembalikan = 0;

// Simpan data transaksi
$data_transaksi = [];

for ($i = 1; $i <= 10; $i++) {

    // Skip transaksi genap
    if ($i % 2 == 0) {
        continue;
    }

    // Stop di transaksi ke-8
    if ($i == 8) {
        break;
    }

    // Generate data
    $id_transaksi = "TRX-" . str_pad($i, 4, "0", STR_PAD_LEFT);
    $nama_peminjam = "Anggota " . $i;
    $judul_buku = "Buku Teknologi Vol. " . $i;
    $tanggal_pinjam = date('Y-m-d', strtotime("-$i days"));
    $tanggal_kembali = date('Y-m-d', strtotime("+7 days", strtotime($tanggal_pinjam)));
    $status = ($i % 3 == 0) ? "Dikembalikan" : "Dipinjam";

    // Hitung hari sejak pinjam
    $hari_sejak_pinjam = (strtotime(date('Y-m-d')) - strtotime($tanggal_pinjam)) / (60 * 60 * 24);

    // Statistik
    $total_transaksi++;
    if ($status == "Dipinjam") {
        $dipinjam++;
    } else {
        $dikembalikan++;
    }

    // Simpan ke array
    $data_transaksi[] = [
        'no' => $total_transaksi,
        'id' => $id_transaksi,
        'nama' => $nama_peminjam,
        'judul' => $judul_buku,
        'tgl_pinjam' => $tanggal_pinjam,
        'tgl_kembali' => $tanggal_kembali,
        'status' => $status,
        'hari' => $hari_sejak_pinjam
    ];
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Daftar Transaksi</title>
    <style>
        body {
            font-family: Arial;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        .badge {
            padding: 5px 10px;
            color: white;
            border-radius: 5px;
        }

        .dipinjam {
            background-color: orange;
        }

        .kembali {
            background-color: green;
        }
    </style>
</head>

<body>

    <h2>Statistik Transaksi</h2>
    <p><strong>Total Transaksi:</strong> <?= $total_transaksi ?></p>
    <p><strong>Masih Dipinjam:</strong> <?= $dipinjam ?></p>
    <p><strong>Sudah Dikembalikan:</strong> <?= $dikembalikan ?></p>

    <hr>

    <h2>Daftar Transaksi</h2>

    <table>
        <tr>
            <th>No</th>
            <th>ID Transaksi</th>
            <th>Nama</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Hari Sejak Pinjam</th>
            <th>Status</th>
        </tr>

        <?php foreach ($data_transaksi as $trx): ?>
            <tr>
                <td><?= $trx['no'] ?></td>
                <td><?= $trx['id'] ?></td>
                <td><?= $trx['nama'] ?></td>
                <td><?= $trx['judul'] ?></td>
                <td><?= $trx['tgl_pinjam'] ?></td>
                <td><?= $trx['tgl_kembali'] ?></td>
                <td><?= $trx['hari'] ?> hari</td>
                <td>
                    <?php if ($trx['status'] == "Dipinjam"): ?>
                        <span class="badge dipinjam">Dipinjam</span>
                    <?php else: ?>
                        <span class="badge kembali">Dikembalikan</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>

</body>

</html>