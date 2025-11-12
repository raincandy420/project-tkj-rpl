<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: login.php");
    exit();
}

$guru_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT 
        pt.file_path, 
        pt.tanggal_dikumpulkan, 
        t.judul AS judul_tugas, 
        u.nama_lengkap AS nama_siswa
    FROM pengumpulan_tugas pt
    JOIN tugas t ON pt.tugas_id = t.id
    JOIN users u ON pt.siswa_id = u.id
    WHERE t.guru_id = ?
    ORDER BY t.judul, u.nama_lengkap
");
$stmt->execute([$guru_id]);
$submissions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Pengumpulan Tugas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Lihat Pengumpulan Tugas</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="actions/logout_action.php">Logout</a>
        </nav>
    </header>

    <main>
        <table>
            <thead>
                <tr>
                    <th>Judul Tugas</th>
                    <th>Nama Siswa</th>
                    <th>File</th>
                    <th>Tanggal Kumpul</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($submissions as $submission): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($submission['judul_tugas']); ?></td>
                        <td><?php echo htmlspecialchars($submission['nama_siswa']); ?></td>
                        <td><a href="<?php echo htmlspecialchars($submission['file_path']); ?>" target="_blank">Lihat File</a></td>
                        <td><?php echo htmlspecialchars($submission['tanggal_dikumpulkan']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; 2025 Kelas Digital TKJ & RPL. All rights reserved.</p>
    </footer>
</body>
</html>
