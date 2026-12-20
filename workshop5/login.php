<?php
require 'session_config.php';
require 'connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — EduHub</title>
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
        <h2>Login</h2>
        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username">
            <input type="password" name="password" placeholder="Password">
            <button type="submit">Login</button>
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