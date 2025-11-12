<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Digital Classroom</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Login</h1>
    </header>

    <main>
        <form action="actions/login_action.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>
        <?php
        if (isset($_GET['status']) && $_GET['status'] == 'registered') {
            echo "<p>Registrasi berhasil! Silakan login.</p>";
        }
        ?>
    </main>

    <footer>
        <p>&copy; 2025 Digital Classroom. All rights reserved.</p>
    </footer>
</body>
</html>
