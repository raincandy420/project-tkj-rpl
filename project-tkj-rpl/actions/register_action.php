<?php
require_once '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Validasi input
    if (empty($nama_lengkap) || empty($username) || empty($password) || empty($role)) {
        die("Semua field harus diisi.");
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nama_lengkap, $username, $hashed_password, $role]);

        header("Location: ../login.php?status=registered");
        exit();
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) {
            die("Username sudah digunakan.");
        } else {
            die("Error: " . $e->getMessage());
        }
    }
}
?>
