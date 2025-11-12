<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM struktur_kelas ORDER BY id");
$struktur = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Kelas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Struktur Kelas</h1>
        <nav>
            <a href="<?php echo $_SESSION['role'] === 'guru' ? 'admin_dashboard.php' : 'student_dashboard.php'; ?>">Dashboard</a>
            <a href="actions/logout_action.php">Logout</a>
        </nav>
    </header>

    <main>
        <table>
            <thead>
                <tr>
                    <th>Jabatan</th>
                    <th>Nama Siswa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($struktur as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['jabatan']); ?></td>
                        <td><?php echo htmlspecialchars($item['nama_siswa']); ?></td>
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
