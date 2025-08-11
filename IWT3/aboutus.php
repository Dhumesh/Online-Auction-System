<?php  
   session_start(); 

 ?>  

<!DOCTYPE html>
<html>
<head>
   <title>About Us - QuickBid Online Auction System</title>
   <link rel="stylesheet" href="styles/abus.css">
</head>
<body>

   <div class="container">

        <div>
            <img class="logo" src="img/LOGOIMAGE.jpg" alt="logo">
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

   <div class="container-2">
    <div>
        <h1 class="text">About Us</h1>
        <p class="about-text">
            Welcome to <strong>QuickBid</strong>, the future of online auctions. Established with a vision to revolutionize the auction experience, QuickBid offers a fast, transparent, and secure platform for buyers and sellers to interact in real-time. Whether you are looking to score great deals on the latest gadgets, rare collectibles, or fashion, QuickBid is your go-to destination.
        </p>
        <p class="about-text">
            Our mission is simple: to create a seamless and enjoyable online auction experience where everyone has a chance to participate and win. With a user-friendly interface and cutting-edge technology, we ensure that bidding is fair, secure, and accessible to all.
        </p>
        <p class="about-text">
            <strong>Why Choose QuickBid?</strong><br><br>
            At QuickBid, we pride ourselves on offering:
            
                <li>Wide selection of auction items across various categories.</li>
                <li>Real-time bidding with fair, transparent transactions.</li>
                <li>Secure payment gateways to protect your personal and financial information.</li>
                <li>Excellent customer support to assist you at every step.</li>
          
        </p>
        <p class="about-text">
            As a growing online auction platform, QuickBid is committed to innovation and constantly improving the experience for our users. We believe in empowering both buyers and sellers by providing them with the best tools and services. We invite you to join our community and experience the excitement of online auctions like never before.
        </p>
        <p class="about-text">
            <strong>Our Values</strong><br>
        
                <li><strong>Trust:</strong> We ensure that all transactions on QuickBid are secure and transparent.</li>
                <li><strong>Innovation:</strong> We are committed to staying ahead of the curve by integrating the latest technology.</li>
                <li><strong>Customer-Centric:</strong> Our users are at the heart of everything we do, and we continuously strive to exceed their expectations.</li>
                <li><strong>Integrity:</strong> We operate with honesty and fairness in all our dealings.</li>
        </p>
        <p class="about-text">
            Join QuickBid today and become part of a vibrant community where winning is just a click away!
        </p>
    </div>
</div>
   <footer>
        <div class="container-3">
            <div class="image-2">
                <img src="img/facebook-circle-logo-24.png" alt="">
                <img src="img/instagram-alt-logo-24.png" alt="">
                <img src="img/gmail-logo-24.png" alt="">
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
                <p class="copy">copyright &copy; 2024 QuickBid. All rights reserved.</p>
            </div> 
        
            <div class="t-p">
                <a href="">Terms & Conditions</a>
                <a href="">Privacy Policy</a>
            </div>
        </div>
   </footer>
    
</body>
</html>

