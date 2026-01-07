<?php
require 'db/connection.php';

$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['name'] . " - " . $row['email'];

    echo ' <a href="edit.php?id='. $row['id'].'">EDIT</a>';
    echo ' | ';
    echo ' <a href="delete.php?id='. $row['id'].'" onclick="return confirm(\'Yakin mau dihapus🤔\')">HAPUS</a> <br>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar API PHP</title>
</head>
<body>
    <h1>Message Form</h1>
    <form action="create.php" method="POST">
        <label>Nama :</label>
        <input type="text" name="nama"> <br>

        <label>Email :</label>
        <input type="email" name="email"> <br>

        <label>Umur :</label>
        <input type="number" name="umur"> <br>

        <label>Alamat :</label>
        <textarea name="alamat"></textarea> <br>

        <button type="submit">simpan</button>
    </form>
</body>
</html>