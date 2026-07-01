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
<h3 class="list-header1">Staff Listing</h3>
 <table border="1" class="membertable">
    <tr>
      <th>StaffID</th>
      <th>StaffName</th>     
      <th>UserName</th>
      <th>Email</th>
      <th>PhoneNumber</th>
      <th>Address</th>  
      <!-- <th>Position</th>   -->
      <th>Salary</th>
      <th>Action</th>
    </tr>

    <?php 

    $staffselect="SELECT * FROM staff";
    $result=mysqli_query($connect,$staffselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $SID=$array['StaffID'];
      $Sname=$array['StaffName'];
      $Uname=$array['UserName'];
      $email=$array['Email'];
      $ph=$array['PhoneNumber'];
      $address=$array['Address'];
      // $position=$array['Position'];
      $salary=$array['Salary'];
      

      echo "<tr>";

      echo "<td>$SID</td>";
      
      echo "<td>$Sname</td>";
      echo "<td>$Uname</td>";
      echo "<td>$email</td>";
      echo "<td>$ph</td>";
      echo "<td>$address</td>";
      // echo "<td>$position</td>";
      echo "<td>$salary</td>";
      echo "<td>

      <a href='updatestaff.php?SID=$SID'>Edit</a>|
      <a href='deletestaff.php?SID=$SID'>Delete</a>|

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>
<h3 class="list-header1">Schedule Listing</h3>
 <table border="1" class="membertable">
    <tr>
      <th>ScheduleID</th>
      <th>ScheduleDate</th>     
      <th>ShiftType</th>
      <th>StartTime</th>
      <th>EndTime</th>
      <th>BreakTime</th>        
      <th>Action</th>
    </tr>

    <?php 

    $scheduleselect="SELECT * FROM schedule";
    $result=mysqli_query($connect,$scheduleselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $SDID=$array['ScheduleID'];
      $sdate=$array['ScheduleDate'];
      $stype=$array['ShiftType'];
      $stime=$array['StartTime'];
      $etime=$array['EndTime'];
      $btime=$array['BreakTime'];
      
      

      echo "<tr>";

      echo "<td>$SDID</td>";
      
      echo "<td>$sdate</td>";
      echo "<td>$stype</td>";
      echo "<td>$stime</td>";
      echo "<td>$etime</td>";
      echo "<td>$btime</td>";
      echo "<td>

      <a href='updatestaff.php?SDID=$SDID'>Edit</a>|
      <a href='deletestaff.php?SDID=$SDID'>Delete</a>|

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>

  <h3 class="list-header1">Township Listing</h3>
 <table border="1" class="membertable">
    <tr>
      <th>TownshipID</th>
      <th>TownshipName</th>     
      <th>City</th>
      <th>StreetAddress</th>
      <th>Action</th>
    </tr>

    <?php 

    $staffselect="SELECT * FROM township";
    $result=mysqli_query($connect,$staffselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $TID=$array['TownshipID'];
      $tname=$array['TownshipName'];
      $city=$array['City'];
      $address=$array['StreetAddress'];
     

      echo "<tr>";

      echo "<td>$TID</td>";
      
      echo "<td>$tname</td>";
      echo "<td>$city</td>";
      echo "<td>$address</td>";
      echo "<td>

      <a href='updatestaff.php?TID=$TID'>Edit</a>|
      <a href='deletestaff.php?TID=$TID'>Delete</a>|

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>

<h3 class="list-header1">Delivery Listing</h3>
 <table border="1" class="membertable">
    <tr>
      <th>DeliveryID</th>
      <th>DeliveryDate</th>     
      <th>DeliveryTime</th>
      <th>DeliveryAddress</th>
      <th>StreetAddress</th>
      <th>Action</th>
    </tr>

    <?php 

    $staffselect="SELECT * FROM township";
    $result=mysqli_query($connect,$staffselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $TID=$array['TownshipID'];
      $tname=$array['TownshipName'];
      $city=$array['City'];
      $address=$array['StreetAddress'];
     

      echo "<tr>";

      echo "<td>$TID</td>";
      
      echo "<td>$tname</td>";
      echo "<td>$city</td>";
      echo "<td>$address</td>";
      echo "<td>

      <a href='updatestaff.php?TID=$TID'>Edit</a>|
      <a href='deletestaff.php?TID=$TID'>Delete</a>|

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>
<h3 class="list-header1">Food Listing</h3>
 <table border="1" class="membertable">
    <tr>
      <th>FoodID</th>
      <th>FoodName</th>     
      <th>FoodImage</th>
      <th>Price</th>
      <th>Ingredient</th>
      <th>Calorie</th>  
      <th>Status</th>  
      <th>Action</th>
    </tr>

    <?php 

    $foodselect="SELECT * FROM food";
    $result=mysqli_query($connect,$foodselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $FID=$array['FoodID'];
      $fname=$array['FoodName'];
      $fimage=$array['FoodImage'];
      $price=$array['Price'];
      $ingredient=$array['Ingredient'];
      $calorie=$array['Calorie'];
      $status=$array['Status'];
      
      echo "<tr>";

      echo "<td>$FID</td>";
      
      echo "<td>$fname</td>";
      echo "<td>$Uname</td>";
      echo "<td>$price</td>";
      echo "<td>$ingredient</td>";
      echo "<td>$calorie</td>";
      echo "<td>$status</td>";
      echo "<td>

      <a href='updatefood.php?FID=$FID'>Edit</a>|
      <a href='deletefood.php?FID=$FID'>Delete</a>|

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>
</body>
</html>