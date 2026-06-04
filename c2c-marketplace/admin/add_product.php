<?php

include('../includes/db.php');

if(isset($_POST['submit'])){

    $user_id = $_POST['user_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image = $_POST['image'];
    $category = $_POST['category'];

    mysqli_query($conn,"
        INSERT INTO products
        (user_id,product_name,price,description,image,category)

        VALUES

        ('$user_id',
         '$product_name',
         '$price',
         '$description',
         '$image',
         '$category')
    ");

    header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
</head>

<body>

<h1>Add Product</h1>

<form method="POST">

User ID<br>
<input type="number" name="user_id" required>
<br><br>

Product Name<br>
<input type="text" name="product_name" required>
<br><br>

Price<br>
<input type="number" step="0.01" name="price" required>
<br><br>

Description<br>
<textarea name="description"></textarea>
<br><br>

Image Filename<br>
<input type="text" name="image">
<br><br>

Category<br>
<input type="text" name="category">
<br><br>

<button type="submit" name="submit">
Add Product
</button>

</form>

</body>
</html>