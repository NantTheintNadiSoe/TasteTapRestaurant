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
 <table border="1" class="membertable">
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

    $customerselect="SELECT * FROM customer";
    $result=mysqli_query($connect,$customerselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $CID=$array['CustomerID'];
      $Cname=$array['CustomerName'];
      $Uname=$array['UserName'];
      $email=$array['Email'];
      $ph=$array['PhoneNumber'];
      $address=$array['Address'];
      

      echo "<tr>";

      echo "<td>$CID</td>";
      
      echo "<td>$Cname</td>";
      echo "<td>$Uname</td>";
      echo "<td>$email</td>";
      echo "<td>$ph</td>";
      echo "<td>$address</td>";
      echo "<td>

      <a href='updatecustomer.php?CID=$CID'>Edit</a>|
      <a href='deletecustomer.php?CID=$CID'>Delete</a>|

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
      <th>Name</th>
      <th>Email</th>
      <th>PhoneNumber</th>
      <th>NumberOfGuest</th>        
      <th>SpecialRequests</th>
      <th>Fees</th>
      <th>Prepaid</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php 

    $reserveselect="SELECT * FROM reservations";
    $result=mysqli_query($connect,$reserveselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $rcode=$array['ReservationCode'];
      $rdate=$array['ReservationDate'];
      $name=$array['Name'];
      $email=$array['Email'];
      $phone=$array['PhoneNumber'];
      $guest=$array['NumberOfGuests'];
      $request=$array['SpecialRequests'];
      $fees=$array['Fees'];
      $prepaid=$array['Prepaid'];
      $status=$array['Status'];


      
      

      echo "<tr>";

      echo "<td> $rcode</td>";
      
      echo "<td>$rdate</td>";
      echo "<td>$name</td>";
      echo "<td>$email</td>";
      echo "<td>$phone</td>";
      echo "<td>$guest</td>";
      echo "<td>$request</td>";
      echo "<td>$fees</td>";
      echo "<td>$prepaid</td>";
       echo "<td>$status</td>";
      echo "<td>

     
      <a href='deletereservation.php?rcode=$rcode'>Delete</a>

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>

  <h3 class="list-header1">Table Listing</h3>
 <table border="1" class="membertable">
    <tr>
      <th>TableID</th>
      <th>TableNumber</th>     
      <th>Capacity</th>
      <th>Location</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php 

    $tableselect="SELECT * FROM tables";
    $result=mysqli_query($connect,$tableselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $TID=$array['TableID'];
      $tnumber=$array['TableNumber'];
      $capacity=$array['Capacity'];
      $location=$array['Location'];
      $status=$array['Status'];
     

      echo "<tr>";

      echo "<td>$TID</td>";
      
      echo "<td>$tnumber</td>";
      echo "<td>$capacity</td>";
      echo "<td>$location</td>";
       echo "<td>$status</td>";
      echo "<td>

      
      <a href='deletetable.php?TID=$TID'>Delete</a>

      </td>";


      echo "</tr>";
    }

     ?>
    
  </table>

<h3 class="list-header1">Reservation Details Listing</h3>
 <table border="1" class="membertable">
    <tr>
      <th>ReservationCode</th>
      <th>TableID</th>     
      <th>Prepaid</th>
      <th>PaymentMethod</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php 

    $reservedetail="SELECT * FROM reservationdetail";
    $result=mysqli_query($connect,$reservedetail);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $reservecode=$array['ReservationCode'];
      $tableid=$array['TableID'];
      $prepaid=$array['Prepaid'];
      $payment=$array['PaymentMethod'];
      $status=$array['Status'];
     

      echo "<tr>";

      echo "<td>$reservecode</td>";
      
      echo "<td>$tableid</td>";
      echo "<td>$prepaid</td>";
      echo "<td>$payment</td>";
      echo "<td>$status</td>";
      echo "<td>

     
      <a href='deletereservedetail.php?reservecode=$reservecode'>Delete</a>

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
      


      echo "</tr>";
    }



     ?>
    
  </table>

     <h3 class="list-header1">Delivery Listing</h3>
 <table border="1" class="membertable">
    <tr>
      <th>DeliveryCode</th>
      <th>DeliveryDate</th>     
      <th>DeliveryTime</th>
      <th>DeliveryAddress</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php 

    $delivery="SELECT * FROM temp_delivery";
    $result=mysqli_query($connect,$delivery);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $delicode=$array['DeliveryCode'];
      $delidate=$array['DeliveryDate'];
      $delitime=$array['DeliveryTime'];
      $address=$array['DeliveryAddress'];
      $status=$array['DeliveryStatus'];
     

      echo "<tr>";

      echo "<td>$delicode</td>";
      
      echo "<td>$delidate</td>";
      echo "<td>$delitime</td>";
      echo "<td>$address</td>";
      echo "<td>$status</td>";
      echo "<td>

      <a href='deliveryconfirm.php?delicode=$delicode'>Confirm</a>|
      <a href='deletereservedetail.php?delicode=$delicode'>Delete</a>|

      </td>";


      echo "</tr>";
    }



     ?>
    
</body>
</html>