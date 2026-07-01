<?php 
session_start();
include('connect.php');

if (isset($_GET['orcode'])) 
{
    $orcode = $_GET['orcode'];
    $query1 = "SELECT o.*, c.CustomerID, c.CustomerName, f.FoodID
               FROM orders o
               JOIN customer c ON o.CustomerID = c.CustomerID
               JOIN orderdetails od ON o.OrderCode = od.OrderCode
               JOIN food f ON od.FoodID = f.FoodID
               WHERE o.OrderCode = '$orcode'";
   
    $result1 = mysqli_query($connect, $query1);
    if ($result1) {
        $data = mysqli_fetch_array($result1);
    } else {
        echo "Error: " . mysqli_error($connect);
    }
}

if (isset($_POST['btnconfirm'])) 
{
    $txtordcode = $_POST['txtordcode'];
    $query = "SELECT * FROM orders WHERE OrderCode = '$txtordcode'";
    $select = mysqli_query($connect, $query);
    if ($select) {
        $updatestatus = "UPDATE orders
                         SET Status = 'Confirmed'
                         WHERE OrderCode = '$txtordcode'";
        $ret = mysqli_query($connect, $updatestatus);
        if ($ret) 
        {
            echo "<script>window.alert('Order Status Confirmed')</script>";
            echo "<script>window.location='customerlisting.php'</script>";
        }
        else
        {
            echo "<p>Error in updating order status: " . mysqli_error($connect) . "</p>";
        }
    } else {
        echo "<p>Error in fetching order: " . mysqli_error($connect) . "</p>";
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
        <?php if (isset($data)): ?>
            <form action="orderconfirm.php" method="POST">
                <label>OrderCode:</label>
                <input type="text" name="ordercode" value="<?php echo $data['OrderCode'] ?>" readonly><br>

                <label>OrderDate:</label>
                <input type="text" name="orderdate" value="<?php echo $data['OrderDate'] ?>" readonly><br>

                <label>CustomerName:</label>
                <input type="text" name="customername" value="<?php echo $data['CustomerName'] ?>" readonly><br>

                <label>PaymentType:</label>
                <input type="text" name="paymenttype" value="<?php echo $data['PaymentType'] ?>" readonly><br>

                <label>TotalQuantity:</label>
                <input type="text" name="totalquantity" value="<?php echo $data['TotalQuantity'] ?>" readonly><br>

                <label>TotalAmount:</label>
                <input type="text" name="totalamount" value="<?php echo $data['TotalAmount'] ?>" readonly><br>

                <label>TaxAmount:</label>
                <input type="text" name="taxamount" value="<?php echo $data['TaxAmount'] ?>" readonly><br>

                <label>Status:</label>
                <input type="text" name="status" value="<?php echo $data['Status'] ?>" readonly><br>
                
                <input type="hidden" name="txtordcode" value="<?php echo $data['OrderCode'] ?>">
                
                <?php 
                if ($data['Status'] == "Pending") 
                {
                    echo "<input class='btnconfirm' type='submit' name='btnconfirm' value='Confirm'>";
                }
                else
                {
                    echo "<input class='btnconfirm' type='submit' name='btnconfirm' value='Confirm' disabled>"; 
                }
                ?>
            </form>
        <?php else: ?>
            <p>No order found with the provided code.</p>
        <?php endif; ?>
    </div>
</div>
<a href="#" style="color:#6D9F00;text-decoration:none;" onClick="window.print();return false;" title="Printer Friendly and PDF">
    <img style="border:none;-webkit-box-shadow:none;box-shadow:none;" src="http://cdn.printfriendly.com/button-print-grnw20.png" alt="Print Friendly and PDF" />
</a>
</body>
</html>
