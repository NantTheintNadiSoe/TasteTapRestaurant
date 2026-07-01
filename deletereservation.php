<?php 

include('connect.php');

$rcode=$_GET['rcode'];
$delete="DELETE FROM reservations WHERE ReservationCode='$rcode'";

$query=mysqli_query($connect,$delete);

if ($query)
   {
	echo "<script>window.alert('Reservation Successfully delete')</script>";
	echo "<script>window.location='customerlisting.php'</script>";
   }
  else
  {
  	echo "<p>Something Went wrong in Reservvation Delete</p>";
  }


 ?>