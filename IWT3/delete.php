<?php
include("database.php");
$delete = $_GET['delete'];

$sql = "delete from bid where bid_id='$delete'";

if(mysqli_query($conn, $sql))
    {
        echo '<script> location.replace("buyer2.php");</script>';
    }
    else
    {
        echo "Some thing Error! " . $conn->error;

    }
?>