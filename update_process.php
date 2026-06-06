<?php
include "connect.php";

$id = $_POST['id'];
$pname = $_POST['pname'];
$quantity = $_POST['quantity'];

mysqli_query($conn,"UPDATE products SET pname='$pname', quantity='$quantity' WHERE id=$id");

echo "Updated <br><a href='view_products.php'>Back</a>";
?>