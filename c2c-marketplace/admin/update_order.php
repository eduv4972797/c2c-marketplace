<?php

include('../includes/db.php');

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM orders
     WHERE order_id='$id'"
);

$order = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $status = $_POST['order_status'];

    mysqli_query(
        $conn,
        "UPDATE orders
         SET order_status='$status'
         WHERE order_id='$id'"
    );

    header("Location: orders.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Order</title>
</head>

<body>

<h1>Update Order Status</h1>

<form method="POST">

<select name="order_status">

<option <?php if($order['order_status']=="Pending") echo "selected"; ?>>
Pending
</option>

<option <?php if($order['order_status']=="Processing") echo "selected"; ?>>
Processing
</option>

<option <?php if($order['order_status']=="Shipped") echo "selected"; ?>>
Shipped
</option>

<option <?php if($order['order_status']=="Delivered") echo "selected"; ?>>
Delivered
</option>

<option <?php if($order['order_status']=="Cancelled") echo "selected"; ?>>
Cancelled
</option>

</select>

<br><br>

<button type="submit" name="update">
Update Status
</button>

</form>

</body>
</html>