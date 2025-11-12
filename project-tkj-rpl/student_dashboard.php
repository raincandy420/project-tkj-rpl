<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Dashboard Siswa</h1>
        <nav>
            <a href="jadwal_pelajaran.php">Jadwal Pelajaran</a>
            <a href="jadwal_piket.php">Jadwal Piket</a>
            <a href="struktur_kelas.php">Struktur Kelas</a>
            <a href="tugas.php">Tugas</a>
            <a href="pengumpulan_tugas.php">Pengumpulan Tugas</a>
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
