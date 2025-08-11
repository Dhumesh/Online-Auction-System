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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Entries</title>
    <link rel="stylesheet" href="styles\admin_manage_feedback-style.css">
</head>
<body>

<div class="container">
    <h1>Feedback Entries</h1>

    <?php
    // Fetch feedback entries
    $sql = "SELECT * FROM feedback";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Company</th><th>Message</th><th>Actions</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr><td>" . $row["id"]. "</td><td>" . $row["name"]. "</td><td>" . $row["email"]. "</td><td>" . $row["phone"]. "</td><td>" . $row["company"]. "</td><td>" . $row["message"]. "</td>";
            echo "<td><a href='edit_feedback.php?id=" . $row['id'] . "'>Edit</a> | <a href='delete_feedback.php?id=" . $row['id'] . "'>Delete</a></td></tr>";
        }
        echo "</table>";
    } else {
        echo "No feedback found.";
    }

    $conn->close();
    ?>
</div>

</body>
</html>
