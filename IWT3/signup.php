<?php
session_start();
include("database.php");
?>

<!DOCTYPE html>
<html>
<head>
   <title>Signup</title>
   <link rel="stylesheet" href="styles/signup.css">
   <script src="signup.js"></script>
</head>
<body>

    <div class="signup">
        <div class="side-div">
            <h1>QUICKBID</h1>
            <p>The Future Of Auctions....!</p>
        </div>

     <form action="signup.php" method = "post">
        <h1>SIGN UP</h1>
        <p>Join the excitement - your next great deal awaits......!</p>
        
        <input class="box" type="text" name = "fname" placeholder="First Name" required><br>
        <input class="box" type="text" name = "lname" placeholder="Last Name" required><br>       
        <input class="box" type="text" name = "username" placeholder="Username" required><br>       
        <input class="box" type="text" name = "email" placeholder="Email" required><br>       
        <input class="box" type="text" name = "contact" placeholder="Phone Number" required><br>
               
        <input id = "pwd" class="box" type="password" name = "pwd" placeholder="Password" required><br>       
        <input class="box" type="password" name = "con_pwd" placeholder="Conform Password" onkeyup = "confirm_pass(this.value)" required ><span id ="status"></span><br>
        <input type="checkbox" required>I here by declare that information provided is true and correct<br>
        <input class="signup-btn" name = "signup" type="submit" value="Sign Up">
        
        <p>You are already have an account? <a href="login.php">Login</a></p>
        
    
        
     </form>
    </div>
</body>
</html>

<?php

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, "pwd", FILTER_SANITIZE_STRING);
    $con_password = filter_input(INPUT_POST, "con_pwd", FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, "email",FILTER_SANITIZE_EMAIL);
    $contact = $_POST["contact"];
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    

   

    

    if($password != $con_password){
        echo "<center><b>PASSWORD DO NOT MATCH</b></center>";
    }

    else{
       
            $sql = "INSERT INTO customer(f_name,l_name,username,email,contact,password)
                    VALUES ('$fname','$lname','$username','$email','$contact','$password')";

            try{
                mysqli_query($conn, $sql);
                mysqli_close($conn);

            echo "<script>
                    alert('You are successfully registered ');
                    window.location.href = 'login.php';
                  </script>";
            exit();               
                   
            }

            catch(mysqli_sql_exception){
                echo "<center><b>That username already taken</b></center>";
            }

                    
       
        
        

        
    }


    

   

    


}

?>




