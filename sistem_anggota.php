<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body>
    <?php
    // Include functions
    require_once 'function_anggota.php';

    // Data anggota
    $anggota_list = [
        [
            "id" => "AGT-001",
            "nama" => "arman",
            "email" => "bima@email.com",
            "telepon" => "081234567890",
            "alamat" => "Pekalongan",
            "tanggal_daftar" => "2025-01-15",
            "status" => "Aktif",
            "total_pinjaman" => 5
        ],
        [
            "id" => "AGT-002",
            "nama" => "joko ",
            "email" => "joko@email.com",
            "telepon" => "082345678901",
            "alamat" => "Kuripan",
            "tanggal_daftar" => "2024-05-20",
            "status" => "Aktif",
            "total_pinjaman" => 12
        ],
        [
            "id" => "AGT-003",
            "nama" => "wido",
            "email" => "wido@email.com",
            "telepon" => "083456789012",
            "alamat" => "Yosorejo",
            "tanggal_daftar" => "2024-11-05",
            "status" => "Non-Aktif",
            "total_pinjaman" => 3
        ],
        [
            "id" => "AGT-004",
            "nama" => "wido",
            "email" => "wido@email.com",
            "telepon" => "084567890123",
            "alamat" => "Brebes",
            "tanggal_daftar" => "2023-03-10",
            "status" => "Aktif",
            "total_pinjaman" => 8
        ],
        [
            "id" => "AGT-005",
            "nama" => "arman maulana",
            "email" => "furqon@email.com",
            "telepon" => "085678901234",
            "alamat" => "pemalang",
            "tanggal_daftar" => "2023-09-25",
            "status" => "Non-Aktif",
            "total_pinjaman" => 1
        ],
        [
            "id" => "AGT-006",
            "nama" => "Nabila febrianisa",
            "email" => "Nabilahl@email.com",
            "telepon" => "086789012345",
            "alamat" => "Semarang",
            "tanggal_daftar" => "2024-04-01",
            "status" => "Aktif",
            "total_pinjaman" => 15
        ],
        [
            "id" => "AGT-007",
            "nama" => "Nur Laily",
            "email" => "Nur@email.com",
            "telepon" => "087890123456",
            "alamat" => "Kendal",
            "tanggal_daftar" => "2023-12-18",
            "status" => "Aktif",
            "total_pinjaman" => 7
        ],
    ];

    // Panggil functions statistik
    $total_anggota = hitung_total_anggota($anggota_list);
    $total_aktif = hitung_anggota_aktif($anggota_list);
    $total_non_aktif = $total_anggota - $total_aktif;
    $rata_rata_pinjaman = hitung_rata_rata_pinjaman($anggota_list);
    $anggota_teraktif = cari_anggota_teraktif($anggota_list);
    $persen_aktif = ($total_aktif / $total_anggota) * 100;
    $persen_non_aktif = ($total_non_aktif / $total_anggota) * 100;

    // Filter aktif & non-aktif
    $anggota_aktif = filter_by_status($anggota_list, "Aktif");
    $anggota_non_aktif = filter_by_status($anggota_list, "Non-Aktif");

    // Sort & Search
    $anggota_sorted = sort_by_nama($anggota_list);
    $keyword_search = "Yanto"; // contoh pencarian saya terapkan menggunakan nama "Yanto"
    $hasil_search = search_by_nama($anggota_list, $keyword_search);
    ?>

    <div class="container mt-5">
        <h1 class="mb-4"><i class="bi bi-people"></i> Sistem Anggota Perpustakaan</h1>

        <!-- Dashboard Statistik -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-primary h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-people fs-2"></i>
                        <h5 class="card-title mt-2">Total Anggota</h5>
                        <h2><?php echo $total_anggota; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-success h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-person-check fs-2"></i>
                        <h5 class="card-title mt-2">Anggota Aktif</h5>
                        <h2><?php echo $total_aktif; ?></h2>
                        <p class="mb-0"><?php echo number_format($persen_aktif, 1); ?>% dari total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-danger h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-person-x fs-2"></i>
                        <h5 class="card-title mt-2">Non-Aktif</h5>
                        <h2><?php echo $total_non_aktif; ?></h2>
                        <p class="mb-0"><?php echo number_format($persen_non_aktif, 1); ?>% dari total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-info h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-book fs-2"></i>
                        <h5 class="card-title mt-2">Rata-rata Pinjaman</h5>
                        <h2><?php echo number_format($rata_rata_pinjaman, 1); ?></h2>
                        <p class="mb-0">Buku per Anggota</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Anggota Teraktif -->
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-trophy"></i> Anggota Teraktif</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">ID</th>
                        <td>: <?php echo $anggota_teraktif["id"]; ?></td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>: <?php echo $anggota_teraktif["nama"]; ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>: <?php echo $anggota_teraktif["email"]; ?></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>: <?php echo $anggota_teraktif["alamat"]; ?></td>
                    </tr>
                    <tr>
                        <th>Tgl Daftar</th>
                        <td>: <?php echo format_tanggal_indo($anggota_teraktif["tanggal_daftar"]); ?></td>
                    </tr>
                    <tr>
                        <th>Total Pinjaman</th>
                        <td>: <span
                                class="badge bg-warning text-dark"><?php echo $anggota_teraktif["total_pinjaman"]; ?>
                                buku</span></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Tabel Semua Anggota -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-table"></i> Semua Anggota</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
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
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($anggota_list as $anggota):
                            $warna = ($anggota["status"] == "Aktif") ? "table-success" : "table-danger";
                            ?>
                            <tr class="<?= $warna ?>">
                                <td><?= $no++ ?></td>
                                <td><?= $anggota["id"] ?></td>
                                <td><?= $anggota["nama"] ?></td>
                                <td>
                                    <?php if (validasi_email($anggota["email"])): ?>
                                        <?= $anggota["email"] ?>
                                        <span class="badge bg-success">Valid</span>
                                    <?php else: ?>
                                        <?= $anggota["email"] ?>
                                        <span class="badge bg-danger">Tidak Valid</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $anggota["telepon"] ?></td>
                                <td><?= $anggota["alamat"] ?></td>
                                <td><?= format_tanggal_indo($anggota["tanggal_daftar"]) ?></td>
                                <td>
                                    <?php if ($anggota["status"] == "Aktif"): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Non-Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $anggota["total_pinjaman"] ?> buku</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Anggota Aktif -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-person-check"></i> Anggota Aktif</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Tanggal Daftar</th>
                            <th>Total Pinjaman</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($anggota_aktif as $anggota):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $anggota["id"] ?></td>
                                <td><?= $anggota["nama"] ?></td>
                                <td><?= $anggota["email"] ?></td>
                                <td><?= $anggota["alamat"] ?></td>
                                <td><?= format_tanggal_indo($anggota["tanggal_daftar"]) ?></td>
                                <td><?= $anggota["total_pinjaman"] ?> buku</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Anggota Non-Aktif -->
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-person-x"></i> Anggota Non-Aktif</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Tanggal Daftar</th>
                            <th>Total Pinjaman</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($anggota_non_aktif as $anggota):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $anggota["id"] ?></td>
                                <td><?= $anggota["nama"] ?></td>
                                <td><?= $anggota["email"] ?></td>
                                <td><?= $anggota["alamat"] ?></td>
                                <td><?= format_tanggal_indo($anggota["tanggal_daftar"]) ?></td>
                                <td><?= $anggota["total_pinjaman"] ?> buku</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BONUS: Sort by Nama A-Z -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-sort-alpha-down"></i> Anggota Diurutkan A-Z</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-info">
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Total Pinjaman</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($anggota_sorted as $anggota):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $anggota["id"] ?></td>
                                <td><?= $anggota["nama"] ?></td>
                                <td>
                                    <?php if ($anggota["status"] == "Aktif"): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Non-Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $anggota["total_pinjaman"] ?> buku</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Search by Nama -->
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-search"></i> Hasil Pencarian: "<?= $keyword_search ?>"</h5>
            </div>
            <div class="card-body">
                <?php if (count($hasil_search) > 0): ?>
                    <table class="table table-bordered table-hover">
                        <thead class="table-secondary">
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Status</th>
                                <th>Total Pinjaman</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($hasil_search as $anggota):
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $anggota["id"] ?></td>
                                    <td><?= $anggota["nama"] ?></td>
                                    <td>
                                        <?php if ($anggota["status"] == "Aktif"): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Non-Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $anggota["total_pinjaman"] ?> buku</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning">
                        Tidak ada anggota dengan nama "<?= $keyword_search ?>"
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>