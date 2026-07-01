<?php 

include('connect.php');

$FID=$_GET['FID'];
$delete="DELETE FROM food WHERE FoodID='$SID'";

$query=mysqli_query($connect,$delete);

if ($query)
   {
	echo "<script>window.alert('Food Successfully delete')</script>";
	echo "<script>window.location='stafflisting.php'</script>";
   }
  else
  {
  	echo "<p>Something Went wrong in Food Delete</p>";
  }


 ?>