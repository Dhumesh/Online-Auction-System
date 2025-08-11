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

// Check if ID is passed in URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch feedback details by ID
    $sql = "SELECT * FROM feedback WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Fetch data
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $email = $row['email'];
        $phone = $row['phone'];
        $company = $row['company'];
        $message = $row['message'];
    } else {
        echo "No record found.";
        exit;
    }
} else {
    echo "Invalid request.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Feedback</title>
    <link rel="stylesheet" href="styles/edit_feedback-style.css">

</head>
<body>
    <h1>Edit Feedback</h1>
    <form action="update_feedback.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?php echo $name; ?>" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo $email; ?>" required><br><br>

        <label for="phone">Phone:</label>
        <input type="text" name="phone" value="<?php echo $phone; ?>" required><br><br>

        <label for="company">Company:</label>
        <input type="text" name="company" value="<?php echo $company; ?>"><br><br>

        <label for="message">Message:</label>
        <textarea name="message" rows="4" required><?php echo $message; ?></textarea><br><br>

        <button type="submit">Update Feedback</button>
    </form>
</body>
</html>

<?php
$conn->close();
?>
