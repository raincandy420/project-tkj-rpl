<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->query("SELECT tugas.*, users.nama_lengkap as guru_nama FROM tugas JOIN users ON tugas.guru_id = users.id ORDER BY tanggal_deadline ASC");
$tugas_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Daftar Tugas</h1>
        <nav>
            <a href="<?php echo $_SESSION['role'] === 'guru' ? 'admin_dashboard.php' : 'student_dashboard.php'; ?>">Dashboard</a>
            <a href="actions/logout_action.php">Logout</a>
        </nav>
    </header>

    <main>
        <?php foreach ($tugas_list as $tugas): ?>
            <div class="tugas">
                <h3><?php echo htmlspecialchars($tugas['judul']); ?></h3>
                <p><strong>Guru:</strong> <?php echo htmlspecialchars($tugas['guru_nama']); ?></p>
                <p><strong>Deadline:</strong> <?php echo htmlspecialchars($tugas['tanggal_deadline']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($tugas['deskripsi'])); ?></p>
            </div>
        <?php endforeach; ?>
    </main>

    <footer>
        <p>&copy; 2025 Digital Classroom. All rights reserved.</p>
    </footer>
</body>
</html>
