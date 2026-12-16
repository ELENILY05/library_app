<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Έλεγχος αν ο χρήστης είναι Βιβλιοθηκονόμος (role_id == 2)
if ($_SESSION['role_id'] != 2) {
    http_response_code(403);
    die("<h1>Forbidden Action</h1><p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p><a href='dashboard.php'>Επιστροφή</a>");
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Σελίδα Βιβλιοθηκονόμου</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Λειτουργία Βιβλιοθηκονόμου (Υπό κατασκευή - Μέρος 2)</h2>
    <p>Επιλεγμένη ενέργεια: <strong><?= htmlspecialchars($_GET['action'] ?? '') ?></strong></p>
    <br>
    <a href="dashboard.php">Επιστροφή στο Dashboard</a>
</div>
</body>
</html>