<?php

//READ part of user account crud

session_start(); 
include('database.php'); 

$id = $_SESSION['user_id']; 

if (empty($id)) {
    header('Location: login.php'); 
    exit();
}

$sql = "SELECT * FROM customer WHERE id = '$id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $fetch = $result->fetch_assoc(); 
} 
?>

<?php

//DELETE part of user account crud

if (isset($_POST['delete'])) {
    $sql = "DELETE FROM customer WHERE id = '$id'";
    $result = $conn->query($sql);

    if ($result) {
        echo "<script>
        alert('You have successfully deleted your account.');
        window.location.href = 'login.php';
      </script>";
        exit();         
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
   <title>QuickBid Online Auction System</title>
   <link rel="stylesheet" href="styles/log_homepage.css">
   <link rel="stylesheet" href="styles/pro.css">
   <script>
       function confirmDelete() {
           return confirm('Are you sure you want to delete your account?');
       }
   </script>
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

    <div class="profile">
        <div>
            <h1 class="prof-h">User Profile</h1>
        </div>
        <div>
            <p class="prof-p"><b>Username   :</b> <?php echo $fetch['username']; ?></p>
            <p class="prof-p"><b>First Name :</b> <?php echo $fetch['f_name']; ?></p>
            <p class="prof-p"><b>Last Name  :</b> <?php echo $fetch['l_name']; ?></p>
            <p class="prof-p"><b>Email      :</b> <?php echo $fetch['email']; ?></p>
            <p class="prof-p"><b>Contact    :</b> <?php echo $fetch['contact']; ?></p>
            
            <div class="Update-delete-btn">
                 <a href="profile_update.php"><button class="update-btn">Update</button></a>
                 <form action="user_profile.php" method="post" onsubmit="return confirmDelete();">
                     <input name="delete" type="submit" value="Delete">
                 </form>
            </div>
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
                <p class="copy">copyright &copy; 2024 Website All rights</p>
            </div> 
        
            <div class="t-p">
                <a href="">Terms & condition</a>
                <a href="">Privacy policy</a>
            </div>
       </div>
   </footer>
</body>
</html>
