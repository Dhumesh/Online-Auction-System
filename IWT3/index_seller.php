<?php
include 'database.php';

// Get category from the URL or default to 'jewellery'
$category = isset($_GET['category']) ? $_GET['category'] : 'jewellery';

// Prepared statement to retrieve items based on category
$stmt = $conn->prepare("SELECT * FROM items WHERE category = ?");
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/index_seller.css"> 
    <title>Auction Items - <?php echo ucfirst($category); ?></title>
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

    <div class="container">
        <h1 class="main-title">Auction Items - <?php echo ucfirst($category); ?></h1>

        <form method="GET" class="category-form">
            <select name="category" class="select-field" onchange="this.form.submit()">
                <option value="jewellery" <?php if ($category == 'jewellery') echo 'selected'; ?>>Jewellery</option>
                <option value="vehicle" <?php if ($category == 'vehicle') echo 'selected'; ?>>Vehicles</option>
                <option value="property" <?php if ($category == 'property') echo 'selected'; ?>>Properties</option>
            </select>
        </form>

        <ul class="auction-item-list">
            <?php while ($row = $result->fetch_assoc()): ?>
                <li class="auction-item">
                    <div class="auction-item-container">
                        <img src="uploads/<?php echo $row['image']; ?>" class="auction-item-image" alt="<?php echo $row['name']; ?>">
                        <div class="auction-item-info">
                            <h2 class="auction-item-title"><?php echo $row['name']; ?> - $<?php echo $row['price']; ?></h2>
                            <div class="auction-item-actions">
                                <a href="update_seller.php?item_id=<?php echo $row['item_id']; ?>" class="edit-btn">Edit</a> 
                                <a href="delete_seller.php?item_id=<?php echo $row['item_id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                            </div>
                        </div>
                    </div>
                </li>
            <?php endwhile; ?>
        </ul>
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
            <button class="footer-subscribe-btn">Email</button>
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