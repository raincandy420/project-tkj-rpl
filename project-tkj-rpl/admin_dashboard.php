<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Dashboard Guru</h1>
        <nav>
            <a href="manage_jadwal_pelajaran.php">Kelola Jadwal Pelajaran</a>
            <a href="manage_jadwal_piket.php">Kelola Jadwal Piket</a>
            <a href="manage_struktur_kelas.php">Kelola Struktur Kelas</a>
            <a href="manage_tugas.php">Kelola Tugas</a>
            <a href="view_pengumpulan_tugas.php">Lihat Pengumpulan Tugas</a>
            <a href="chat.php">Chat</a>
            <a href="actions/logout_action.php">Logout</a>
        </nav>
    </header>

    <main>
        <h2>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>Ini adalah halaman dashboard Anda.</p>
    </main>

    <footer>
        <p>&copy; 2025 Digital Classroom. All rights reserved.</p>
    </footer>
</body>
</html>
