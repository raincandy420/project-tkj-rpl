<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header("Location: login.php");
    exit();
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file_tugas'])) {
    $tugas_id = $_POST['tugas_id'];
    $siswa_id = $_SESSION['user_id'];
    
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["file_tugas"]["name"]);
    
    if (move_uploaded_file($_FILES["file_tugas"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO pengumpulan_tugas (tugas_id, siswa_id, file_path) VALUES (?, ?, ?)");
        $stmt->execute([$tugas_id, $siswa_id, $target_file]);
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
    header("Location: pengumpulan_tugas.php");
    exit();
}

// Get all assignments
$stmt = $pdo->query("SELECT id, judul FROM tugas ORDER BY tanggal_deadline ASC");
$tugas_options = $stmt->fetchAll();

// Get submitted assignments for the current student
$stmt = $pdo->prepare("SELECT pt.file_path, pt.tanggal_dikumpulkan, t.judul FROM pengumpulan_tugas pt JOIN tugas t ON pt.tugas_id = t.id WHERE pt.siswa_id = ? ORDER BY pt.tanggal_dikumpulkan DESC");
$stmt->execute([$_SESSION['user_id']]);
$submissions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumpulan Tugas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Pengumpulan Tugas</h1>
        <nav>
            <a href="student_dashboard.php">Dashboard</a>
            <a href="actions/logout_action.php">Logout</a>
        </nav>
    </header>

    <main>
        <h2>Upload Tugas Baru</h2>
        <form method="POST" enctype="multipart/form-data">
            <select name="tugas_id" required>
                <option value="">Pilih Tugas</option>
                <?php foreach ($tugas_options as $tugas): ?>
                    <option value="<?php echo $tugas['id']; ?>"><?php echo htmlspecialchars($tugas['judul']); ?></option>
                <?php endforeach; ?>
            </select>
            <input type="file" name="file_tugas" required>
            <button type="submit">Upload</button>
        </form>

        <h2>Tugas yang Sudah Dikumpulkan</h2>
        <table>
            <thead>
                <tr>
                    <th>Judul Tugas</th>
                    <th>File</th>
                    <th>Tanggal Kumpul</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($submissions as $submission): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($submission['judul']); ?></td>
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
