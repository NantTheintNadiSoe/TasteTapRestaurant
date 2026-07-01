<?php
include('connect.php');
session_start();
if (!isset($_SESSION['sid'])) 
{
    echo "<script>window.alert('Cannot Access Data Please Login!')</script>";
    echo "<script>window.location='stafflogin.php'</script>";
}
    

?>



 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Taste Tap Restaurant</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&family=Pacifico&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="ttstaff.css">

</head>

<body>
    <!-- <div class="container-xxl bg-white p-0"> -->
       

        <!-- Navbar & Hero Start -->
         <div class="container-xxl position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 px-lg-5 py-3 py-lg-0">
                <a href="" class="navbar-brand p-0">
                    <h1 class="text-primary m-0"><img class="Rlogo" src="photo/logo.png" alt="Logo"> TasteTap</h1>
                    
                </a>
            </nav>
               
               
        </div>  
    


        <!-- Navbar & Hero End -->


     

<!-- SIDEBAR -->
    <section id="sidebar">
        <div class="container-xxl position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 px-lg-5 py-3 py-lg-0">
                <a href="" class="navbar-brand p-0">
                    <h1 class="text-primary m-0"><img class="Rlogo" src="photo/logo.png" alt="Logo"> TasteTap</h1>
                    
                </a>
            </nav>
               
               
        </div> 
        <ul class="side-menu top">
            <li class="active">
                <a href="#">
                    <i class='bx bxs-dashboard' ></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-shopping-bag-alt' ></i>
                    <a class="text" href="index.php">Home</a>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-doughnut-chart' ></i>
                   <a class="text" href="menutype.php">Menu</a>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-message-dots' ></i>
                    <a href="food.php">Food</a>
                </a>
            </li>
            
            
             <li>
                <a href="#">
                    <i class='bx bxs-group' ></i>
                    <a href="Schedule.php">Schedule</a>
                </a>
            </li>
             <li>
                <a href="#">
                    <i class='bx bxs-group' ></i>
                    <a href="township.php">Township</a>
                </a>
            </li>
             <li>
                <a href="#">
                    <i class='bx bxs-group' ></i>
                    <a href="customerlisting.php">Customer Listing</a>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-group' ></i>
                    <a href="reservationreport.php">ReserveReport</a>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-group' ></i>
                    <a href="orderreport.php">OrderReport</a>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-group' ></i>
                    <a href="deliveryreport.php">DeliveryReport</a>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-group' ></i>
                    <a href="staff.php">SignUp</a>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-group' ></i>
                    <a href="stafflogin.php">Login</a>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-group' ></i>
                    <a href="logout.php">Logout</a>
                </a>
            </li>
        </ul>
        <!-- <ul class="side-menu">
            <li>
                <a href="#">
                    <i class='bx bxs-cog' ></i>
                    <span class="text">Settings</span>
                </a>
            </li>
            <li>
                <a href="#" class="logout">
                    <i class='bx bxs-log-out-circle' ></i>
                    <span class="text">Logout</span>
                </a>
            </li>
        </ul> -->
    </section>
    <!-- SIDEBAR -->

<!-- CONTENT -->
    <section id="content">
        <!-- NAVBAR -->
        <!-- <nav>
            <i class='bx bx-menu' ></i>
            <a href="#" class="nav-link">Categories</a>
            <form action="#">
                <div class="form-input">
                    <input type="search" placeholder="Search...">
                    <button type="submit" class="search-btn"><i class='bx bx-search' ></i></button>
                </div>
            </form>
            <input type="checkbox" id="switch-mode" hidden>
            <label for="switch-mode" class="switch-mode"></label>
            <a href="#" class="notification">
                <i class='bx bxs-bell' ></i>
                <span class="num">8</span>
            </a>
            <a href="#" class="profile">
                <img src="img/people.png">
            </a>
        </nav> -->
        <!-- NAVBAR -->

        <!-- MAIN -->
        <main>
            <div class="head-title">
                <div class="left">
                    <h1>Dashboard</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="#">Dashboard</a>
                        </li>
                        <li><i class='bx bx-chevron-right' ></i></li>
                        <li>
                            <a class="active" href="index.php">Home</a>
                        </li>
                    </ul>
                </div>
                
            </div>

           
            <div class="table-data">
                <div class="order">
                    <div class="head">
                        <h3>Staff Listing</h3>
                        <i class='bx bx-search' ></i>
                        <i class='bx bx-filter' ></i>
                    </div>
                   
             <table  class="table table-bordered" class="membertable">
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
                </div>
               
            </div>
<div class="table-data">
                <div class="order">
                    <div class="head">
                        <h3>Schedule Listing</h3>
                        <i class='bx bx-search' ></i>
                        <i class='bx bx-filter' ></i>
                    </div>
                   
             <table class="table table-bordered" class="membertable">
    <tr>
      <th>ScheduleCode</th>
      <th>ScheduleDate</th>     
      <th>ShiftType</th>
      <th>StartTime</th>
      <th>EndTime</th>
      <th>BreakTime</th>        
     
    </tr>

    <?php 

    $scheduleselect="SELECT * FROM schedule";
    $result=mysqli_query($connect,$scheduleselect);
    $count=mysqli_num_rows($result);

    for ($i=0; $i <$count ; $i++) 
    { 
      $array=mysqli_fetch_array($result);
      $SDID=$array['ScheduleCode'];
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

     
      

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>
                </div>
               
            </div>


     <div class="table-data">
                <div class="order">
                    <div class="head">
                        <h3>Township Listing</h3>
                        <i class='bx bx-search' ></i>
                        <i class='bx bx-filter' ></i>
                    </div>
                   
    <table class="table table-bordered" class="membertable">
    <tr>
      <th>TownshipID</th>
      <th>TownshipName</th>     
      <th>City</th>
      <th>StreetAddress</th>
     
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

      

      </td>";


      echo "</tr>";
    }



     ?>
    
  </table>
        </div>
               
    </div>


    <div class="table-data">
                <div class="order">
                    <div class="head">
                        <h3>Food Listing</h3>
                        <i class='bx bx-search' ></i>
                        <i class='bx bx-filter' ></i>
                    </div>
                   
           <table class="table table-bordered" class="membertable">
    <tr>
      <th>FoodID</th>
      <th>FoodName</th>     
      <th>FoodImage</th>
      <th>Price</th>
      <th>Quantity</th>
      <th>Discount(%)/th>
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
      $quantity=$array['Quantity'];
      $discount=$array['Discount'];
      $ingredient=$array['Ingredient'];
      $calorie=$array['Calorie'];
      $status=$array['Status'];
      
      echo "<tr>";

      echo "<td>$FID</td>";
      
      echo "<td>$fname</td>";
      echo "<td>$Uname</td>";
      echo "<td>$price</td>";
      echo "<td>$quantity</td>";
      echo "<td>$discount</td>";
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
        </div>
               
    </div>


        </main>
        <!-- MAIN -->
    </section>
    <!-- CONTENT -->
    

    <script src="script.js"></script>
        


        <!-- Back to Top -->
        <!-- <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a> -->
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
