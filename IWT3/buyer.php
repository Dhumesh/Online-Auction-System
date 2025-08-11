<?php
include("database.php");

if(isset($_POST['submit']))
{
    $bidname = $_POST['bidname'];
    $date = $_POST['date'];
    $price = $_POST['price'];

    $sql = "insert into bid(bid_name, date, price) values('$bidname', '$date', '$price')";
    
    if(mysqli_query($conn, $sql))
    {
        echo '<script> location.replace("buyer2.php")</script>';
    }
    else
    {
        echo "Some thing Error! " .$conn->error;

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBid Online Auction System</title>
    <link rel="stylesheet" href="styles/buyer.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">  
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

<div class="btn1">
   <a href="login.php" ><button class="log-sign" >LOG OUT</button></a>
    
</div>

</div>

<nav>
    <ul>
        <li><a href="">Home</a></li>
        <li><a href="">Auctions</a></li>
        <li><a href="">About us</a></li>
        <li><a href="">Feedback</a></li>
    </ul>
</nav>

<div class="buyer-container">
    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h1>Complete Your Bid Submission</h1>
                 </div>
                <div class="card-body">
                    <form action="buyer.php" method="post">
                        <div class="form-group">
                            <label>Bid-Name</label>
                            <input type="text" name="bidname" class="form-control" placeholder="Enter Bid-Name">
                        </div>

                        <div class="form-group">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control" placeholder="DD/MM/YYYY">
                        </div>

                        <div class="form-group">
                            <label>Price</label>
                            <input type="number" name="price" class="form-control" placeholder="Price">
                        </div>

                        <br>

                        <input type="submit" class="btn btn-primary" name="submit" value="  Submit  " style="background-color: blue; color: white;">
                    </form>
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