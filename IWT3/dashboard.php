<?php 
 session_start();

 ?>

<!DOCTYPE html>
<html>
<head>
   <title>QuickBid Online Auction System</title>
   <link rel="stylesheet" href="styles/dashboardadmin.css">
</head>
<body>

<!--HTML for the webpage Header-->

   <div class="container">

        <div>
            <img class="logo" src="IMG/LOGOIMAGE.jpg" alt="logo">
        </div>


        <div class="heading">
            <h1>QUICKBID</h1>
            <h2>Online Auction System</h2>
        </div>

        

        <div class="btn1">
                <p><?php echo $_SESSION['ad'];  ?></p>
                <button class="log-sign"><a href="homepage.php">LOG OUT</a></button>
                 
            </div>
        

   </div>

   <!--Html of the Navigation Bar-->

   <nav>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="admin.php">Add Staff</a></li>
        <li><a href="staff.php">Manage Staff</a></li>
        <li><a href="#">Transactions</a></li>
        <li><a href="admin_manage_feedback.php">Feedbacks</a></li>
        <li><a href="#">IT Support</a></li>
        
    </ul>
   </nav>


    
   <main class="dashboard-body">
        <div class="top-stats">
            <div class="card sign-ups">
                <h2>Sign ups</h2>
                <p class="number">114</p>
                <p class="percentage">+25% from last month</p>
            </div>
            <div class="card revenue">
                <h2>Revenue</h2>
                <p class="number">$25,541</p>
                <p class="percentage">+17.5% from last month</p>
            </div>
            <div class="card open-tickets">
                <h2>Open tickets</h2>
                <p class="number">5</p>
                <p class="percentage">+5 from last month</p>
            </div>
        </div>

        <div class="bottom-section">
            <div class="chart">
                <h3>Bar Chart</h3>
                <div class="bar-chart">
                    <!--Displaying a bar chart -->

                    <p>Bar Chart showing some statistics</p>
                </div>
            </div>

            <!--Showing the Notifications Section-->

            <div class="notifications">
                <h3>Notifications</h3>
                <ul>
                    <li>New comment <span>21 days ago</span></li>
                    <li>New comment <span>21 days ago</span></li>
                    <li>New comment <span>21 days ago</span></li>
                    <li><a href="#">Show all</a></li>
                </ul>
            </div>
        </div>
    </main>

<!--HTML of the Footer Part-->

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






