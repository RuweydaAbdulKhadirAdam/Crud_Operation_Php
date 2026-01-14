<?php
include 'db.php';
$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM Users WHERE id=$id")
);

if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    mysqli_query($conn,
        "UPDATE Users SET name='$name', email='$email' WHERE id=$id"
    );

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
    <h2>Edit Student</h2>
    <form method="POST">
        <input type="text" name="name" value="<?php echo $data['name']; ?>">
        <input type="email" name="email" value="<?php echo $data['email']; ?>">
        <button name="update">Update</button>
    </form>
</div>
</body>
</html>
