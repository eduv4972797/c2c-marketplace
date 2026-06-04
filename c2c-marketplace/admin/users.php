<?php
include('../includes/db.php');

$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
</head>

<body>

<h1>Manage Users</h1>

<a href="add_user.php">Add User</a>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['user_id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['role']; ?></td>
    <td><?php echo $row['status']; ?></td>

    <td>
        <a href="edit_user.php?id=<?php echo $row['user_id']; ?>">
            Edit
        </a>

        <a href="delete_user.php?id=<?php echo $row['user_id']; ?>">
            Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>