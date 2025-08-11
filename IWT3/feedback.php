<?php  
   session_start(); 

 ?>  

<!DOCTYPE html>
<html>
<head>
   <title>Feedback - QuickBid</title>
   <link rel="stylesheet" href="styles/feedback-style.css">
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

   <div class="feedback-container">
        <h1>FEEDBACK</h1>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc maximus, nulla ut commodo sagittis, sapien dui mattis dui, non pulvinar lorem felis nec erat.</p>
        
        <div class="contact-info">
            <div class="contact-method">
                <span class="icon">📞</span>
                <p>077 123 1234</p>
            </div>
            <div class="contact-method">
                <span class="icon">📧</span>
                <p>Hello@example.com</p>
            </div>
            <div class="contact-method">
                <span class="icon">📍</span>
                <p>123, Any where, Any City</p>
            </div>
        </div>

        <form class="feedback-form" action="submit_feedback.php" method="POST" onsubmit="return validateForm()">
            <input type="text" id="name" name="name" placeholder="Name" required>
            <input type="email" id="email" name="email" placeholder="E-mail" required>
            <input type="tel" id="phone" name="phone" placeholder="Phone" required>
            <input type="text" id="company" name="company" placeholder="Company">
            <textarea id="message" name="message" placeholder="Message" rows="4" required></textarea>
            <button type="submit">SUBMIT</button>
        </form>
        
        <script>
        function validateForm() {
            // Validate Name (must contain only letters and spaces)
            const name = document.getElementById('name').value;
            const nameRegex = /^[a-zA-Z\s]+$/;
            if (!nameRegex.test(name)) {
                alert('Please enter a valid name (letters and spaces only).');
                return false;
            }
        
            // Validate Email
            const email = document.getElementById('email').value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Please enter a valid email address.');
                return false;
            }
        
            // Validate Phone Number (only digits and length between 10-15 characters)
            const phone = document.getElementById('phone').value;
            const phoneRegex = /^\d{10,15}$/;
            if (!phoneRegex.test(phone)) {
                alert('Please enter a valid phone number (10-15 digits).');
                return false;
            }
        
            // Validate Message (at least 10 characters)
            const message = document.getElementById('message').value;
            if (message.length < 10) {
                alert('Message must be at least 10 characters long.');
                return false;
            }
        
            return true; // Form is valid
        }
        </script>
        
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

        <hr>

        <div class="end">
            <p class="copy">copyright &copy; 2024 Website All rights</p>
            <div class="t-p">
                <a href="">Terms & condition </a>
                <a href="">privacy policy</a>
            </div>
        </div>
   </footer>
</body>
</html>
