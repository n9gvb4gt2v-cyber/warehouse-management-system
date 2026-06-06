<?php
include "connect.php";

$id = $_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Product</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update Product</h2>

<form action="update_process.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input type="text" name="pname" value="<?php echo $row['pname']; ?>" placeholder="Product Name">
<input type="text" name="quantity" value="<?php echo $row['quantity']; ?>" placeholder="Quantity">

<input type="submit" value="Update Product">

</form>

<a href="view_products.php">⬅ Back</a>

</body>
</html>