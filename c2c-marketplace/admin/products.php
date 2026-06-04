<?php
include('../includes/db.php');

$result = mysqli_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
</head>

<body>

<h1>Manage Products</h1>

<a href="add_product.php">Add Product</a>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Product</th>
    <th>Price</th>
    <th>Category</th>
    <th>Image</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['product_id']; ?></td>
    <td><?php echo $row['product_name']; ?></td>
    <td>R<?php echo $row['price']; ?></td>
    <td><?php echo $row['category']; ?></td>

    <td>
        <img
        src="../images/<?php echo $row['image']; ?>"
        width="80">
    </td>

    <td>
        <a href="edit_product.php?id=<?php echo $row['product_id']; ?>">
            Edit
        </a>

        <a href="delete_product.php?id=<?php echo $row['product_id']; ?>">
            Delete
        </a>
    </td>

</tr>

<?php } ?>

</table>

</body>
</html>