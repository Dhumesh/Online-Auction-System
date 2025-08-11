<?php
session_start();
include('database.php');

if (isset($_POST['submit'])) {

    $emp=$_SESSION['emp-id'];
    $sid = $_POST['staff-id'];

    $sql = "SELECT * FROM staff WHERE sid='$sid'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        $name = !empty($_POST['name']) ? $_POST['name'] : $user['name'];
        $address = !empty($_POST['address']) ? $_POST['address'] : $user['address'];
        $email = !empty($_POST['email']) ? $_POST['email'] : $user['email'];
        $contact = !empty($_POST['contact_no']) ? $_POST['contact_no'] : $user['contact'];
        $fax = !empty($_POST['fax']) ? $_POST['fax'] : $user['fax'];
        $department = !empty($_POST['department']) ? $_POST['department'] : $user['department'];
        $username = !empty($_POST['username']) ? $_POST['username'] : $user['username'];
        $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $user['password'];

        $sql = "UPDATE staff 
                SET name='$name', address='$address', email='$email', 
                    contact='$contact', fax='$fax', department='$department', 
                    username='$username', password='$password' 
                WHERE sid='$sid'";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Staff details updated successfully');</script>";
            echo "<script>window.location.href='staff.php';</script>"; 
        } else {
            echo "Error updating record: " . $conn->error;
        }
    } else {
        echo "<script>alert('No staff found with that ID.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>QuickBid Online Auction System</title>
    <link rel="stylesheet" href="styles/updatestaff.css">
</head>
<body>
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


    <div class="registration-section">
        <h2>Register/Update Staff</h2>
        <form action="staffupdate.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" placeholder="Enter User-Name">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter Name">
            <label for="address">Address:</label>
            <input type="text" id="address" name="address" placeholder="Enter Address">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter Email">
            <label for="staff-id">Staff ID:</label>
            <input type="text" id="staff-id" name="staff-id" placeholder="Enter Staff ID" autocomplete = "off" >
            <label for="department">Department:</label>
            <input type="text" id="department" name="department" placeholder="Enter Department">
            <label for="contact_no">Contact No:</label>
            <input type="number" id="contact_no" name="contact_no" placeholder="Enter Contact No">
            <label for="fax">Fax:</label>
            <input type="number" id="fax" name="fax" placeholder="Enter Fax">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter new Password (leave empty to keep current)">
            <input name="submit" type="submit" value="Update">
        </form>
    </div>
</div>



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
            <a href="">Terms & condition</a>
            <a href="">Privacy policy</a>
        </div>
    </div>
</footer>
</body>
</html>
