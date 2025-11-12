<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: login.php");
    exit();
}

// Handle form submissions for add/edit/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        // Add logic
        $stmt = $pdo->prepare("INSERT INTO struktur_kelas (jabatan, nama_siswa) VALUES (?, ?)");
        $stmt->execute([$_POST['jabatan'], $_POST['nama_siswa']]);
    } elseif (isset($_POST['delete'])) {
        // Delete logic
        $stmt = $pdo->prepare("DELETE FROM struktur_kelas WHERE id = ?");
        $stmt->execute([$_POST['id']]);
    }
    header("Location: manage_struktur_kelas.php");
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
    <title>Kelola Struktur Kelas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Kelola Struktur Kelas</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="actions/logout_action.php">Logout</a>
        </nav>
    </header>

    <main>
        <h2>Tambah Jabatan Baru</h2>
        <form method="POST">
            <input type="text" name="jabatan" placeholder="Jabatan" required>
            <input type="text" name="nama_siswa" placeholder="Nama Siswa" required>
            <button type="submit" name="add">Tambah</button>
        </form>

        <h2>Daftar Struktur Kelas</h2>
        <table>
            <thead>
                <tr>
                    <th>Jabatan</th>
                    <th>Nama Siswa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($struktur as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['jabatan']); ?></td>
                        <td><?php echo htmlspecialchars($item['nama_siswa']); ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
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
