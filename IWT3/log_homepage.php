<?php  
   session_start(); 

 ?>  
<!-- HTML for the Header -->
<!DOCTYPE html>
<html>
<head>
   <title>QuickBid Online Auction System</title>
   <link rel="stylesheet" href="styles/log_homepage.css">
</head>
<body>


   <div class="container">

        <div>
            <img class="logo" src="img/istockphoto-1368360794-612x612.jpg" alt="logo">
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

   <!--HTML for the Middle Part-->
   <div class="container-2">

        <div>
            <h1 class="text">Welcome To The Future Of Auctions !</h1>

        

        
            <p class="para">Transform Your Auction Business with QuickBid
                Our advanced platform is designed to help you build or upgrade your auction house website and back office with ease, whether you're focused on properties, vehicles, or jewelry.<br><br><br>
               
               Join the ranks of over 3,800 auction houses operating in 25+ countries, and take advantage of our powerful system that lists more than 360,000 lots every month, driving $430 million in annual sales.<br><br><br>
               
               With QuickBid, simplify your auction operations, engage bidders effectively, and boost your success in the global market.
           </p> 
        </div>
    
        <div>
            <img class = "image-1" src="img/auction-hammer.jpg" alt="">
        </div>

        
        
   </div>

   <div>
    <button class="btn2"><a href="log_property.php">Explore</a></button>
    </div>

<!-- HTML for the Footer of the Page-->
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
                <p class="copy">copyright &copy; 2024 Website All rights</p>
            </div> 
        
            <div class="t-p">
                <a  href="">Terms & condition </a>
                <a href="">privacy policy</a>
            </div>

       </div>

   </footer>
   
        
    

   

    
</body>
</html>