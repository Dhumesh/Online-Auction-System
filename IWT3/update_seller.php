<?php
include 'database.php';

$item_id = $_GET['item_id'];

// Fetch the current item details using item_id
$sql = "SELECT * FROM items WHERE item_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $item_id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    
    // Handle image update
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $image = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Update the item including the new image
            $sql = "UPDATE items SET name=?, description=?, category=?, image=?, price=? WHERE item_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssdi", $name, $description, $category, $image, $price, $item_id);
        } else {
            echo "Error uploading the image.";
        }
    } else {
        // Update the item without changing the image
        $sql = "UPDATE items SET name=?, description=?, category=?, price=? WHERE item_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssdi", $name, $description, $category, $price, $item_id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Item updated successfully!'); window.location.href='index_seller.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/update_seller.css">
    <title>Update Item</title>
</head>
<body>
    <!-- Header -->
    <header class="header-container">
        <div class="header-logo">
            <img class="header-logo-img" src="Img/LOGOIMAGE.jpg" alt="Auction Hammer Logo">
        </div>

        <div class="header-title">
            <h1 class="header-main-title">QUICKBID <span class="header-sub-title"> Online Auction System</span></h1>
        </div>

        <div class="header-btn-container">
            <button class="header-log-sign"><a class="header-btn-link" href="homepage.php">LOG OUT</a></button>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="nav-container">
        <ul class="nav-list">
            <li><a href="log_homepage.php">Home</a></li>
            <li><a href="log_property.php">Auctions</a></li>
            <li><a href="create_seller.php">Add Auction</a></li>
            <li><a href="index_seller.php">Seller Dashboard</a></li>
            <li><a href="aboutus.php">About Us</a></li>
            <li><a href="user_profile.php">User Profile</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <h1>Update Auction Item</h1>
        <form method="POST" enctype="multipart/form-data">
            <label for="name">Item Name:</label>
            <input type="text" name="name" value="<?php echo $item['name']; ?>" required class="input-field"><br>

            <label for="description">Description:</label>
            <textarea name="description" required class="textarea-field"><?php echo $item['description']; ?></textarea><br>

            <label for="category">Category:</label>
            <select name="category" required class="select-field">
                <option value="jewellery" <?php if ($item['category'] == 'jewellery') echo 'selected'; ?>>Jewellery</option>
                <option value="vehicle" <?php if ($item['category'] == 'vehicle') echo 'selected'; ?>>Vehicle</option>
                <option value="property" <?php if ($item['category'] == 'property') echo 'selected'; ?>>Property</option>
            </select><br>

            <label for="price">Price:</label>
            <input type="number" name="price" step="0.01" value="<?php echo $item['price']; ?>" required class="input-field"><br>

            <label for="image">Image:</label>
            <input type="file" name="image" class="file-input"><br>
            <small>Current Image: <?php echo $item['image']; ?></small><br>

            <input type="submit" value="Update" class="submit-btn">
        </form>
    </div>

    <!-- Footer -->
    <footer class="footer-container">
        <div class="footer-social-icons">
            <img src="img/facebook-circle-logo-24.png" alt="Facebook">
            <img src="img/instagram-alt-logo-24.png" alt="Instagram">
            <img src="img/gmail-logo-24.png" alt="Gmail">
        </div>

        <div class="footer-subscribe">
            <input class="footer-textbox" type="text" placeholder="Enter your email">
            <button class="footer-subscribe-btn">Subscribe</button>
        </div>

        <hr class="footer-separator">

        <div class="footer-bottom">
            <p class="footer-copy">&copy; 2024 Website All Rights Reserved</p>
            <div class="footer-links">
                <a href="#">Terms & Conditions</a>
                <a href="#">Privacy Policy</a>
            </div>
        </div>
    </footer>
</body>
</html>
