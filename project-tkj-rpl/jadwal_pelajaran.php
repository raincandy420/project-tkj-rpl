<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM jadwal_pelajaran ORDER BY hari, jam_mulai");
$jadwal = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pelajaran</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Jadwal Pelajaran</h1>
        <nav>
            <a href="<?php echo $_SESSION['role'] === 'guru' ? 'admin_dashboard.php' : 'student_dashboard.php'; ?>">Dashboard</a>
            <a href="actions/logout_action.php">Logout</a>
        </nav>
    </header>

    <main>
        <table>
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jadwal as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['hari']); ?></td>
                        <td><?php echo htmlspecialchars($item['jam_mulai']) . ' - ' . htmlspecialchars($item['jam_selesai']); ?></td>
                        <td><?php echo htmlspecialchars($item['mata_pelajaran']); ?></td>
                        <td><?php echo htmlspecialchars($item['guru_pengajar']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; 2025 Digital Classroom. All rights reserved.</p>
    </footer>
</body>
</html>
