<?php

include('../includes/db.php');

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    mysqli_query($conn,"
        INSERT INTO users
        (name,email,password,role,status)
        VALUES
        ('$name','$email','$password','$role','$status')
    ");

    header("Location: users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
</head>

<body>

<h1>Add User</h1>

<form method="POST">

    <input type="text" name="name" placeholder="Name" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="text" name="password" placeholder="Password" required>
    <br><br>

    <select name="role">
        <option>Admin</option>
        <option>Seller</option>
        <option>Customer</option>
    </select>

    <br><br>

    <select name="status">
        <option>Active</option>
        <option>Inactive</option>
    </select>

    <br><br>

    <button type="submit" name="submit">
        Add User
    </button>

</form>

</body>
</html>