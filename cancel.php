<?php
include 'database.php';

$id = $_GET['id'];

// Function to move a cart to the cancelled carts table
function cancelCart($id) {
    global $conn;

    // Get cart details from active_carts
    $sqlSelect = "SELECT * FROM carts WHERE CartID = $id";
    $result = $conn->query($sqlSelect);

    if ($result->num_rows > 0) {
        // Cart found, move to cancelled_carts
        $cartData = $result->fetch_assoc();

        $sqlInsert = "INSERT INTO cancelcart (CartID, UserID, Flavor, Quantity, CartStatus, Price) VALUES (
            {$cartData['CartID']},
            {$cartData['UserID']},
            '{$cartData['Flavor']}',
            {$cartData['Quantity']},
            'C',  -- assuming 'cancelled' is the new status
            {$cartData['Price']}
        )";

        if ($conn->query($sqlInsert) === TRUE) {
            // Deactivate the cart in active_carts
            $sqlDelete = "DELETE FROM carts WHERE CartID = $id";
            if ($conn->query($sqlDelete) === TRUE) {
                echo header("Location: cart.php");
            } else {
                echo "Error deleting cart from active_carts: " . $conn->error;
            }
        } else {
            echo "Error inserting cart into cancelled_carts: " . $conn->error;
        }
    } else {
        echo "Cart not found in active_carts.";
    }
}

// Example usage
$cartIdToCancel = $id;  // Replace with the actual cartid
cancelCart($cartIdToCancel);

// Close the database connection
$conn->close();

?>
