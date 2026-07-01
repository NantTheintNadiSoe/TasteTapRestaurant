<?php 
include('connect.php');

if (isset($_GET['FID'])) 
{
    $FID = $_GET['FID'];
    $select = "SELECT * FROM food f, menutype mt 
               WHERE f.MenuID = mt.MenuID
               AND FoodID = '$FID'";
    $query = mysqli_query($connect, $select);
    $fetcharray = mysqli_fetch_array($query);
    
    $FoodID = $fetcharray['FoodID'];
    $fname = $fetcharray['FoodName'];          
    $price = $fetcharray['Price'];
    $quantity = $fetcharray['Quantity'];
    $discount = $fetcharray['Discount'];
    $ingredient = $fetcharray['Ingredient'];
    $calorie = $fetcharray['Calorie'];
    $status = $fetcharray['Status'];    
}

if (isset($_POST['btnupdate'])) 
{
    $txtfoodname = $_POST['txtfoodname'];
    $txtprice = $_POST['txtprice'];
    $txtquantity = $_POST['txtquantity'];
    $txtdiscount = $_POST['txtdiscount'];
    $txtingredient = $_POST['txtingredient'];
    $txtcalorie = $_POST['txtcalorie'];
    $txtstatus = $_POST['txtstatus'];
    
    $txtFID = $_POST['txtFID'];

    $update = "UPDATE food
               SET 
               FoodName = '$txtfoodname',
               Price = '$txtprice',
               Quantity = '$txtquantity',
               Discount = '$txtdiscount',
               Ingredient = '$txtingredient',
               Calorie = '$txtcalorie',
               Status = '$txtstatus'
               WHERE FoodID = '$txtFID'";

    $result = mysqli_query($connect, $update);
    if ($result) 
    {
        echo "<script>window.alert('Food Successfully Updated')</script>";
        echo "<script>window.location='dashboard.php'</script>";
    }
    else
    {
        echo "<p>Something went wrong in food update</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Food Update Form</title>
</head>
<body>
    <form class="form" action="updatefood.php" method="POST" enctype="multipart/form-data">
        <table border="1">
            <tr> 
                <th colspan="2"> 
                    <h1>Food Update Form</h1> 
                </th> 
            </tr>
            <tr>                
                <td>Food Name</td>
                <td>
                    <input type="text" name="txtfoodname" required value="<?php echo $fname; ?>">
                </td>
            </tr> 
            <tr>                
                <td>Price</td>
                <td>
                    <input type="text" name="txtprice" required value="<?php echo $price; ?>">
                </td>
            </tr> 
            <tr>
                <td>Quantity</td>
                <td>
                    <input type="text" name="txtquantity" required value="<?php echo $quantity; ?>">
                </td>
            </tr>
            <tr>
                <td>Discount</td>
                <td>
                    <input type="text" name="txtdiscount" required value="<?php echo $discount; ?>">
                </td>
            </tr>
            <tr>
                <td>Ingredient</td>
                <td>
                    <input type="text" name="txtingredient" required value="<?php echo $ingredient; ?>">
                </td>
            </tr>           
            <tr>                
                <td>Calorie</td> 
                <td>
                    <input type="text" name="txtcalorie" required value="<?php echo $calorie; ?>">
                </td>
            </tr> 
            <tr>                
                <td>Status</td> 
                <td>
                    <input type="text" name="txtstatus" required value="<?php echo $status; ?>">
                </td>
            </tr> 
            <input type="hidden" name="txtFID" value="<?php echo $FoodID; ?>">
            <tr> 
                <td colspan="2"> 
                    <input type="submit" name="btnupdate" value="Update">
                </td> 
            </tr>           
        </table>
    </form>
</body>
</html>
