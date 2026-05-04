<?php
require_once 'config/koneksi.php';

$message = filter_input(INPUT_GET, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$error = filter_input(INPUT_GET, 'error', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$query = "SELECT * FROM tb_absensi ORDER BY id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Absensi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f9f9f9; }
        .container { max-width: 960px; margin: 0 auto; background: #fff; padding: 24px; box-shadow: 0 0 16px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; }
        .actions { margin-bottom: 16px; }
        .actions a { display: inline-block; margin-right: 8px; padding: 10px 16px; background: #007bff; color: #fff; text-decoration: none; border-radius: 4px; }
        .actions a:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f3f3f3; }
        tr:nth-child(even) { background: #fafafa; }
        .button-edit, .button-delete { padding: 6px 10px; border-radius: 4px; color: #fff; text-decoration: none; }
        .button-edit { background: #28a745; }
        .button-delete { background: #dc3545; }
        .no-data { padding: 18px; text-align: center; }
        .message { margin-bottom: 16px; padding: 10px; border-radius: 4px; }
        .message.success { background: #e6ffea; border: 1px solid #b3ffcc; color: #006600; }
        .message.error { background: #ffe6e6; border: 1px solid #ffb3b3; color: #a80000; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Daftar Absensi</h1>

        <?php if ($message): ?>
            <div class="message success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="actions">
            <a href="tambah.php">Tambah Data</a>
        </div>

        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                            <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                            <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td>
                                <a class="button-edit" href="edit.php?id=<?php echo urlencode($row['id']); ?>">Edit</a>
                                <a class="button-delete" href="hapus.php?id=<?php echo urlencode($row['id']); ?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-data">Belum ada data absensi.</div>
        <?php endif; ?>
    </div>
</body>
</html>
