<?php 
require 'db/connection.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$umur = $_POST['umur'];
$alamat = $_POST['alamat'];

$query = "UPDATE students SET name='$nama', email =  '$email', age = '$umur', address='$alamat' WHERE id=$id";
mysqli_query($conn, $query);

if (mysqli_query($conn, $query)) {
    header("location: index.php");
} else {
    echo "Gagal mengupdate: " . mysqli_error($conn);
}

header("location: index.php");
?>