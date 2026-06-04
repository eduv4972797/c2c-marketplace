<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Welcome <?php echo $_SESSION['name']; ?></h1>

<h2>Available Products</h2>

<?php

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result))
{
?>

<div class="product-card">

    <img src="images/<?php echo $row['image']; ?>" width="200">

    <h3><?php echo $row['product_name']; ?></h3>

    <p>
        Price: R<?php echo $row['price']; ?>
    </p>

    <p>
        <?php echo $row['description']; ?>
    </p>

</div>

<?php
}
?>

<p>
    <a href="logout.php">Logout</a>
</p>

</body>
</html>