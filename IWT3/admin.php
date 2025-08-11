<?php
session_start();
include("database.php");
?>

<!DOCTYPE html>
<html>
<head>
   <title>QuickBid Online Auction System</title>
   <link rel="stylesheet" href="styles/staffregy.css">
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




   <div class="container-7">

   

    <!-- Registration Section -->


    <div class="registration-section">
        <h2>Register Staff</h2>
        <form class="form-center" action="admin.php" method="post">

            <label for="username">Username:</label>
            <input type="text" id="name" name="username" placeholder="Enter User-Name" required>

            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter Name" required>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" placeholder="Enter Address" required>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter Email" required>
            
            <label for="staff-id">Staff ID:</label>
            <input type="text" id="staff-id" name="staff-id" placeholder="Enter Staff ID" required>
            
            <label for="department">Department:</label>
            <input type="text" id="department" name="department" placeholder="Enter Department" required>

            <label for="contact_no">Contact No:</label>
            <input type="number" id="contact_no" name="contact_no" placeholder="Enter Contact No" required>

            <label for="fax">Fax:</label>
            <input type="number" id="fax" name="fax" placeholder="Enter Fax" required>

            <label for="password">Password:</label>
            <input type="text" id="password" name="password" placeholder="Enter the Password" required>


            <input name = "submit" type="submit" class="btnx">
        </form>
    </div>
</div>


 
<!--HTML for the webpage footer-->


<footer>
    <div class="container-3">
        <div class="image-2">

            <img src="IMG/facebook-circle-logo-24.png" alt="facebook">
        

        
            <img src="IMG/instagram-alt-logo-24.png" alt="instagram">
        

        
            <img src="IMG/gmail-logo-24.png" alt="gmail">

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

<?php
//Create Section of the Administrator(Staff Data is Inserted to database)
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $sid = $_POST['staff-id'];
    $contact = $_POST['contact_no'];
    $fax = $_POST['fax'];
    $password = $_POST['password'];
    $department = $_POST['department'];
    $username = $_POST['username'];

    $_SESSION['emp-id'] = $_POST['password'];
   

    $sql = "INSERT INTO staff(sid,username, name, address,email,contact,department, fax,password )
            VALUES ('$sid','$username', '$name', '$address', '$email','$contact' ,'$department', '$fax', '$password')";

   $result = $conn->query($sql);

   if($result){
    echo"<script>
        alert('Succesfully created account');
        </script>";
   }

   $conn->close();
}

?>







