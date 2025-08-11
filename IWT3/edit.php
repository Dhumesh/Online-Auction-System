<?php
include("database.php");
$edit = $_GET['edit'];

$sql = "select * from bid where bid_id='$edit'";

$run = mysqli_query($conn, $sql);

while($row = mysqli_fetch_array($run))
{
    $uid = $row['bid_id'];
    $bidname = $row['bid_name'];
    $date = $row['date'];
    $price = $row['price'];
}

?>



<?php


if(isset($_POST['submit']))
{
    $edit = $_GET['edit']; 
    $bidname = $_POST['bidname'];
    $date = $_POST['date'];
    $price = $_POST['price'];

    $sql = "update bid set bid_name= '$bidname', date= '$date', price= '$price' where bid_id= '$edit'";
    
    if(mysqli_query($conn, $sql))
    {
        echo '<script> location.replace("buyer2.php")</script>';
    }
    else
    {
        echo "Error! " .$conn->error;

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buyer Crud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">  
</head>
<body>

<div class="buyer-container">
    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h1>Buyer Crud</h1>
                 </div>
                <div class="card-body">
                    <form action="buyer2.php" method="post">
                        <div class="form-group">
                            <label>Bid-Name</label>
                            <input type="text" name="bidname" class="form-control" placeholder="Enter Bid-Name" value="<?php echo $bidname; ?>">
                        </div>

                        <div class="form-group">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control" placeholder="DD/MM/YYYY" value="<?php echo $date; ?>">
                        </div>

                        <div class="form-group">
                            <label>Price</label>
                            <input type="number" name="price" class="form-control" placeholder="Price" value="<?php echo $price; ?>">
                        </div>

                        <br>

                        <input type="submit" class="btn btn-primary" name="edit" value="  Edit  " style="background-color: green; color: white;">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    
</body>
</html>