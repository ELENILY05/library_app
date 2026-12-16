<?php
session_start();
require 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
        $error = "Παρακαλώ εισάγετε έγκυρα στοιχεία.";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password, role_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = $user['role_id'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Λάθος email ή κωδικός πρόσβασης.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύνδεση</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h2>Δημοτική Βιβλιοθήκη</h2>
    <div>
        <a href="index.php">Αρχική</a>
        <a href="register.php">Εγγραφή</a>
    </div>
</nav>

<div class="container" style="max-width: 500px;">
    <h2>Σύνδεση Χρήστη</h2><br>

    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>

    <form method="POST" action="login.php" onsubmit="return validateLoginForm()">
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit">Σύνδεση</button>
    </form>
</div>

<script src="js/validation.js"></script>
</body>
</html>