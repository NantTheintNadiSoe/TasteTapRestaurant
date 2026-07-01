<?php 
include('connect.php');

if (isset($_GET['CID'])) 
{
	$CID=$_GET['CID'];

	$query="SELECT * FROM customer WHERE CustomerID='$CID'";
	$result=mysqli_query($connect,$query);
	$fetcharray=mysqli_fetch_array($result);

	$CustomerID=$fetcharray['CustomerID'];
	$CustomerName=$fetcharray['CustomerName'];
	$UserName=$fetcharray['UserName'];
	$Email=$fetcharray['Email'];
	$phoneno=$fetcharray['PhoneNumber'];
	$address=$fetcharray['Address'];
	
}

if (isset($_POST['btnupdate'])) 
{
	$txtcustomername=$_POST['txtcustomername'];
	$txtusername=$_POST['txtusername'];
	$txtemail=$_POST['txtemail'];
	$txtphoneno=$_POST['txtphonenumber'];
	$txtaddress=$_POST['txtaddress'];
	
	
	$txtCID=$_POST['txtCID'];

	$update ="UPDATE customer
			SET 
			CustomerName='$txtcustomername',
			UserName='$txtusername',
			Email='$txtemail',
			PhoneNumber='$txtphoneno',
			Address='$txtaddress',
			
			WHERE CustomerID='$txtCID'";

	$result=mysqli_query($connect,$update);
	if ($result) 
	{
		echo "<script>window.alert('Customer Successfully update')</script>";
		echo "<script>window.location='customerlisting.php'</script>";
	}
	else
	{
		echo "<p>Something Went wrong in customer update</p>";
	}
}

 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<title>Taste Tap Restaurant</title>
 </head>
 <body>
 	<form action="updatestaff.php" method="POST">
		<table border="1">

			<tr> 
				<th colspan="2"> 
					<h1>Customer Update Form</h1> 
				</th> </tr> 			
			<tr>				
				<td>Customer Name</td>
					
				<td>
					<input type="text" name="txtcustomername" required value="<?php echo $CustomerName; ?>">
				</td>
			</tr> 
			
			<tr>				
				<td>User Name</td>
					
				<td>
					<input type="text" name="txtusername" required value="<?php echo $UserName; ?>">
				</td>
			</tr> 

			<tr>
				<td>
					Email
				</td>
				<td>
					<input type="text" name="txtemail" required value="<?php echo $Email; ?>">
				</td>
			</tr>

			<tr>
				<td>
					Phone Number
				</td>
				<td>
					<input type="text" name="txtphonenumber" required value="<?php echo $phoneno; ?>">
				</td>
			</tr>

			

			<tr>
				<td>Address</td>
				<td>
					<input type="text" name="txtaddress" required value="<?php echo $address; ?>">
				</td>
			</tr>			
			 
			<input type="hidden" name="txtCID" value="<?php echo $CustomerID; ?>">
			<tr> 
				<td colspan="2"> 
					<input type="submit" name="btnupdate" value="Update">
				</td> 
			</tr> 			
			
		</table>
	</form>
 </body>
 </html>