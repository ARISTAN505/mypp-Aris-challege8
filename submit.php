<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['nama']));
    $message = htmlspecialchars(trim($_POST['pesan']));

    echo "<h2>Terima Kasih $name 🥰</h2>";
    echo "<p>Pesan Kamu: $message</p>";
} else {
    echo "Metode Request Tidak Valid";
}
?>