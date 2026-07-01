<?php 

include('connect.php');

$TID=$_GET['TID'];
$delete="DELETE FROM tables WHERE TableID='$TID'";

$query=mysqli_query($connect,$delete);

if ($query)
   {
	echo "<script>window.alert('Table Successfully delete')</script>";
	echo "<script>window.location='customerlisting.php'</script>";
   }
  else
  {
  	echo "<p>Something Went wrong in Table Delete</p>";
  }


 ?>