<?php
include "connect.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM products WHERE id=$id");

echo "Deleted <br><a href='view_products.php'>Back</a>";
?>