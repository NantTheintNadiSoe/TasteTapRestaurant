<?php 
include('connect.php');

if (isset($_GET['SID'])) 
{
	$SID=$_GET['SID'];

	$query="SELECT * FROM staff WHERE StaffID='$SID'";
	$result=mysqli_query($connect,$query);
	$fetcharray=mysqli_fetch_array($result);

	$StaffID=$fetcharray['StaffID'];
	$StaffName=$fetcharray['StaffName'];
	$UserName=$fetcharray['UserName'];
	$Email=$fetcharray['Email'];
	$phoneno=$fetcharray['PhoneNumber'];
	$address=$fetcharray['Address'];
	$position=$fetcharray['Position'];
	$salary=$fetcharray['Salary'];


}

if (isset($_POST['btnupdate'])) 
{
	$txtstaffname=$_POST['txtstaffname'];
	$txtusername=$_POST['txtusername'];
	$txtemail=$_POST['txtemail'];
	$txtphoneno=$_POST['txtphonenumber'];
	$txtaddress=$_POST['txtaddress'];
	$txtsalary=$_POST['txtsalary'];

	
	$txtSID=$_POST['txtSID'];

	$update ="UPDATE staff
			SET 
			StaffName='$txtstaffname',
			UserName='$txtusername',
			Email='$txtemail',
			PhoneNumber='$txtphoneno',
			Address='$txtaddress',
			Salary='$txtsalary'
			WHERE StaffID='$txtSID'";

	$result=mysqli_query($connect,$update);
	if ($result) 
	{
		echo "<script>window.alert('Staff Successfully update')</script>";
		echo "<script>window.location='dashboard.php'</script>";
	}
	else
	{
		echo "<p>Something Went wrong in staff update</p>";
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
					<h1>Staff Update Form</h1> 
				</th> </tr> 			
			<tr>				
				<td>Staff Name</td>
					
				<td>
					<input type="text" name="txtstaffname" required value="<?php echo $StaffName; ?>">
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
						

			<tr>				
				<td>Salary</td>
					
				<td>
					<input type="text" name="txtsalary" required value="<?php echo $salary; ?>">
				</td>
			</tr> 
			 
			<input type="hidden" name="txtSID" value="<?php echo $StaffID; ?>">
			<tr> 
				<td colspan="2"> 
					<input type="submit" name="btnupdate" value="Update">
				</td> 
			</tr> 			
			
		</table>
	</form>
 </body>
 </html>