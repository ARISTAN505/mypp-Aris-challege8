<?php 
require 'db/connection.php';

$id = $_GET['id'];

$query = "DELETE FROM students WHERE id=$id";
mysqli_query($conn, $query);

header("location: index.php");
?>