<?php
session_start();

// Αν δεν υπάρχει ενεργό session -> ανακατεύθυνση στη σύνδεση
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$role_name = ($_SESSION['role_id'] == 1) ? 'Μέλος' : 'Βιβλιοθηκονόμος';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h2>Dashboard Βιβλιοθήκης</h2>
    <div>
        <a href="index.php">Δημόσια Σελίδα</a>
        <a href="logout.php">Αποσύνδεση</a>
    </div>
</nav>

<div class="container">
    <h1>Καλώς ήρθες, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    <p>Ρόλος: <strong><?= $role_name ?></strong></p>

    <h3 style="margin-top: 20px;">Μενού Επιλογών:</h3>

    <?php if ($_SESSION['role_id'] == 1): ?>
        <!-- Μενού Μέλους -->
        <ul class="menu-list">
            <li><a href="member_page.php?action=catalog">Κατάλογος Βιβλίων</a></li>
            <li><a href="member_page.php?action=reservations">Οι Κρατήσεις μου</a></li>
            <li><a href="member_page.php?action=loans">Οι Δανεισμοί μου</a></li>
        </ul>
    <?php elseif ($_SESSION['role_id'] == 2): ?>
        <!-- Μενού Βιβλιοθηκονόμου -->
        <ul class="menu-list">
            <li><a href="librarian_page.php?action=manage_books">Διαχείριση Βιβλίων</a></li>
            <li><a href="librarian_page.php?action=manage_reservations">Διαχείριση Κρατήσεων</a></li>
            <li><a href="librarian_page.php?action=manage_loans">Διαχείριση Δανεισμών</a></li>
        </ul>
    <?php endif; ?>
</div>

</body>
</html>