<?php
session_start();
include('database.php');

// Query to fetch all staff members
$sql = "SELECT * FROM staff";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
   <title>QuickBid Online Auction System</title>
   <link rel="stylesheet" href="styles/dashboardadmin.css">
</head>
<body>

<!-- HTML for the webpage Header -->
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

    
    <!-- Staff Records -->
    <div>
        <h2 class="body_topic">All Staff Members</h2>
        
        <table border="3" class="tabler">
            <tr>
                <th>Staff-id</th>
                <th>Username</th>
                <th>Name</th>
                <th>Address</th>
                <th>Email</th>
                <th>Department</th>
                <th>Contact-no</th>
                <th>Fax</th>
                <th>Password</th>
                <th>Operations</th>
            </tr>

            <?php
                 //Read the Staff Members details from database

            if ($result->num_rows > 0) {
                while ($fetch = $result->fetch_assoc()) {

                    $sid = $fetch['sid'];
                    $username = $fetch['username'];
                    $name = $fetch['name'];
                    $address = $fetch['address'];
                    $email = $fetch['email'];
                    $contact = $fetch['contact'];
                    $department = $fetch['department'];
                    $fax = $fetch['fax'];
                    $password = $fetch['password'];

                    echo "
                    <tr>
                        <td>$sid</td>
                        <td>$username</td>
                        <td>$name</td>
                        <td>$address</td>
                        <td>$email</td>
                        <td>$department</td>
                        <td>$contact</td>
                        <td>$fax</td>
                        <td>$password</td>

                        <td>
                            <form action='staffupdate.php' method='post' style='display:inline;'>
                                <input type='hidden' name='updateid' value='$sid'>
                                <button type='submit'>Update</button>
                            </form>

                            <form action='staff.php' method='GET' style='display:inline;' onsubmit='return confirm(\"Are you sure you want to delete this staff member?\");'>
                                <input type='hidden' name='deleteid' value='$sid'>
                                <button type='submit'>Delete</button>
                            </form>
                        </td>
                    </tr>";
                }
            }
            ?>
        </table>
    </div>
</div>

<!-- Footer -->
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

<?php
//Delete Staff Members from database
if (isset($_GET['deleteid'])) {
    $sid = $_GET['deleteid'];

    $sql = "DELETE FROM staff WHERE sid = '$sid'";
    $result = $conn->query($sql);

    if ($result) {
        echo "<script>
            alert('Staff member deleted successfully');
            window.location.href = 'staff.php'; 
        </script>";
        exit();
    } else {
        echo "<script>alert('Error deleting staff member');</script>";
    }
}
?>
</body>
</html>
