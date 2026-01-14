<?php
include 'db.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM Users WHERE id=$id");
header("Location: index.php");
?>
