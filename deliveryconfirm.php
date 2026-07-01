
<?php 
session_start();
include('connect.php');


if (!isset($_SESSION['sid'])) {
    echo "<script>window.alert('Cannot Access Data Please Login!')</script>";
    echo "<script>window.location='stafflogin.php'</script>";
    exit();
}


$staffID = $_SESSION['sid'];


if (isset($_GET['delicode'])) {
    $delicode = $_GET['delicode'];
    $query1 = "SELECT * FROM temp_delivery WHERE DeliveryCode='$delicode'";
    $result1 = mysqli_query($connect, $query1);

    if (!$result1) {
        die('Query Failed: ' . mysqli_error($connect));
    }

    $data = mysqli_fetch_array($result1);
}


if (isset($_POST['btnconfirm'])) {
    $txtdelicode = $_POST['txtdelicode'];
    $selectedStaffID = $_POST['cbouser']; // Get selected staff ID from dropdown

   
    $updatestatus = "UPDATE temp_delivery SET DeliveryStatus='Confirmed' WHERE DeliveryCode='$txtdelicode'";
    $ret = mysqli_query($connect, $updatestatus);

    if ($ret) {
        
        $queryInsert = "
            INSERT INTO delivery (DeliveryCode, StaffID, DeliveryDate, DeliveryTime, DeliveryAddress, DeliveryStatus) 
            SELECT DeliveryCode, '$selectedStaffID', DeliveryDate, DeliveryTime, DeliveryAddress, DeliveryStatus 
            FROM temp_delivery
            WHERE DeliveryCode='$txtdelicode'";
        $insertResult = mysqli_query($connect, $queryInsert);

        if (!$insertResult) {
            die('Query Failed: ' . mysqli_error($connect));
        }

        // // Optional: Delete from temp_delivery table
        // $queryDelete = "DELETE FROM temp_delivery WHERE DeliveryCode='$txtdelicode'";
        // $deleteResult = mysqli_query($connect, $queryDelete);

        // if (!$deleteResult) {
        //     die('Query Failed: ' . mysqli_error($connect));
        // }

        echo "<script>window.alert('Delivery Confirmed and Moved to Delivery Table.')</script>";
        echo "<script>window.location='customerlisting.php'</script>";
    } else {
        echo "<p>Error in confirming delivery: " . mysqli_error($connect) . "</p>";
    }
}
?>
 <!DOCTYPE html>
 <html>
 <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TasteTap Restaurant</title>
    <link rel="stylesheet" type="text/css" href="SmcAdmin.css">
 </head>
 <body>
  



 <div class="confirm">
 <div class="confirm-box">
    <form action="deliveryconfirm.php" method="POST">
        <label>DeliveryCode:</label>
        <input type="text" value="<?php echo $data['DeliveryCode'] ?>"> <br>

        <label>DeliveryDate:</label>
        <input type="text" value="<?php echo $data['DeliveryDate'] ?>"> <br>

        <label>DeliveryTime:</label>
        <input type="time" value="<?php echo $data['DeliveryTime'] ?>"><br>

        <label>DeliveryAddress:</label>
        <input type="text" value="<?php echo $data['DeliveryAddress'] ?>"><br>

        <label>Status:</label>
        <input type="text" value="<?php echo $data['DeliveryStatus'] ?>"><br>
        <div class="col-md-6">
                                    <div class="form-floating">
                                        
                                        <select class="form-control" class="cboinput" name="cbouser">
                                            <option>Select Staff Name</option>
                                        
                                            <?php 

                                            $select="SELECT * FROM staff";
                                            $query = mysqli_query($connect, $select);
                                            $count = mysqli_num_rows($query);
                                            for ($i=0; $i <$count ; $i++) 
                                            { 
                                            $fetch=mysqli_fetch_array($query);
                                            $SID = $fetch['StaffID'];
                                            $UN = $fetch['StaffName'];

                                            echo "<option value='$SID'>$UN</option>";;

                                            }


?>
                                            
                                        </select><br>
                                        
                                    </div>
                                </div>

        
        

        <input type="hidden" name="txtdelicode" value="<?php echo $data['DeliveryCode'] ?>">
                        <?php 

                        if ($data['DeliveryStatus']=="Pending") 
                        {
                            echo "<input class='btnconfirm' type='Submit' name='btnconfirm' value='Confirm'>";
                        }
                        else
                        {
                            echo "<input class='btnconfirm' type='Submit' name='btnconfirm' value='Confirm' disabled>"; 
                        }

                         ?>
    </form>
    </div>
    </div>
    </div>
 </body>
 </html>