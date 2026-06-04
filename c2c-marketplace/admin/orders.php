<?php
include('../includes/db.php');

$result = mysqli_query($conn,"SELECT * FROM orders");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
</head>

<body>

<h1>Manage Orders</h1>

<table border="1" cellpadding="10">

<tr>
    <th>Order ID</th>
    <th>User ID</th>
    <th>Product ID</th>
    <th>Quantity</th>
    <th>Total Price</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['order_id']; ?></td>
<td><?php echo $row['user_id']; ?></td>
<td><?php echo $row['product_id']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td>R<?php echo $row['total_price']; ?></td>
<td><?php echo $row['order_status']; ?></td>

<td>
    <a href="update_order.php?id=<?php echo $row['order_id']; ?>">
        Update Status
    </a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>