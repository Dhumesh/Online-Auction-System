<?php
session_start();
include('database.php');

$id = $_SESSION['user_id'];

if (empty($id)) {
    header('Location: login.php'); 
    exit();
}

if (isset($_POST['changes'])) {
    $sql = "SELECT * FROM customer WHERE id = '$id'";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();

    
    //if the field is not empty, update otherwise use the existing
    if (!empty($_POST['username'])) {
        $username = $_POST['username'];
        $_SESSION['un'] =  $username;
    } else {
        $username = $user['username'];
    }
    


    if (!empty($_POST['email'])) {
        $email = $_POST['email'];
        $_SESSION['em'] =  $email;
    } else {
        $email = $user['email'];
    }
    


    if (!empty($_POST['contact'])) {
        $contact = $_POST['contact'];
        $_SESSION['cn'] =  $contact;
    } else {
        $contact = $user['contact'];
    }
    


    if (!empty($_POST['fname'])) {
        $fname = $_POST['fname'];
        $_SESSION['fn'] = $fname;
    } else {
        $fname = $user['f_name'];
    }
    


    if (!empty($_POST['lname'])) {
        $lname = mysqli_real_escape_string($conn, $_POST['lname']);
        $_SESSION['ln'] = $lname;
    } else {
        $lname = $user['l_name'];
    }
    

    
   
    if (!empty($_POST['pwd'])) {
        $password = $_POST['pwd']; 
    } else {
        $password = $user['password']; 
    }

   
    $sql = "UPDATE customer 
            SET username = '$username', f_name = '$fname', l_name = '$lname', 
                email = '$email', contact = '$contact', password = '$password' 
            WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
        alert('You are successfully updated ');
        window.location.href = 'user_profile.php';
      </script>";
        exit();  
        
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles/updatepage.css">
    <script src="update.js"></script>
</head>
<body>
<form action="profile_update.php" method="POST">
<input class="box" type="text" id="username" name="username" placeholder="<?php echo $_SESSION['un'];?>" oninput="checkFields()"><br> 
<input class="box" type="text" id="fname" name="fname" placeholder="<?php echo $_SESSION['fn'];?>" oninput="checkFields()"><br>
<input class="box" type="text" id="lname" name="lname" placeholder="<?php echo $_SESSION['ln'];?>" oninput="checkFields()"><br>       
<input class="box" type="text" id="email" name="email" placeholder="<?php echo $_SESSION['em'];?>" oninput="checkFields()"><br>       
<input class="box" type="text" id="contact" name="contact" placeholder="<?php echo $_SESSION['cn'];?>" oninput="checkFields()"><br>
<input class="box" type="password" id="pwd" name="pwd" placeholder="Password" oninput="checkFields()"><br>       

        <input id="submitButton" type="submit" name="changes" value="Save Changes" disabled> 
    </form>
        
        
</body>
</html>