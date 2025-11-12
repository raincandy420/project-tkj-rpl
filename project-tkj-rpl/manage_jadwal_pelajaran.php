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
        $stmt = $pdo->prepare("INSERT INTO jadwal_pelajaran (hari, jam_mulai, jam_selesai, mata_pelajaran, guru_pengajar) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['hari'], $_POST['jam_mulai'], $_POST['jam_selesai'], $_POST['mata_pelajaran'], $_POST['guru_pengajar']]);
    } elseif (isset($_POST['delete'])) {
        // Delete logic
        $stmt = $pdo->prepare("DELETE FROM jadwal_pelajaran WHERE id = ?");
        $stmt->execute([$_POST['id']]);
    }
    header("Location: manage_jadwal_pelajaran.php");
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
    <title>Kelola Jadwal Pelajaran</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Kelola Jadwal Pelajaran</h1>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="actions/logout_action.php">Logout</a>
        </nav>
    </header>

    <main>
        <h2>Tambah Jadwal Baru</h2>
        <form method="POST">
            <input type="text" name="hari" placeholder="Hari" required>
            <input type="time" name="jam_mulai" required>
            <input type="time" name="jam_selesai" required>
            <input type="text" name="mata_pelajaran" placeholder="Mata Pelajaran" required>
            <input type="text" name="guru_pengajar" placeholder="Guru" required>
            <button type="submit" name="add">Tambah</button>
        </form>

        <h2>Daftar Jadwal</h2>
        <table>
            <!-- Table headers -->
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <!-- Table body -->
            <tbody>
                <?php foreach ($jadwal as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['hari']); ?></td>
                        <td><?php echo htmlspecialchars($item['jam_mulai']) . ' - ' . htmlspecialchars($item['jam_selesai']); ?></td>
                        <td><?php echo htmlspecialchars($item['mata_pelajaran']); ?></td>
                        <td><?php echo htmlspecialchars($item['guru_pengajar']); ?></td>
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
