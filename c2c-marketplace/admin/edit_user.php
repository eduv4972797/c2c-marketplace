<?php

include('../includes/db.php');

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE user_id='$id'"
);

$user = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    mysqli_query($conn,"
        UPDATE users
        SET
        name='$name',
        email='$email',
        role='$role',
        status='$status'
        WHERE user_id='$id'
    ");

    header("Location: users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>

<body>

<h1>Edit User</h1>

<form method="POST">

    Name:<br>
    <input type="text"
           name="name"
           value="<?php echo $user['name']; ?>">
    <br><br>

    Email:<br>
    <input type="email"
           name="email"
           value="<?php echo $user['email']; ?>">
    <br><br>

    Role:<br>
    <select name="role">
        <option <?php if($user['role']=="Admin") echo "selected"; ?>>
            Admin
        </option>

        <option <?php if($user['role']=="Seller") echo "selected"; ?>>
            Seller
        </option>

        <option <?php if($user['role']=="Customer") echo "selected"; ?>>
            Customer
        </option>
    </select>

    <br><br>

    Status:<br>
    <select name="status">
        <option <?php if($user['status']=="Active") echo "selected"; ?>>
            Active
        </option>

        <option <?php if($user['status']=="Inactive") echo "selected"; ?>>
            Inactive
        </option>
    </select>

    <br><br>

    <button type="submit" name="update">
        Update User
    </button>

</form>

</body>
</html>