<?php
require_once 'config/koneksi.php';

// Ambil data dari database
$query = "SELECT * FROM tb_absensi ORDER BY tanggal DESC, id DESC";
$result = $conn->query($query);

// Hitung statistik
$total_siswa = 0;
$total_hadir = 0;
$total_tidak = 0;
$total_izin = 0;
$total_sakit = 0;

if ($result && $result->num_rows > 0) {
    $records = [];
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
        $total_siswa++;
        switch ($row['status']) {
            case 'Hadir': $total_hadir++; break;
            case 'Tidak Hadir': $total_tidak++; break;
            case 'Izin': $total_izin++; break;
            case 'Sakit': $total_sakit++; break;
        }
    }
    // Reset pointer result
    $result->data_seek(0);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Honkai: Star Rail - Trailblazer Attendance System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: radial-gradient(circle at 20% 30%, #0a0c1a, #03050b);
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            padding: 24px;
        }

        /* Container utama */
        .starrail-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Card karakter utama */
        .starrail-card {
            background: linear-gradient(145deg, rgba(18, 22, 40, 0.85) 0%, rgba(8, 12, 24, 0.9) 100%);
            backdrop-filter: blur(10px);
            border-radius: 42px;
            border: 1px solid rgba(255, 215, 120, 0.25);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(255, 210, 100, 0.15) inset;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .hsr-header {
            padding: 20px 28px 12px 28px;
            border-bottom: 1px solid rgba(255, 200, 100, 0.3);
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;
            background: rgba(0, 0, 0, 0.3);
        }

        .game-logo {
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: 2px;
            background: linear-gradient(135deg, #FFE6B0, #FFB347);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .exp-tag {
            background: rgba(0, 0, 0, 0.6);
            padding: 4px 14px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #ffd966;
            border: 1px solid rgba(255, 200, 80, 0.5);
        }

        .character-main {
            padding: 20px 28px 24px 28px;
        }

        .name-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .char-name {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #FFFFFF, #E2E8F0);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .char-name small {
            font-size: 0.85rem;
            background: none;
            color: #FFD966;
            margin-left: 10px;
        }

        .cholo-sign {
            background: linear-gradient(90deg, #EAB308, #FACC15);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: 800;
            font-size: 0.8rem;
            margin-left: 10px;
        }

        .rarity {
            display: flex;
            gap: 4px;
            color: #FFD966;
            font-size: 1.3rem;
        }

        .info-badge {
            display: flex;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .gender-badge {
            background: rgba(255, 220, 150, 0.12);
            padding: 6px 20px;
            border-radius: 60px;
            font-weight: 700;
            border-left: 3px solid #FFB347;
            color: #FFE0A3;
        }

        .path-badge {
            background: rgba(0, 0, 0, 0.5);
            padding: 6px 20px;
            border-radius: 60px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(255, 170, 80, 0.4);
        }

        .va-section {
            display: flex;
            gap: 24px;
            background: rgba(0, 0, 0, 0.45);
            border-radius: 28px;
            padding: 10px 24px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .va-item {
            display: flex;
            flex-direction: column;
        }

        .va-label {
            font-size: 0.7rem;
            font-weight: 600;
            color: #FFCF8A;
        }

        .va-name {
            font-weight: 700;
            font-size: 1rem;
            color: #F0F3FA;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin: 20px 0;
        }

        .stat-card {
            background: rgba(0, 0, 0, 0.5);
            border-radius: 20px;
            padding: 12px 16px;
            text-align: center;
            border: 1px solid rgba(255, 200, 100, 0.25);
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: #FFD966;
        }

        .stat-label {
            font-size: 0.7rem;
            color: #aaadcc;
            text-transform: uppercase;
        }

        /* Tabel absensi gaya HSR */
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        .attendance-table th {
            text-align: left;
            padding: 14px 12px;
            background: rgba(0, 0, 0, 0.5);
            color: #FFD966;
            font-weight: 600;
            font-size: 0.8rem;
            border-bottom: 1px solid rgba(255, 200, 80, 0.3);
        }

        .attendance-table td {
            padding: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: #e2e8f0;
        }

        .attendance-table tr:hover {
            background: rgba(255, 200, 100, 0.08);
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-Hadir { background: rgba(34, 197, 94, 0.2); color: #4ade80; border: 1px solid #22c55e; }
        .status-Tidak-Hadir { background: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid #ef4444; }
        .status-Izin { background: rgba(59, 130, 246, 0.2); color: #60a5fa; border: 1px solid #3b82f6; }
        .status-Sakit { background: rgba(168, 85, 247, 0.2); color: #c084fc; border: 1px solid #a855f7; }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            padding: 4px 12px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.7rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-edit {
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
            border: 1px solid #22c55e;
        }

        .btn-edit:hover {
            background: #22c55e;
            color: #000;
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border: 1px solid #ef4444;
        }

        .btn-delete:hover {
            background: #ef4444;
            color: #fff;
        }

        .btn-add {
            background: linear-gradient(135deg, #FFB347, #FF8C00);
            color: #000;
            font-weight: 700;
            padding: 10px 24px;
            border-radius: 40px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.2s;
        }

        .btn-add:hover {
            transform: scale(1.02);
        }

        .footer-note {
            background: rgba(0, 0, 0, 0.5);
            padding: 14px 28px;
            border-top: 1px solid rgba(255, 200, 100, 0.3);
            display: flex;
            justify-content: space-between;
            font-size: 0.7rem;
            color: #FFDAA5;
        }

        .catchphrase {
            margin-top: 16px;
            text-align: center;
            padding: 12px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 28px;
            color: #FBD38D;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .character-main { padding: 16px; }
            .hsr-header { padding: 16px; }
            .attendance-table th, .attendance-table td { padding: 8px; font-size: 0.75rem; }
            .action-buttons { flex-direction: column; gap: 4px; }
        }
    </style>
</head>
<body>
    <div class="starrail-container">
        <!-- Card Utama Character Profile -->
        <div class="starrail-card">
            <div class="hsr-header">
                <div class="game-logo">HONKAI:STARRAIL <span style="font-size:0.8rem;">✦</span></div>
                <div class="exp-tag">✦ ATTENDANCE SYSTEM v1.0 ✦</div>
            </div>

            <div class="character-main">
                <div class="name-row">
                    <div class="char-name">
                        CAELUS <small>「Trailblazer」</small>
                        <span class="cholo-sign">🔥 CHOLO MALE 🔥</span>
                    </div>
                    <div class="rarity">
                        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                </div>

                <div class="info-badge">
                    <div class="gender-badge">
                        ⚡ MALE · STELLARON HUNTER
                    </div>
                    <div class="path-badge">
                        <span>⚔️</span> DESTRUCTION
                    </div>
                </div>

                <div class="va-section">
                    <div class="va-item">
                        <span class="va-label">VA (JP)</span>
                        <span class="va-name">Ishikawa Yui 🎙️</span>
                    </div>
                    <div class="va-item">
                        <span class="va-label">VA (EN)</span>
                        <span class="va-name">Alejandro Saab (Cholo Vibe)</span>
                    </div>
                    <div class="va-item">
                        <span class="va-label">⭐ DIVISION</span>
                        <span class="va-name">ABSENSI CORPS</span>
                    </div>
                </div>

                <!-- Statistik dari database tb_absensi -->
                <div class="stat-grid">
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $total_siswa; ?></div>
                        <div class="stat-label">Total Records</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" style="color:#4ade80;"><?php echo $total_hadir; ?></div>
                        <div class="stat-label">⚡ HADIR</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" style="color:#f87171;"><?php echo $total_tidak; ?></div>
                        <div class="stat-label">❌ TIDAK HADIR</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" style="color:#60a5fa;"><?php echo $total_izin + $total_sakit; ?></div>
                        <div class="stat-label">📋 IZIN + SAKIT</div>
                    </div>
                </div>

                <!-- Tombol Tambah Data seperti UI game -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin: 20px 0 16px 0; flex-wrap: wrap; gap: 12px;">
                    <a href="tambah.php" class="btn-add">➕ TAMBAH DATA ABSENSI</a>
                    <span style="color:#aaadcc; font-size:0.7rem;">✦ EXPE +320 ✦</span>
                </div>

                <!-- Tabel Data Absensi -->
                <div style="overflow-x: auto;">
                    <table class="attendance-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NAMA SISWA</th>
                                <th>KELAS</th>
                                <th>TANGGAL</th>
                                <th>STATUS</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($records) && count($records) > 0): ?>
                                <?php foreach ($records as $row): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                        <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                                        <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo str_replace(' ', '-', htmlspecialchars($row['status'])); ?>">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="edit.php?id=<?php echo urlencode($row['id']); ?>" class="btn-icon btn-edit">EDIT</a>
                                                <a href="hapus.php?id=<?php echo urlencode($row['id']); ?>" class="btn-icon btn-delete" onclick="return confirm('Hapus data ini?');">HAPUS</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 32px; color: #aaadcc;">
                                        ✦ Belum ada data absensi. Klik "TAMBAH DATA" untuk memulai ✦
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="catchphrase">
                    “🔥 <strong>You won't regret</strong> bringing this Cholo Trailblazer to manage attendance 🔥”<br>
                    <span style="font-size: 0.7rem;">✧ Sistem Absensi Terintegrasi | Data tersimpan di database db_absensi_siswa ✧</span>
                </div>
            </div>

            <div class="footer-note">
                <span>✦ TRAILBLAZER · STAR RANK 5 ✦</span>
                <span>✦ “ABSENSI MASTER” ✦</span>
                <span>✦ tb_absensi active ✦</span>
            </div>
        </div>
    </div>
</body>
</html>