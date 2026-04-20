<?php 
$hostName = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "sateasfaction";
$conn = mysqli_connect($hostName, $dbUser, $dbPassword, $dbName);
if (!$conn) {
    die("Something went wrong;");
}

session_start();

$uid = $_SESSION["uid"];
$flavor =$_POST['flavor'];
$price =$_POST['price'];
$stat = 'A';
$quantity = 1;

$sql = "INSERT INTO carts (UserID, Flavor, Quantity, CartStatus, Price) VALUES ('$uid', '$flavor','$quantity', '$stat' , '$price')";
if ($conn->query($sql) === TRUE) {
    header('Location: cart.php');
}
else {
echo "Error: " . $sql . "<br>" . $conn->error;
}

exit();
?>