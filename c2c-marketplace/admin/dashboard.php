<?php
include('../includes/db.php');

$userCount = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM users")
);

$productCount = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM products")
);

$orderCount = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM orders")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:0;
            padding:20px;
        }

        h1{
            text-align:center;
        }

        .dashboard{
            display:flex;
            justify-content:center;
            gap:20px;
            margin-top:30px;
            flex-wrap:wrap;
        }

        .card{
            width:250px;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            text-align:center;
        }

        .card h2{
            margin-bottom:10px;
        }

        .count{
            font-size:30px;
            font-weight:bold;
            color:#007bff;
        }

        nav{
            text-align:center;
            margin-bottom:20px;
        }

        nav a{
            text-decoration:none;
            margin:0 10px;
            padding:10px 15px;
            background:#007bff;
            color:white;
            border-radius:5px;
        }

        nav a:hover{
            background:#0056b3;
        }
    </style>
</head>

<body>

<h1>Admin Dashboard</h1>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="users.php">Users</a>
    <a href="products.php">Products</a>
    <a href="orders.php">Orders</a>
</nav>

<div class="dashboard">

    <div class="card">
        <h2>Total Users</h2>
        <div class="count"><?php echo $userCount; ?></div>
    </div>

    <div class="card">
        <h2>Total Products</h2>
        <div class="count"><?php echo $productCount; ?></div>
    </div>

    <div class="card">
        <h2>Total Orders</h2>
        <div class="count"><?php echo $orderCount; ?></div>
    </div>

</div>

</body>
</html>