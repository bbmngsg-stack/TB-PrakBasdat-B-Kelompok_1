<?php

require '../koneksi.php';
/** @var mysqli $koneksi */

$pageTitle = 'Tambah Pegawai';
$error = '';

// Ambil data departemen untuk dropdown
$deptList = mysqli_query(
    $koneksi,
    "SELECT * FROM departemen ORDER BY nama ASC"
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nip          = trim($_POST['nip']);
    $nama         = trim($_POST['nama']);
    $idDept       = (int) ($_POST['id_departemen'] ?? 0);
    $jabatan      = trim($_POST['jabatan']);
    $gaji         = (float) ($_POST['gaji'] ?? 0);
    $noHp         = trim($_POST['no_hp']);
    $email        = trim($_POST['email']);
    $tglMasuk     = trim($_POST['tgl_masuk']);
    $status       = trim($_POST['status']);

    // Validasi
    if (
        empty($nip) ||
        empty($nama) ||
        !$idDept ||
        empty($jabatan) ||
        empty($tglMasuk)
    ) {

        $error = 'Field bertanda * wajib diisi!';
    } else {

        // Cek NIP duplikat
        $cek = mysqli_query(
            $koneksi,
            "SELECT id FROM pegawai WHERE nip = '$nip'"
        );

        if (mysqli_num_rows($cek) > 0) {

            $error = 'NIP sudah terdaftar, gunakan NIP lain!';
        } else {

            $query = "
                INSERT INTO pegawai
                (
                    nip,
                    nama,
                    id_departemen,
                    jabatan,
                    gaji,
                    no_hp,
                    email,
                    tgl_masuk,
                    status
                )
                VALUES
                (
                    '$nip',
                    '$nama',
                    $idDept,
                    '$jabatan',
                    $gaji,
                    '$noHp',
                    '$email',
                    '$tglMasuk',
                    '$status'
                )
            ";

            if (mysqli_query($koneksi, $query)) {

                header('Location: index.php?pesan=tambah');
                exit;
            } else {

                $error = 'Gagal menyimpan: ' . mysqli_error($koneksi);
            }
        }
    }
}

require '../dashboard/navbar.php';

?>

<div class="container mt-4">

    <div class="mb-4">
        <a href="index.php" class="text-decoration-none text-muted small">
            ← Kembali ke Daftar Pegawai
        </a>

        <h4 class="fw-bold mt-1">
            Tambah Pegawai Baru
        </h4>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger py-2">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="card">

        <div class="card-header bg-primary text-white">
            Form Data Pegawai

            <small
                class="d-block opacity-75 fw-normal"
                style="font-size:0.75rem;"
            >
                INSERT INTO pegawai (...) VALUES (...)
            </small>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="row g-3">

                    <!-- NIP -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            NIP <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="nip"
                            class="form-control font-monospace"
                            placeholder="Contoh: 2024001"
                            value="<?= htmlspecialchars($_POST['nip'] ?? '') ?>"
                        >
                    </div>

                    <!-- Nama -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Nama lengkap pegawai"
                            value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                        >
                    </div>

                    <!-- Departemen -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Departemen <span class="text-danger">*</span>
                        </label>

                        <select name="id_departemen" class="form-select">
                            <option value="">
                                -- Pilih Departemen --
                            </option>

                            <?php while ($d = mysqli_fetch_assoc($deptList)): ?>
                                <option
                                    value="<?= $d['id'] ?>"
                                    <?= (
                                        isset($_POST['id_departemen']) &&
                                        $_POST['id_departemen'] == $d['id']
                                    ) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($d['nama']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Jabatan -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Jabatan <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="jabatan"
                            class="form-control"
                            placeholder="Contoh: Staff IT"
                            value="<?= htmlspecialchars($_POST['jabatan'] ?? '') ?>"
                        >
                    </div>

                    <!-- Gaji -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Gaji Pokok
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">Rp</span>

                            <input
                                type="number"
                                name="gaji"
                                min="0"
                                class="form-control"
                                placeholder="Contoh: 5000000"
                                value="<?= htmlspecialchars($_POST['gaji'] ?? '') ?>"
                            >
                        </div>
                    </div>

                    <!-- Tanggal Masuk -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Tanggal Masuk <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="tgl_masuk"
                            class="form-control"
                            value="<?= htmlspecialchars($_POST['tgl_masuk'] ?? '') ?>"
                        >
                    </div>

                    <!-- No HP -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            No. HP
                        </label>

                        <input
                            type="text"
                            name="no_hp"
                            class="form-control font-monospace"
                            placeholder="081234567890"
                            value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>"
                        >
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="nama@perusahaan.com"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        >
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Status
                        </label>

                        <select name="status" class="form-select">

                            <option
                                value="aktif"
                                <?= (($_POST['status'] ?? '') === 'aktif') ? 'selected' : '' ?>
                            >
                                Aktif
                            </option>

                            <option
                                value="nonaktif"
                                <?= (($_POST['status'] ?? '') === 'nonaktif') ? 'selected' : '' ?>
                            >
                                Non-Aktif
                            </option>

                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary fw-semibold px-4"
                    >
                        Simpan Data
                    </button>

                    <a
                        href="index.php"
                        class="btn btn-outline-secondary"
                    >
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<?php require '../dashboard/footer.php'; ?>