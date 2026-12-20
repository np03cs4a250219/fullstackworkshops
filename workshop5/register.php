<?php
require 'session_config.php';
require 'connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — EduHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>EduHub Learning Platform</h1>
        <nav aria-label="Main Navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Register</h2>
        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username">
            <input type="password" name="password" placeholder="Password">
            <button type="submit">Register</button>
        </form>
    </main>

    <footer id="footer">
        <div class="footer-grid">
            <div>
                <h3>EduHub Learning Platform</h3>
                <p>Providing open academic resources, tutorials, and multimedia learning tools for students.</p>
            </div>
            <div>
                <h3>Contact Information</h3>
                <p>Email: <a href="mailto:support@eduhub.edu">support@eduhub.edu</a></p>
                <p>&copy; 2026 EduHub. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>