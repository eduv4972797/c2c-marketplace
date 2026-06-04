<?php

include('../includes/db.php');

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM products WHERE product_id='$id'"
);

$product = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category = $_POST['category'];

    mysqli_query($conn,"
        UPDATE products
        SET
        product_name='$product_name',
        price='$price',
        description='$description',
        category='$category'
        WHERE product_id='$id'
    ");

    header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
</head>

<body>

<h1>Edit Product</h1>

<form method="POST">

Product Name<br>
<input type="text"
name="product_name"
value="<?php echo $product['product_name']; ?>">
<br><br>

Price<br>
<input type="number"
step="0.01"
name="price"
value="<?php echo $product['price']; ?>">
<br><br>

Description<br>
<textarea name="description"><?php echo $product['description']; ?></textarea>
<br><br>

Category<br>
<input type="text"
name="category"
value="<?php echo $product['category']; ?>">
<br><br>

<button type="submit" name="update">
Update Product
</button>

</form>

</body>
</html>