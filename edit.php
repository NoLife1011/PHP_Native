<?php
require_once 'config/koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare('SELECT nama_siswa, kelas, tanggal, status FROM tb_absensi WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();
$stmt->close();

if (!$record) {
    echo 'Data tidak ditemukan.';
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_siswa = trim($_POST['nama_siswa'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($nama_siswa === '') {
        $errors[] = 'Nama siswa wajib diisi.';
    }
    if ($kelas === '') {
        $errors[] = 'Kelas wajib diisi.';
    }
    if ($tanggal === '') {
        $errors[] = 'Tanggal wajib diisi.';
    }
    if ($status === '') {
        $errors[] = 'Status wajib diisi.';
    }

    if (empty($errors)) {
        $update = $conn->prepare('UPDATE tb_absensi SET nama_siswa = ?, kelas = ?, tanggal = ?, status = ? WHERE id = ?');
        $update->bind_param('ssssi', $nama_siswa, $kelas, $tanggal, $status, $id);

        if ($update->execute()) {
            $success = 'Data berhasil diperbarui.';
        } else {
            $errors[] = 'Gagal menyimpan data: ' . $conn->error;
        }

        $update->close();
    }
} else {
    $nama_siswa = $record['nama_siswa'];
    $kelas = $record['kelas'];
    $tanggal = $record['tanggal'];
    $status = $record['status'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Absensi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .container { max-width: 520px; margin: 0 auto; }
        label { display: block; margin-top: 12px; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        .actions { margin-top: 16px; }
        .message { margin-bottom: 16px; padding: 10px; border-radius: 4px; }
        .message.error { background: #ffe6e6; border: 1px solid #ffb3b3; color: #a80000; }
        .message.success { background: #e6ffea; border: 1px solid #b3ffcc; color: #006600; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Absensi</h1>

        <?php if (!empty($errors)): ?>
            <div class="message error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="message success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <label for="nama_siswa">Nama Siswa</label>
            <input type="text" id="nama_siswa" name="nama_siswa" value="<?php echo htmlspecialchars($nama_siswa); ?>" required>

            <label for="kelas">Kelas</label>
            <input type="text" id="kelas" name="kelas" value="<?php echo htmlspecialchars($kelas); ?>" required>

            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($tanggal); ?>" required>

            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value=""<?php echo $status === '' ? ' selected' : ''; ?>>Pilih status</option>
                <option value="Hadir"<?php echo $status === 'Hadir' ? ' selected' : ''; ?>>Hadir</option>
                <option value="Tidak Hadir"<?php echo $status === 'Tidak Hadir' ? ' selected' : ''; ?>>Tidak Hadir</option>
                <option value="Izin"<?php echo $status === 'Izin' ? ' selected' : ''; ?>>Izin</option>
                <option value="Sakit"<?php echo $status === 'Sakit' ? ' selected' : ''; ?>>Sakit</option>
            </select>

            <div class="actions">
                <button type="submit">Simpan Perubahan</button>
                <a href="index.php">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>
