<?php
include 'database.php';


$sql = "SELECT * FROM items WHERE category = 'property'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Properties</title>
    <link rel="stylesheet" href="styles/seller_design.css"> <!-- Link to the CSS file -->
</head>
<body>
    
<div class="container">

<div>
    <img class="logo" src="Img/LOGOIMAGE.jpg" alt="logo">
</div>


<div class="heading">
    <h1>QUICKBID</h1>
    <h2>Online Auction System</h2>
</div>


<div class="btn1">
<button class="log-sign"><a class="button-a" href="homepage.php">LOG OUT</a></button>
</div>

</div>

<nav>
<ul>
<li><a href="log_homepage.php">Home</a></li>
<li><a href="log_property.php">Auctions</a></li>
<li><a href="create_seller.php">Add Auction</a></li>
<li><a href="aboutus.php">About us</a></li>
<li><a href="feedback.php">Leave a Feedback</a></li>
<li><a href="user_profile.php">User Profile</a></li>


</ul>
</nav>


    <!-- Main Content: Available Properties -->
    <div class="content">
        <br>
        <h1>Available Properties</h1>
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

    
    <!-- HTML for the Footer of the Page-->
    <footer class="footer">
        <div class="container-3">
            <div class="image-2">

                <img src="Img/facebook-circle-logo-24.png" alt="fACEBOOK">
            

            
                <img src="Img/instagram-alt-logo-24.png" alt="INSTAGRAM">
            

            
                <img src="Img/gmail-logo-24.png" alt="GMAIL">

            </div>

            <div class="text-box-div">
                <input class="textbox" type="text">
                <button class="btn3">E-mail</button>
            </div>
        </div>

    <br><br>
     <hr>

       <div class="end">
            <div>
                <p class="copy">copyright &copy; 2024 Website All Rights Reserved</p>
            </div> 
        
            <div class="t-p">
                <a  href="">Terms & condition </a>
                <a href="">privacy policy</a>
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
