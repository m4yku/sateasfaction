<?php
// pqupdate.php

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['cart_id'], $_POST['quantity'])) {
        $cartId = $_POST['cart_id'];
        $newQuantity = $_POST['quantity'];

        // Validate and sanitize input values
        $cartId = filter_var($cartId, FILTER_SANITIZE_NUMBER_INT);
        $newQuantity = filter_var($newQuantity, FILTER_SANITIZE_NUMBER_INT);

        // Validate further if needed

        // Connect to the database (replace with your database credentials)
        include 'database.php';


        // Fetch the original quantity and price from the database
        $fetchDataSql = "SELECT Quantity, Price FROM carts WHERE CartID = '$cartId'";
        $result = mysqli_query($conn, $fetchDataSql);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $originalQuantity = $row['Quantity'];
            $originalPrice = $row['Price'];

            // Calculate the new price based on the updated quantity
            $newPrice = $originalPrice / $originalQuantity * $newQuantity;

            // Update the quantity and price in the database
            $updateSql = "UPDATE carts SET Quantity = '$newQuantity' WHERE CartID = '$cartId'";
            $updateResult = mysqli_query($conn, $updateSql);

            // Check if the update was successful
            if ($updateResult) {
                header('Location: cart.php');
            } else {
                echo "Error updating quantity and price: " . mysqli_error($conn);
            }
        } else {
            echo "Error fetching original quantity and price: " . mysqli_error($conn);
        }

        // Close the database connection
        mysqli_close($conn);
    }
}
?>
