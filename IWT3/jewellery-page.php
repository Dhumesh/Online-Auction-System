<?php
include 'database.php';

$sql = "SELECT * FROM items WHERE category = 'jewellery'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jewelleries</title>
    <link rel="stylesheet" href="styles/seller_read.css"> <!-- Link to the CSS file -->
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

    <!-- Main Content: Available Jewelleries -->
    <div class="content">
        <br>
        <h1>Available Jewelleries</h1>
        <br>
        <div class="container">
            <div class="items">
                <?php while ($row = $result->fetch_assoc()): ?>
                <div class="item-container" data-name="<?php echo $row['name']; ?>" data-description="<?php echo $row['description']; ?>" data-price="<?php echo $row['price']; ?>" data-image="uploads/<?php echo $row['image']; ?>" onclick="openPopup(this)">
                    <div class="item">
                        <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                        <h3><?php echo $row['name']; ?></h3>
                        <p><strong>Price:</strong> $<?php echo number_format($row['price'], 2); ?></p>
                        <a href="buyer.php" class="buy-btn">Bid</a> 
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <!-- Popup Modal -->
    <div class="popup" id="popup">
        <div class="popup-close" onclick="closePopup()">Close</div>
        <img id="popupImage" src="" alt="">
        <div class="popup-content">
            <h2 id="popupName"></h2>
            <p id="popupDescription"></p>
            <p><strong>Price:</strong> $<span id="popupPrice"></span></p>
        </div>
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

    <!-- JavaScript -->
    <script>
        function openPopup(element) {
            document.getElementById("popupName").textContent = element.getAttribute("data-name");
            document.getElementById("popupDescription").textContent = element.getAttribute("data-description");
            document.getElementById("popupPrice").textContent = element.getAttribute("data-price");
            document.getElementById("popupImage").src = element.getAttribute("data-image");
            document.getElementById("popup").style.display = 'block';
            document.querySelector('.content').classList.add('blurred');
        }

        function closePopup() {
            document.getElementById("popup").style.display = 'none';
            document.querySelector('.content').classList.remove('blurred');
        }
    </script>
</body>
</html>
