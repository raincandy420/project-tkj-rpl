<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
$current_user_role = $_SESSION['role'];

// Handle sending messages
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $penerima_id = $_POST['penerima_id'];
    $pesan = $_POST['pesan'];
    
    $stmt = $pdo->prepare("INSERT INTO pesan (pengirim_id, penerima_id, pesan) VALUES (?, ?, ?)");
    $stmt->execute([$current_user_id, $penerima_id, $pesan]);
    header("Location: chat.php?with=" . $penerima_id);
    exit();
}

// Get list of users to chat with
if ($current_user_role === 'guru') {
    $stmt = $pdo->query("SELECT id, nama_lengkap FROM users WHERE role = 'siswa'");
} else { // siswa
    $stmt = $pdo->query("SELECT id, nama_lengkap FROM users WHERE role = 'guru'");
}
$user_list = $stmt->fetchAll();

// Get chat history with a specific user
$chat_history = [];
$chat_with_user = null;
if (isset($_GET['with'])) {
    $with_id = $_GET['with'];
    $stmt = $pdo->prepare("SELECT nama_lengkap FROM users WHERE id = ?");
    $stmt->execute([$with_id]);
    $chat_with_user = $stmt->fetch();

    $stmt = $pdo->prepare("
        SELECT p.*, u.nama_lengkap as pengirim_nama 
        FROM pesan p 
        JOIN users u ON p.pengirim_id = u.id
        WHERE (p.pengirim_id = ? AND p.penerima_id = ?) OR (p.pengirim_id = ? AND p.penerima_id = ?)
        ORDER BY p.tanggal_kirim ASC
    ");
    $stmt->execute([$current_user_id, $with_id, $with_id, $current_user_id]);
    $chat_history = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Chat</h1>
        <nav>
            <a href="<?php echo $_SESSION['role'] === 'guru' ? 'admin_dashboard.php' : 'student_dashboard.php'; ?>">Dashboard</a>
            <a href="actions/logout_action.php">Logout</a>
        </nav>
    </header>

    <main>
        <div class="chat-container">
            <div class="user-list">
                <h3>Kontak</h3>
                <ul>
                    <?php foreach ($user_list as $user): ?>
                        <li><a href="chat.php?with=<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['nama_lengkap']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="chat-box">
                <?php if ($chat_with_user): ?>
                    <h3>Chat dengan <?php echo htmlspecialchars($chat_with_user['nama_lengkap']); ?></h3>
                    <div class="messages">
                        <?php foreach ($chat_history as $msg): ?>
                            <div class="message">
                                <strong><?php echo htmlspecialchars($msg['pengirim_nama']); ?>:</strong>
                                <p><?php echo nl2br(htmlspecialchars($msg['pesan'])); ?></p>
                                <span class="timestamp"><?php echo $msg['tanggal_kirim']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <form method="POST">
                        <input type="hidden" name="penerima_id" value="<?php echo $_GET['with']; ?>">
                        <textarea name="pesan" placeholder="Ketik pesan..." required></textarea>
                        <button type="submit" name="send_message">Kirim</button>
                    </form>
                <?php else: ?>
                    <p>Pilih kontak untuk memulai chat.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Kelas Digital TKJ & RPL. All rights reserved.</p>
    </footer>
</body>
</html>
