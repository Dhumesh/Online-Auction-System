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

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $company = $_POST['company'];
    $message = $_POST['message'];

    // Update feedback entry
    $sql = "UPDATE feedback SET name='$name', email='$email', phone='$phone', company='$company', message='$message' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
        // Redirect to the feedback list page or show a success message
        header("Location: admin_manage_feedback.php");
        exit(); // Make sure the script ends after the header redirection
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Feedback</title>
    <link rel="stylesheet" href="styles/edit_feedback-style.css">
</head>
<body>
    <div class="message success">
        Feedback updated successfully. <a href="admin_manage_feedback.php">Go back to the feedback list</a>.
    </div>
</body>
</html>
