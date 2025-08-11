<?php
include 'database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    // Handle image upload
    $target_dir = "uploads/";
    $image = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Insert new item into the database
        $sql = "INSERT INTO items (name, description, category, image, price) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssd", $name, $description, $category, $image, $price);
        
        if ($stmt->execute()) {
            echo "<script>alert('Item created successfully!'); window.location.href='index_seller.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        echo "Error uploading the image.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
   <title>QuickBid Online Auction System</title>
   <link rel="stylesheet" href="styles/addsell.css">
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

    <!-- Main Content: Form Container -->
    <main class="main-content">
        <div class="form-container">
            <h1 class="title">Add New Item</h1>
            <form method="POST" enctype="multipart/form-data" class="item-form">
                <div class="form-group">
                    <input type="text" name="name" class="input-field" placeholder="Item Name" required>
                </div>
                <div class="form-group">
                    <textarea name="description" class="textarea-field" placeholder="Item Description" required></textarea>
                </div>
                <div class="form-group">
                    <select name="category" class="select-field" required>
                        <option value="jewellery">Jewellery</option>
                        <option value="vehicle">Vehicle</option>
                        <option value="property">Property</option>
                    </select>
                </div>
                <div class="form-group">
                    <input type="file" name="image" class="file-input" required>
                </div>
                <div class="form-group">
                    <input type="number" name="price" class="input-field" placeholder="Price" step="0.01" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="submit-btn">Add Item</button>
                </div>
            </form>
        </div>
    </main>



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
