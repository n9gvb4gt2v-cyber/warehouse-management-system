<?php
include "connect.php";

$pname = $_POST['pname'];
$category = $_POST['category'];
$quantity = $_POST['quantity'];
$price = $_POST['price'];

$sql = "INSERT INTO products (pname, category, quantity, price)
VALUES ('$pname','$category','$quantity','$price')";

mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Success</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Product Added Successfully</h2>

<a href="index.html"> Go Home</a>
<a href="view_products.php"> View Products</a>

</body>
</html>