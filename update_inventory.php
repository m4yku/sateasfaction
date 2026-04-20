<?php
require 'database.php';

if (isset($_POST['update_inventory'])) {
    $pearl_stock = $_POST['pearl_stock'];
    $cup_stock = $_POST['cup_stock'];
    $tea_powder_stock = $_POST['tea_powder_stock'];

    // Assuming your inventory table has an ID column for identification
    $rows = mysqli_query($conn, "SELECT * FROM inventory");
    $i = 0;

    foreach ($rows as $row) {
        $id = $row['Stocks_ID'];

        // Update each row with the new stock levels
        mysqli_query($conn, "UPDATE inventory SET Pearl = {$pearl_stock[$i]}, Cup = {$cup_stock[$i]}, `Tea/Powder` = {$tea_powder_stock[$i]}");

        $i++;
    }

    // Redirect or display a success message
    header("Location: adinventory.php");
    exit();
}
?>
