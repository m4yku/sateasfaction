<?php
include 'database.php';
session_start();

$id = $_GET['id'];

// Function to move a cart to the cancelled carts table
function checkout($id) {
    global $conn;

    // Get cart details from active_carts
    $sqlSelect = "SELECT * FROM carts INNER JOIN users ON carts.UserID = users.UserID WHERE carts.CartID = $id";
    $result = $conn->query($sqlSelect);

    if ($result->num_rows > 0) {
        // Cart found, move to cancelled_carts
        $cartData = $result->fetch_assoc();

        $sqlInsert = "INSERT INTO ordertransaction (UserID, CartID, TransactionDate, Quantity, TotalPrice, Status, PaymentMethod) VALUES (
            {$cartData['UserID']},
            {$cartData['CartID']},
            NOW(),
            {$cartData['Quantity']},
            {$cartData['Price']},
            'P',  -- assuming 'Confirmed' is the new status
            'COD'
        )";

        if ($conn->query($sqlInsert) === TRUE) {
            // Deactivate the cart in active_carts
            $sqlDelete = "DELETE FROM carts WHERE CartID = $id";
            if ($conn->query($sqlDelete) === TRUE) {
                header("Location: cart.php");
                exit(); // Ensure no further code execution after the redirect
            } else {
                echo "Error checking out: " . $conn->error;
            }
        } else {
            echo "Error inserting into ordertransaction: " . $conn->error;
        }
    } else {
        echo "Cart not found";
    }
}

// Example usage
$cartIdTocheckout = $id;  // Replace with the actual cartid
checkout($cartIdTocheckout);

// Close the database connection
$conn->close();
?>