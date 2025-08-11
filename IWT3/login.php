<?php
session_start();
include("database.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="styles/login.css">
</head>
<body>
    <div class="signup">
        <div class="side-div-login">
            <h1>QUICKBID</h1>
            <p>The Future Of Auctions....!</p>
        </div>

        <form action="login.php" method="post">
            <h1>LOGIN</h1>
            <p>Discover treasures, one bid at a time......</p>
            <input class="u-p-btn" name="username" type="text" placeholder="Username"><br>
            <input class="u-p-btn" name="pwd" type="password" placeholder="Password"><br>
            <input class="login-btn" type="submit" value="Login"><br>
            <p>If you don't have an account? <a href="signup.php">Signup</a></p>

            <?php
            // Check if form is submitted
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_STRING);
                $password = filter_input(INPUT_POST, "pwd", FILTER_SANITIZE_STRING);
                
               
                if (empty($username) || empty($password)) {
                    echo '<b style="color: red;">Please enter the Username and Password</b>';
                } else {
                   
                   $sql_cus = "SELECT * FROM customer WHERE username = '$username'";
                    $resultCustomer = $conn->query($sql_cus);

                    
                    if ($resultCustomer->num_rows > 0) {
                        $user_data = $resultCustomer->fetch_assoc();
                        if ($user_data['password'] == $password) {
                            $_SESSION['user_id'] = $user_data['id']; 
                            $_SESSION['un'] = $user_data['username'];
                            $_SESSION['fn'] = $user_data['f_name'];
                            $_SESSION['ln'] = $user_data['l_name'];
                            $_SESSION['em'] = $user_data['email'];
                            $_SESSION['cn'] = $user_data['contact'];
                            $_SESSION['pw'] = $user_data['password'];

                            
                            echo "<script>
                                 alert('You are successfully logged in.');
                                window.location.href = 'log_homepage.php';
                                </script>";
                                exit(); 
                        }
                    }

                    
                    $sqlStaff = "SELECT * FROM staff WHERE username = '$username'";
                    $resultStaff = $conn->query($sqlStaff);

                    
                    if ($resultStaff->num_rows> 0) {
                        $staff_data =$resultStaff->fetch_assoc();
                        if ($staff_data['password'] == $password) {
                            $_SESSION['ad']=$staff_data['username'];

                            
                            echo "<script>
                                 alert('You are successfully logged in.');
                                window.location.href = 'admin.php';
                                </script>";
                                exit(); 
                        }
                    }

                    
                    echo "<script>alert('Incorrect username or password');</script>";
                }
            }
            ?>
        </form>
    </div>
</body>
</html>