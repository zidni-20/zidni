<?php
$anggota_list = [
    [
        "id" => "AGT-001",
        "nama" => "Budi Santoso",
        "email" => "budi@email.com",
        "telepon" => "081234567890",
        "alamat" => "Jakarta",
        "tanggal_daftar" => "2024-01-15",
        "status" => "Aktif",
        "total_pinjaman" => 5
    ],
    [
        "id" => "AGT-002",
        "nama" => "joko",
        "email" => "siti@email.com",
        "telepon" => "082345678901",
        "alamat" => "Bandung",
        "tanggal_daftar" => "2024-02-10",
        "status" => "Aktif",
        "total_pinjaman" => 8
    ],
    [
        "id" => "AGT-003",
        "nama" => "wido",
        "email" => "wido@email.com",
        "telepon" => "083456789012",
        "alamat" => "Surabaya",
        "tanggal_daftar" => "2023-12-01",
        "status" => "Non-Aktif",
        "total_pinjaman" => 2
    ],
    [
        "id" => "AGT-004",
        "nama" => "dodo",
        "email" => "dodo@email.com",
        "telepon" => "084567890123",
        "alamat" => "Yogyakarta",
        "tanggal_daftar" => "2024-03-05",
        "status" => "Aktif",
        "total_pinjaman" => 12
    ],
    [
        "id" => "AGT-005",
        "nama" => "Rudi Hartono",
        "email" => "rudi@email.com",
        "telepon" => "085678901234",
        "alamat" => "Medan",
        "tanggal_daftar" => "2023-11-20",
        "status" => "Non-Aktif",
        "total_pinjaman" => 4
    ]
];


// STATISTIK

$total = count($anggota_list);
$aktif = 0;
$nonaktif = 0;
$total_pinjaman = 0;
$teraktif = null;

foreach ($anggota_list as $a) {
    if ($a['status'] == "Aktif") {
        $aktif++;
    } else {
        $nonaktif++;
    }

    $total_pinjaman += $a['total_pinjaman'];

    if ($teraktif == null || $a['total_pinjaman'] > $teraktif['total_pinjaman']) {
        $teraktif = $a;
    }
}

$rata_pinjaman = $total_pinjaman / $total;
$persen_aktif = ($aktif / $total) * 100;
$persen_nonaktif = ($nonaktif / $total) * 100;


// FILTER STATUS

$filter = $_GET['status'] ?? 'Semua';

$filtered_list = array_filter($anggota_list, function ($a) use ($filter) {
    if ($filter == 'Semua')
        return true;
    return $a['status'] == $filter;
});
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

    <h2>Statistik Anggota</h2>

    <div class="row">
        <div class="col-md-3">
            <div class="card p-3 bg-primary text-white">
                <h5>Total Anggota</h5>
                <h3><?= $total ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 bg-success text-white">
                <h5>Aktif</h5>
                <h3><?= round($persen_aktif) ?>%</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 bg-danger text-white">
                <h5>Non-Aktif</h5>
                <h3><?= round($persen_nonaktif) ?>%</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 bg-warning text-dark">
                <h5>Rata Pinjaman</h5>
                <h3><?= round($rata_pinjaman, 1) ?></h3>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <div class="card p-3">
            <h5>Anggota Teraktif</h5>
            <p><?= $teraktif['nama'] ?> (<?= $teraktif['total_pinjaman'] ?> pinjaman)</p>
        </div>
    </div>

    <hr>

    <h3>Filter Status</h3>
    <a href="?status=Semua" class="btn btn-secondary">Semua</a>
    <a href="?status=Aktif" class="btn btn-success">Aktif</a>
    <a href="?status=Non-Aktif" class="btn btn-danger">Non-Aktif</a>

    <hr>

    <h2>Daftar Anggota</h2>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th>Tanggal Daftar</th>
            <th>Status</th>
            <th>Total Pinjaman</th>
        </tr>

        <?php $no = 1;
        foreach ($filtered_list as $a): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $a['id'] ?></td>
                <td><?= $a['nama'] ?></td>
                <td><?= $a['email'] ?></td>
                <td><?= $a['telepon'] ?></td>
                <td><?= $a['alamat'] ?></td>
                <td><?= $a['tanggal_daftar'] ?></td>
                <td>
                    <?php if ($a['status'] == "Aktif"): ?>
                        <span class="badge bg-success">Aktif</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Non-Aktif</span>
                    <?php endif; ?>
                </td>
                <td><?= $a['total_pinjaman'] ?></td>
            </tr>
        <?php endforeach; ?>

    </table>

</body>

</html>