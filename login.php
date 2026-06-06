<?php
include "connect.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login Result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php
if(mysqli_num_rows($result)>0){
    echo "<h2>✅ Login Successful</h2>";
    echo "<a href='index.html'>🏠 Go Home</a>";
} else {
    echo "<h2>❌ Invalid Login</h2>";
    echo "<a href='login.html'>Try Again</a>";
}
?>

</body>
</html>