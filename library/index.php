<?php session_start(); ?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>

<nav>
    <h2>Δημοτική Βιβλιοθήκη</h2>
    <div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Αποσύνδεση</a>
        <?php else: ?>
            <a href="login.php">Σύνδεση</a>
            <a href="register.php">Εγγραφή</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <h1>Καλώς ήρθατε στη Βιβλιοθήκη μας</h1>
    <div class="grid-2">
        <div>
            <p>Η βιβλιοθήκη μας διαθέτει πλούσια συλλογή βιβλίων, αναγνωστήριο και ψηφιακές υπηρεσίες κρατήσεων και δανεισμού για όλα τα εγγεγραμμένα μέλη της.</p>
            <br>
            <p><strong>Ωράριο Λειτουργίας:</strong><br>Δευτέρα - Παρασκευή: 08:00 - 20:00<br>Σάββατο: 09:00 - 14:00</p>
            <br>
            <p><strong>Διεύθυνση:</strong> Πλατεία Συντάγματος, Αθήνα</p>
        </div>
        <div>
            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=600" alt="Εικόνα Βιβλιοθήκης" class="library-img">
        </div>
    </div>

    <h2 style="margin-top: 30px;">Πού θα μας βρείτε</h2>
    <div id="map"></div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Συντεταγμένες (π.χ. Κέντρο Αθήνας)
    const lat = 37.9755;
    const lng = 23.7348;

    const map = L.map('map').setView([lat, lng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
        .bindPopup('<b>Δημοτική Βιβλιοθήκη</b><br>Είμαστε εδώ!')
        .openPopup();
</script>

</body>
</html>