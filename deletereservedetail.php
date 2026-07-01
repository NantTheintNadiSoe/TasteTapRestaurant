<?php 

include('connect.php');

$reservecode=$_GET['reservecode'];
$tableid=$_GET['tableid'];
$delete="DELETE FROM tables t, reservationdetail rd,reservations r 
WHERE r.ReservationCode=rd.ReservationCode 
AND t.TableID=rd.TableID 
AND rd.ReservationCode='$reservecode'
AND rd.TableID='$tableid'";

$query=mysqli_query($connect,$delete);

if ($query)
   {
	echo "<script>window.alert('Reservation Details Successfully delete')</script>";
	echo "<script>window.location='customerlisting.php'</script>";
   }
  else
  {
  	echo "<p>Something Went wrong in Reservvation Delete</p>";
  }


 ?>