<?php
// Pastikan file koneksi sudah disertakan
require_once 'config/koneksi.php';

// Inisialisasi pesan
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Gunakan kurung kurawal agar semua baris ini hanya jalan saat POST
    $nama_siswa = trim($_POST['nama_siswa'] ?? '');
    $kelas      = trim($_POST['kelas'] ?? '');
    $tanggal    = $_POST['tanggal'] ?? '';
    $status     = $_POST['status'] ?? '';

    // Contoh logika simpan sederhana
    if (!empty($nama_siswa) && !empty($kelas)) {
        $query = "INSERT INTO tb_absensi (nama_siswa, kelas, tanggal, status) VALUES ('$nama_siswa', '$kelas', '$tanggal', '$status')";
        
        if ($conn->query($query)) {
            $pesan = "<div class='alert alert-success'>Data berhasil disimpan!</div>";
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal menyimpan: " . $conn->error . "</div>";
        }
    } else {
        $pesan = "<div class='alert alert-warning'>Mohon isi semua kolom!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Siswa</title>
    <!-- Menggunakan Bootstrap CDN untuk tampilan instan -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tambah Data Siswa</h5>
                </div>
                <div class="card-body">
                    
                    <?php echo $pesan; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Siswa</label>
                            <input type="text" name="nama_siswa" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII-RPL" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Hadir">Hadir</option>
                                <option value="Izin">Izin</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Alpa">Alpa</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>