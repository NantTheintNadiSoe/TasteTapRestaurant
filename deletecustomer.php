<?php 

include('connect.php');

$CID=$_GET['CID'];
$delete="DELETE FROM staff WHERE CustomerID='$CID'";

$query=mysqli_query($connect,$delete);

if ($query)
   {
	echo "<script>window.alert('Customer Successfully delete')</script>";
	echo "<script>window.location='customerlisting.php'</script>";
   }
  else
  {
  	echo "<p>Something Went wrong in Customer Delete</p>";
  }


 ?>