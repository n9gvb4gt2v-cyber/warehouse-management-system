<?php
include "connect.php";

$search = "";
if(isset($_POST['search'])){
    $search = $_POST['search'];
}

$sql = "SELECT * FROM products WHERE pname LIKE '%$search%'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>📦 Warehouse Products</h1>

<!-- Search Bar -->
<form method="POST">
    <input type="text" name="search" placeholder="Search product...">
    <input type="submit" value="Search">
</form>

<!-- Table -->
<table>
    <tr>
        <th>Name</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Action</th>
    </tr>

<?php
while($row = mysqli_fetch_assoc($result)){

    // Low stock highlight
    $low = ($row['quantity'] < 5) ? "class='low'" : "";

    echo "<tr $low>";
    echo "<td>".$row['pname']."</td>";
    echo "<td>".$row['category']."</td>";
    echo "<td>".$row['quantity']."</td>";
    echo "<td>".$row['price']."</td>";

    echo "<td>
        <a style='background:red;' href='delete.php?id=".$row['id']."'>Delete</a>
        <a style='background:orange;' href='update.php?id=".$row['id']."'>Update</a>
    </td>";

    echo "</tr>";
}
?>

</table>

<!-- Back Button -->
<a href="index.html">⬅ Back to Home</a>

</body>
</html>