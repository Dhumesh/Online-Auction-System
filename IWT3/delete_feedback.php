<?php
// Database connection details
$servername = "localhost";   // Usually 'localhost' for local development
$username = "root";          // Default username for XAMPP
$password = "";              // Default password for XAMPP is usually empty
$dbname = "quickbid";   // Replace with your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the ID is passed in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare the DELETE query
    $sql = "DELETE FROM feedback WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to the feedback list page after successful deletion
        header("Location: admin_manage_feedback.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "No ID specified for deletion.";
}

$conn->close();
?>
