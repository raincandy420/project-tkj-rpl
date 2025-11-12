<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: login.php");
    exit();
}

// Handle form submissions for add/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $stmt = $pdo->prepare("INSERT INTO tugas (judul, deskripsi, guru_id, tanggal_deadline) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['judul'], $_POST['deskripsi'], $_SESSION['user_id'], $_POST['tanggal_deadline']]);
    } elseif (isset($_POST['delete'])) {
        // First, delete related submissions
        $stmt = $pdo->prepare("DELETE FROM pengumpulan_tugas WHERE tugas_id = ?");
        $stmt->execute([$_POST['id']]);
        // Then, delete the assignment
        $stmt = $pdo->prepare("DELETE FROM tugas WHERE id = ?");
        $stmt->execute([$_POST['id']]);
    }
    header("Location: manage_tugas.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM tugas WHERE guru_id = ? ORDER BY tanggal_deadline ASC");
$stmt->execute([$_SESSION['user_id']]);
$tugas_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tugas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Kelola Tugas</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="actions/logout_action.php">Logout</a>
        </nav>
    </header>

    <main>
        <h2>Tambah Tugas Baru</h2>
        <form method="POST">
            <input type="text" name="judul" placeholder="Judul Tugas" required>
            <textarea name="deskripsi" placeholder="Deskripsi Tugas" required></textarea>
            <input type="datetime-local" name="tanggal_deadline" required>
            <button type="submit" name="add">Tambah</button>
        </form>

        <h2>Daftar Tugas Anda</h2>
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Deadline</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tugas_list as $tugas): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($tugas['judul']); ?></td>
                        <td><?php echo htmlspecialchars($tugas['tanggal_deadline']); ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $tugas['id']; ?>">
                                <button type="submit" name="delete">Hapus</button>
                            </form>
                        </td>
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
