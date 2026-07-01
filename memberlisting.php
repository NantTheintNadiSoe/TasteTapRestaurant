<?php 
include('connect.php');
 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<h3 class="list-header1">Customer Listing</h3>
 <table class="table table-bordered" class="membertable">
    <tr>
      <th>CustomerID</th>
      <th>CustomerName</th>     
      <th>UserName</th>
      <th>Email</th>
      <th>PhoneNumber</th>
      <th>Address</th>  
      <th>Action</th>
    </tr>

    <?php 

    $staffselect="SELECT * FROM customer";
    $result=mysqli_query($connect,$staffselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $CID=$array['CustomerID'];
      $Sname=$array['CustomerName'];
      $Uname=$array['UserName'];
      $email=$array['Email'];
      $ph=$array['PhoneNumber'];
      $address=$array['Address'];
      
      

      echo "<tr>";

      echo "<td>$CID</td>";
      
      echo "<td>$Sname</td>";
      echo "<td>$Uname</td>";
      echo "<td>$email</td>";
      echo "<td>$ph</td>";
      echo "<td>$address</td>";
      
      echo "<td>

      <a href='updatestaff.php?CID=$CID'>Edit</a>|
      <a href='deletestaff.php?CID=$CID'>Delete</a>|

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>
<h3 class="list-header1">Reservation Listing</h3>
 <table border="1" class="membertable">
    <tr>
      <th>ReservationCode</th>
      <th>ReservationDate</th>     
      <th>Hour</th>
      <th>NumberOfGuest</th>
      <th>Special Requests</th>
      <th>Prepaid</th>  
      <th>Status</th>        
      <th>Action</th>
    </tr>

    <?php 

    $scheduleselect="SELECT * FROM reservations";
    $result=mysqli_query($connect,$scheduleselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $rcode=$array['ReservationCode'];
      $rdate=$array['ReservationDate'];
      $hour=$array['Hour'];
      $guest=$array['NumberOfGuests'];
      $request=$array['SpecialRequests'];
      $prepaid=$array['Prepaid'];
      $status=$array['Status'];
      
      

      echo "<tr>";

      echo "<td>$rcode</td>";
      
      echo "<td>$rdate</td>";
      echo "<td>$hour</td>";
      echo "<td>$guest</td>";
      echo "<td>$request</td>";
      echo "<td>$prepaid</td>";
       echo "<td>$status</td>";
      echo "<td>

      <a href='updatestaff.php?rcode=$rcode'>Edit</a>|
      <a href='deletestaff.php?rcode=$rcode'>Delete</a>|

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>

  <h3 class="list-header1">Order Listing</h3>
 <table border="1" class="membertable">
    <tr>
      <th>OrderCode</th>
      <th>OrderDate</th>     
    <th>CustomerName</th>   
      <th>TotalQuantity</th>
      <th>TotalAmount</th>
      <th>TaxAmount</th>
      <th>PaymentType</th>
    </tr>

    <?php 

    $staffselect="SELECT o.*,c.CustomerID,c.CustomerName,f.FoodID
    FROM orders o, customer c,food f,orderdetails od   
    WHERE c.CustomerID=o.CustomerID
    AND o.OrderCode=od.OrderCode
    AND od.FoodID=f.FoodID
    ";

    $result=mysqli_query($connect,$staffselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $orcode=$array['OrderCode'];
      $odate=$array['OrderDate'];
      $cname=$array['CustomerName'];
      $quantity=$array['TotalQuantity'];
      $amount=$array['TotalAmount'];
      $tax=$array['TaxAmount'];
      $payment=$array['PaymentType'];
     

      echo "<tr>";

      echo "<td>$orcode</td>";
      echo "<td>$odate</td>";
       echo "<td>$cname</td>";
      echo "<td>$quantity</td>";
      echo "<td>$amount</td>";
      echo "<td>$tax</td>";
      echo "<td>$payment</td>";
      echo "<td>

      <a href='orderconfirm.php?orcode=$orcode'>Confirm</a>|
      <a href='deletestaff.php?orcode=$orcode'>Cancel</a>|

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>

<h3 class="list-header1">Feedback Listing</h3>
 <table border="1" class="membertable">
    <tr>
      <th>FeedbackID</th>
      <th>FeedbackDate</th>     
      <th>Feedback</th>
      <th>Rating</th>
      <th>Action</th>
    </tr>

    <?php 

    $staffselect="SELECT * FROM feedback";
    $result=mysqli_query($connect,$staffselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $FBID=$array['FeedbackID'];
      $fdate=$array['FeedbackDate'];
      $feedback=$array['Feedback'];
      $rating=$array['Rating'];
     

      echo "<tr>";

      echo "<td>$FBID</td>";
      
      echo "<td>$fdate</td>";
      echo "<td>$feedback</td>";
      echo "<td>$rating</td>";
      echo "<td>

      <a href='updatestaff.php?FBID=$FBID'>Edit</a>|
      <a href='deletestaff.php?FBID=$FBID'>Delete</a>|

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>

</body>
</html>