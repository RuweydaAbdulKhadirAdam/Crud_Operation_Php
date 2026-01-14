<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/$image");

    $sql = "INSERT INTO Users (name,email,image)
            VALUES ('$name','$email','$image')";
    mysqli_query($conn, $sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card">
    <h2>Add User</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="file" name="image" required>
        <button name="submit">Save</button>
    </form>
</div>
</body>
</html>
