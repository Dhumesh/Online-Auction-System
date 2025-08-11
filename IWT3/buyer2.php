<?php  
   session_start(); 

 ?>  

<!DOCTYPE html>
<html>
<head>
   <title>QuickBid Online Auction System</title>
   <link rel="stylesheet" href="styles/buyer2.css">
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

<div class="buyer-container">
    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h1>Bidding Information</h1>
                 </div>
                <div class="card-body">
                <button class="btn btn-success" style="background-color: black; color: white;"><a href="buyer.php" class="text-light" style="color: white;">Add New Bid</a></button>

                <br><br>

                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Bid Name</th>
                                <th scope="col">Date</th>
                                <th scope="col">Price</th>
                                <th scope="col">Option</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include("database.php");
                            

                            $sql = "select * from bid";
                            $run = mysqli_query($conn, $sql);

                            $id = 1;

                            while($row = mysqli_fetch_array($run))
                            {
                                $uid = $row['bid_id'];
                                $bidname = $row['bid_name'];
                                $date = $row['date'];
                                $price = $row['price'];
                            ?>
                            <tr>
                                <td><?php echo  $id ?></td>
                                <td><?php echo  $bidname ?></td>
                                <td><?php echo  $date ?></td>
                                <td><?php echo  $price ?></td>

                                <td>
                                    <button class="btn btn-success"><a href='edit.php?edit=<?php echo $uid ?>' class="text-light"> Edit </a> </button> &nbsp;
                                    <button class="btn btn-success" style="background-color: red;"><a href='delete.php?delete=<?php echo $uid ?>' class="text-light"> Delete </a> </button>
                                </td>

                            </tr>

                            <?php $id++; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<footer>
        <div class="container-3">
            <div class="image-2">
                <img src="img/facebook-circle-logo-24.png" alt="facebook">
                <img src="img/instagram-alt-logo-24.png" alt="instagram">
                <img src="img/gmail-logo-24.png" alt="gmail">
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