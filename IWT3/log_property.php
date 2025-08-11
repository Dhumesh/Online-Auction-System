<?php  
   session_start(); 

 ?>  
<!-- HTML for the Header -->
<!DOCTYPE html>
<html>
<head>
   <title>QuickBid Online Auction System</title>
   <link rel="stylesheet" href="styles/log_property.css">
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

       <!--Called the Username through a session-->
       <div class="btn1">
        <p> &#9786;  Hi <span><?php 
           echo  $_SESSION['un'] . '!';
        ?></span></p>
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

   <div class="container-5">
    <!-- Card for Properties -->
    <div class="card">
        <div class="card-image">
        <a href="properties-page.php"><img src="Img/auctionproper.jpeg" alt="Properties"></a>
        </div>
        <div class="card-content">
            <h2>PROPERTIES →</h2>
            <p>Explore a variety of properties, from residential homes to commercial spaces. Find detailed listings with images and valuations to make informed bids. Start bidding today to secure your next investment!</p>
        </div>
    </div>

    <!-- Card for Vehicles -->
    <div class="card">
        <div class="card-image">
        <a href="vehicles-page.php"> <img src="Img/vehiauction.jpeg" alt="Vehicles"></a>
        </div>
        <div class="card-content">
            <h2>VEHICLES →</h2>
            <p>Discover a range of vehicles, including cars, motorcycles, and trucks. Browse detailed listings with photos and specifications to make informed bids. Start bidding today to find your next vehicle!</p>
        </div>
    </div>

    <!-- Card for Jewelleries -->
    <div class="card">
        <div class="card-image">
        <a href="jewellery-page.php"><img src="Img/jwelauction.jpg" alt="Jewelleries"></a>
        </div>
        <div class="card-content">
            <h2>JEWELLERY →</h2>
            <p>Bid on exquisite jewellery, from elegant rings to luxurious watches. Browse listings with detailed descriptions and images. Start bidding today to add a timeless piece to your collection!</p>
        </div>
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
   
        
    

   

    
</body>
</html> 
