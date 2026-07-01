<?php 

session_start();
include('connect.php');

if (isset($_GET['orcode'])) 
{
	$orcode=$_GET['orcode'];
	$query1="SELECT o.*,c.CustomerID,c.CustomerName 
			FROM orders o,customer c 
			WHERE o.OrderCode='$orcode' 
			AND o.CustomerID=c.CustomerID";
	$result1=mysqli_query($connect,$query1);
	$data=mysqli_fetch_array($result1);




}
if (isset($_POST['btnconfirm'])) 
{
	$txtorcode=$_POST['txtorcode'];
	$query="SELECT * FROM orders WHERE OrderCode='txtorcode'";
	$select=mysqli_query($connect,$query);
	$updatestatus="UPDATE orders
					set Status='Confirmed'
					WHERE OrderCode='$txtorcode'";
	$ret=mysqli_query($connect,$updatestatus);
	if ($ret) 
	{
		echo "<script>window.alert('OrderStatus Confirmed')</Script>";
		echo "<script>window.location='Memberlist.php'</Script>";
	}
	else
	{
		echo "<p>error in booking</p>";
	}
}

 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<title></title>
 </head>
 <body>
 	<form action="PrintVouncher.php" method="POST">
 		<fieldset>
 			<legend>Order Vouncher for : <?php echo $data['OrderCode']; ?></legend>

 			<table align="center">
 				<tr>
 					<td>
 						<table align="center" border="1" width="100%">

 							<tr>
 								
 								<td>OrderCode:
 									<b><?php echo $data['OrderCode'] ?></b>
 								</td>
 							</tr>
 							<tr>
 								
 								<td>PrintOutDate:
 									<b><?php echo date('Y-M-d') ?></b>
 								</td>
 							</tr>

 							<tr>
 								
 								<td>OrderDate:
 									<b><?php echo $data['OrderDate'] ?></b>
 								</td>
 							</tr>

 							<tr>
 								
 								<td>CustomerName:
 									<b><?php echo $data['CustomerName'] ?></b>
 								</td>
 							</tr>

 							<tr>
 								
 								<td>Status:
 									<b><?php echo $data['Status'] ?></b>
 								</td>
 							</tr>

 							<tr>
 								
 								<td>PaymentType:
 									<b><?php echo $data['PaymentType'] ?></b>
 								</td>
 							</tr>
 							<tr>
 								
 								<td>TotalAmount:
 									<b><?php echo $data['TotalAmount'] ?></b>
 								</td>
 							</tr>

 							<tr>
 								
 								<td>TotalQuantity:
 									<b><?php echo $data['TotalQuantity'] ?></b>
 								</td>
 							</tr>
 							<tr>
 								
 								<td>TaxAmount:
 									<b><?php echo $data['TaxAmount'] ?></b>
 								</td>
 							</tr>
 						</table>


 					</td>
 				</tr>


 				<tr>
 					<td align="Right" colspan="6">
 						
 						<input type="hidden" name="txtorcode" value="<?php echo $data['OrderCode'] ?>">
 						<?php 

 						if ($data['Status']=="Pending") 
 						{
 							echo "<input type='Submit' name='btnconfirm' value='Confirm'>";
 						}
 						else
 						{
 							echo "<input type='Submit' name='btnconfirm' value='Confirm' disabled>"; 
 						}

 						 ?>
 						
 					</td>
 				</tr>
 				
 			</table>
 			<a href="http://www.printfriendly.com" style="color:#6D9F00;text-decoration:none;" class="printfriendly" onClick="window.print();return false;" title="Printer Friendly and PDF"><img style="border:none;-webkit-box-shadow:none;box-shadow:none;" src="http://cdn.printfriendly.com/button-print-grnw20.png" alt="Print Friendly and PDF" /></a>

 		</fieldset>

 		


 	</form>
 </body>
 </html>