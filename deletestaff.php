<?php 

include('connect.php');

$SID=$_GET['SID'];
$delete="DELETE FROM staff WHERE StaffID='$SID'";

$query=mysqli_query($connect,$delete);

if ($query)
   {
	echo "<script>window.alert('Staff Successfully delete')</script>";
	echo "<script>window.location='dashboard.php'</script>";
   }
  else
  {
  	echo "<p>Something Went wrong in Staff Delete</p>";
  }


 ?>