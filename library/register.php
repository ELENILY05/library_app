<?php
require 'db.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role_id = (int)$_POST['role_id'];
    $reg_code = trim($_POST['reg_code']);

    // 1. Server-side validation
    if (strlen($username) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Παρακαλώ συμπληρώστε σωστά όλα τα πεδία (κωδικός τουλάχιστον 6 χαρακτήρες).";
    } elseif ($role_id === 1 && $reg_code !== 'MEMB2026') {
        $error = "Λάθος ειδικός κωδικός εγγραφής για Μέλος!";
    } elseif ($role_id === 2 && $reg_code !== 'LIBR2026') {
        $error = "Λάθος ειδικός κωδικός εγγραφής για Βιβλιοθηκονόμο!";
    } elseif ($role_id !== 1 && $role_id !== 2) {
        $error = "Μη έγκυρος ρόλος.";
    } else {
        // 2. Έλεγχος αν υπάρχει ήδη το email ή το username
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Το username ή το email χρησιμοποιείται ήδη.";
        } else {
            // 3. Αποθήκευση με password_hash
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)");
            $insert->execute([$username, $email, $hashed_password, $role_id]);
            $success = "Η εγγραφή ολοκληρώθηκε! Μπορείτε τώρα να <a href='login.php'>συνδεθείτε</a>.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή Χρήστη</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h2>Δημοτική Βιβλιοθήκη</h2>
    <div>
        <a href="index.php">Αρχική</a>
        <a href="login.php">Σύνδεση</a>
    </div>
</nav>

<div class="container" style="max-width: 500px;">
    <h2>Εγγραφή Νέου Χρήστη</h2><br>

    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
    <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>

    <form method="POST" action="register.php" onsubmit="return validateRegisterForm()">
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" id="username" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="form-group">
            <label>Ρόλος:</label>
            <select name="role_id" id="role_id">
                <option value="1">Μέλος</option>
                <option value="2">Βιβλιοθηκονόμος</option>
            </select>
        </div>
        <div class="form-group">
            <label>Ειδικός Κωδικός Εγγραφής:</label>
            <input type="text" name="reg_code" id="reg_code" required>
        </div>
        <button type="submit">Εγγραφή</button>
    </form>
</div>

<script src="js/validation.js"></script>
</body>
</html>