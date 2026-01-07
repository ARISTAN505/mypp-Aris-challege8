<?php
require 'db/connection.php';

// Cegah akses langsung tanpa submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $umur   = $_POST['umur'];
    $alamat = $_POST['alamat'];

    // Prepared Statement (AMAN dari SQL Injection)
    $stmt = $conn->prepare(
        "INSERT INTO students (name, email, age, address) VALUES (?, ?, ?, ?)"
    );

    if ($stmt === false) {
        die("Prepare gagal: " . $conn->error);
    }

    $stmt->bind_param("ssis", $nama, $email, $umur, $alamat);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal menyimpan data: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Akses tidak diizinkan";
}

$conn->close();
?>
