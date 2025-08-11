<?php
include 'database.php';

// Get the item_id from the query parameter
$item_id = $_GET['item_id']; // Change 'id' to 'item_id'

// Update the SQL query to use item_id
$sql = "DELETE FROM items WHERE item_id=$item_id";

if ($conn->query($sql) === TRUE) {
    echo "Item deleted successfully";
    header("Location: index_seller.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>
