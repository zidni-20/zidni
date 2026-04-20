<?php
// Inisialisasi variabel untuk menampung input dan pesan error
$data = ['nama' => '', 'email' => '', 'telepon' => '', 'alamat' => '', 'gender' => '', 'tgl_lahir' => '', 'pekerjaan' => ''];
$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitasi input dasar
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    // --- Validasi Nama ---
    if (empty($data['nama'])) {
        $errors['nama'] = "Nama lengkap wajib diisi.";
    } elseif (strlen($data['nama']) < 3) {
        $errors['nama'] = "Nama minimal 3 karakter.";
    }

    // --- Validasi Email ---
    if (empty($data['email'])) {
        $errors['email'] = "Email wajib diisi.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid.";
    }

    // --- Validasi Telepon ---
    if (empty($data['telepon'])) {
        $errors['telepon'] = "Nomor telepon wajib diisi.";
    } elseif (!preg_match("/^08[0-9]{8,11}$/", $data['telepon'])) {
        $errors['telepon'] = "Format: 08xxxxxxxxxx (10-13 digit).";
    }

    // --- Validasi Alamat ---
    if (empty($data['alamat'])) {
        $errors['alamat'] = "Alamat wajib diisi.";
    } elseif (strlen($data['alamat']) < 10) {
        $errors['alamat'] = "Alamat minimal 10 karakter.";
    }

    // --- Validasi Jenis Kelamin ---
    if (empty($data['gender'])) {
        $errors['gender'] = "Pilih jenis kelamin.";
    }

    // --- Validasi Tanggal Lahir (Min 10 Tahun) ---
    if (empty($data['tgl_lahir'])) {
        $errors['tgl_lahir'] = "Tanggal lahir wajib diisi.";
    } else {
        $birthDate = new DateTime($data['tgl_lahir']);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
        if ($age < 10) {
            $errors['tgl_lahir'] = "Umur minimal 10 tahun.";
        }
    }

    // --- Validasi Pekerjaan ---
    if (empty($data['pekerjaan'])) {
        $errors['pekerjaan'] = "Pilih pekerjaan.";
    }

    // Cek jika tidak ada error
    if (empty($errors)) {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { max-width: 700px; margin-top: 50px; margin-bottom: 50px; }
    </style>
</head>
<body>

<div class="container">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Registrasi Anggota</h4>
        </div>
        <div class="card-body">
            <form action="" method="POST" novalidate>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['nama']) ?>">
                    <div class="invalid-feedback"><?= $errors['nama'] ?? '' ?></div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['email']) ?>">
                        <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="telepon" class="form-control <?= isset($errors['telepon']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['telepon']) ?>" placeholder="081234567890">
                        <div class="invalid-feedback"><?= $errors['telepon'] ?? '' ?></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control <?= isset($errors['alamat']) ? 'is-invalid' : '' ?>" rows="3"><?= htmlspecialchars($data['alamat']) ?></textarea>
                    <div class="invalid-feedback"><?= $errors['alamat'] ?? '' ?></div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label d-block">Jenis Kelamin</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input <?= isset($errors['gender']) ? 'is-invalid' : '' ?>" type="radio" name="gender" value="Laki-laki" <?= $data['gender'] == 'Laki-laki' ? 'checked' : '' ?>>
                            <label class="form-check-label">Laki-laki</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input <?= isset($errors['gender']) ? 'is-invalid' : '' ?>" type="radio" name="gender" value="Perempuan" <?= $data['gender'] == 'Perempuan' ? 'checked' : '' ?>>
                            <label class="form-check-label">Perempuan</label>
                        </div>
                        <div class="text-danger small" style="font-size: 0.875em;"><?= $errors['gender'] ?? '' ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" class="form-control <?= isset($errors['tgl_lahir']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($data['tgl_lahir']) ?>">
                        <div class="invalid-feedback"><?= $errors['tgl_lahir'] ?? '' ?></div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Pekerjaan</label>
                    <select name="pekerjaan" class="form-select <?= isset($errors['pekerjaan']) ? 'is-invalid' : '' ?>">
                        <option value="">-- Pilih Pekerjaan --</option>
                        <?php
                        $jobs = ['Pelajar', 'Mahasiswa', 'Pegawai', 'Lainnya'];
                        foreach ($jobs as $job) {
                            $selected = ($data['pekerjaan'] == $job) ? 'selected' : '';
                            echo "<option value=\"$job\" $selected>$job</option>";
                        }
                        ?>
                    </select>
                    <div class="invalid-feedback"><?= $errors['pekerjaan'] ?? '' ?></div>
                </div>

                <button type="submit" class="btn btn-primary w-100">Daftar Anggota</button>
            </form>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Selamat! Registrasi berhasil dilakukan.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <div class="card border-success shadow-sm">
            <div class="card-header bg-success text-white">Data Anggota Terdaftar</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th width="150">Nama</th><td>: <?= htmlspecialchars($data['nama']) ?></td></tr>
                    <tr><th>Email</th><td>: <?= htmlspecialchars($data['email']) ?></td></tr>
                    <tr><th>Telepon</th><td>: <?= htmlspecialchars($data['telepon']) ?></td></tr>
                    <tr><th>Alamat</th><td>: <?= nl2br(htmlspecialchars($data['alamat'])) ?></td></tr>
                    <tr><th>Jenis Kelamin</th><td>: <?= $data['gender'] ?></td></tr>
                    <tr><th>Tanggal Lahir</th><td>: <?= date('d F Y', strtotime($data['tgl_lahir'])) ?></td></tr>
                    <tr><th>Pekerjaan</th><td>: <?= $data['pekerjaan'] ?></td></tr>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>