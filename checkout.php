<?php 
session_start(); 
include('connect.php'); 
include('AutoIDFunction.php');
include('ShoppingCartFunction.php'); 
if (!isset($_SESSION['cid'])) 
{
    echo "<script>window.alert('Cannot Access Data Please Login!')</script>";
    echo "<script>window.location='customerlogin.php'</script>";
}
else if(isset($_POST['btnsave'])) 
{
    $txtOrderCode=$_POST['txtOrderCode'];
    $txtdelicode=$_POST['txtdelicode'];
    $txtOrderDate=$_POST['txtOrderDate'];
    $rdoPaymentType=$_POST['paymenttype'];
    $txtTotalQuantity=$_POST['txtTotalQuantity'];
    $txtTotalAmount=$_POST['txtTotalAmount'];   
    $txtTaxAmount=$_POST['txtTaxAmount'];
    $CustomerID=$_SESSION['cid'];
    $txtdelidate=$_POST['txtdelidate'];
    $txtdelitime=$_POST['txtdelitime'];
    $txtdeliaddress=$_POST['txtdeliaddress'];

    $Status="Pending";
    $DeliveryStatus="Pending";
    
    $Insert1="INSERT INTO `orders`
              (`OrderCode`, `OrderDate`, `CustomerID`, `DeliveryCode`,`PaymentType`,  `TotalQuantity`, `TotalAmount`,`TaxAmount`,`Status`) 
              VALUES
              ('$txtOrderCode','$txtOrderDate','$CustomerID','$txtdelicode','$rdoPaymentType','$txtTotalQuantity','$txtTotalAmount','$txtTaxAmount','$Status')
              ";
    $result=mysqli_query($connect,$Insert1);
    $InsertTempDelivery = "INSERT INTO `temp_delivery`
                           (`DeliveryCode`, `DeliveryDate`, `DeliveryTime`, `DeliveryAddress`,`DeliveryStatus`) 
                           VALUES
                           ('$txtdelicode', '$txtdelidate', '$txtdelitime', '$txtdeliaddress','$DeliveryStatus')";
    $resultTempDelivery = mysqli_query($connect, $InsertTempDelivery);

    $size=count($_SESSION['ShoppingCart_Function']);
    
    for ($x=0; $x<$size ; $x++) 
    { 
        $FoodID=$_SESSION['ShoppingCart_Function'][$x]['FoodID'];
        $Price=$_SESSION['ShoppingCart_Function'][$x]['Price'];
        $BuyQuantity=$_SESSION['ShoppingCart_Function'][$x]['Quantity'];

        $Insert2="INSERT INTO `orderdetails`
                  (`OrderCode`, `FoodID`, `Price`, `Quantity`) 
                  VALUES
                  ('$txtOrderCode','$FoodID','$Price','$BuyQuantity')
                 ";
        $result=mysqli_query($connect,$Insert2);

        //Run Update Statement for Product Table ???
    }

    if($result) 
    {
        unset($_SESSION['ShoppingCart_Function']);
        echo "<script>window.alert('Successfully Checkout.')</script>";
        echo "<script>window.location='index.php'</script>";
    }
    else
    {
        echo "<p>Something went wrong in Checkout Form : " . mysqli_error($connect) . "</p>";
    }         
    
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
    <div class="container-xxl bg-white p-0">
       

        <!-- Navbar & Hero Start -->
       <div class="container-xxl position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 px-lg-5 py-3 py-lg-0">
                <a href="" class="navbar-brand p-0">
                    <h1 class="text-primary m-0"><img class="Rlogo" src="photo/logo.png" alt="Logo"> TasteTap</h1>
                    
                </a>
               
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0 pe-4">
                        <a href="index.php" class="nav-item nav-link">Home</a>
                        <a href="about.php" class="nav-item nav-link">About</a>
                        <a href="menuview.php" class="nav-item nav-link">Menu</a>
                        <a href="reservation.php" class="nav-item nav-link">Reservation</a>
                        <a href="fooditem.php" class="nav-item nav-link">Food</a>
                        <a href="customerfeedback.php" class="nav-item nav-link">Feedback</a>
                        
                      <!--  <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu m-0">
                                <a href="reservation.php" class="dropdown-item active">Reservation</a>
                                <a href="food.php" class="dropdown-item">Food</a>
                                <a href="customerfeedback.php" class="dropdown-item">Feedback</a>
                                <a href="delivery.php" class="dropdown-item">Delivery</a>
                                <a class="dropdown-item" href="contact.php">Contact</a>
                            </div>
                        </div>  -->
                                          
                        
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown"><i class="fa-regular fa-user fa-lg"></i> Account</a>
                            <div class="dropdown-menu m-0">
                                <a href="customer.php" class="dropdown-item active">Sign Up</a>
                                <a href="CustomerLogin.php" class="dropdown-item">Login</a>
                                <a href="customerlogout.php" class="dropdown-item">Logout</a>
                                
                            </div>
                        </div>  
                        
                    </div>
                     <a href="checkout.php" class="btn btn-primary py-2 px-4">Order Food</a> 
                    <a class="nav-item nav-link" class="shopping-cart" href="cart.html"><i class="fas fa-shopping-cart"></i></a>
                        <a class="nav-item nav-link" class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
                </div>
            </nav>

      <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container text-center my5 pt-5 pb-4">
                    <h1 class="display-3 text-white mb-3 animated slideInDown">Order Form</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Pages</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">order</li>
                        </ol>
                    </nav>
                </div>
            </div> 
        </div> 
        <!-- Navbar & Hero End -->
<div class="container-xxl py-5">
            <div class="container">
                <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                    <h5 class="section-title ff-secondary text-center text-primary fw-normal">Order</h5>
                    <h1 class="mb-5">Order Form</h1>
                </div>
                <div class="row g-4 d-flex justify-content-center">                                                                             
                    <div class="col-6">
                        <div class="form">
                        <div class="wow fadeInUp" data-wow-delay="0.2s">

      <form action="checkout.php" method="POST">

 <div class="row g-3">
                                    <div class="col-md-6">
                                    <div class="form-floating">
                                       <input class="form-control" type="text" name="txtOrderCode" value="<?php echo AutoID('orders','OrderCode','Or-',6) ?>" readonly />
                                        <label for="name">Order Code</label>
                                    </div>
                                </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                             <input class="form-control" type="text" name="txtOrderDate" value="<?php echo date('Y-m-d') ?>" readonly />

                                            <label>OrderDate </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                             <input class="form-control" type="text" name="txtCustomerName" value="<?php echo $_SESSION['cname'] ?>" readonly />

                                            <label>Customer Name</label>
                                        </div>
                                    </div>
                                    
                                     <div class="col-md-6">
                                        <div class="form-floating">
                                            <input class="form-control" type="text" name="txtTotalQuantity" value="<?php echo CalculateTotalQuantity(); ?>" readonly /> 
                                            <label>TotalQuantity(pcs)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input class="form-control" type="text" name="txtTotalAmount" value="<?php echo CalculateTotalAmount() ?>" readonly /> 
                                            <label>TotalAmount (MMK)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                             <input class="form-control" type="text" name="txtTaxAmount" value="<?php echo CalculateTaxAmount(); ?>" readonly /> 
                                            <label>TaxAmount(5%)</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="form-floating">
                                             <option>Select Payment Type</option>
                                            <select class="form-control"  name="paymenttype" id="">
                                            <option value="COD">
                                                COD
                                            </option>
                                            <option value="Master">
                                                Master
                                            </option>
                                            <option value="VISA">
                                                VISA
                                            </option>
                                        </select>                                            
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    <div class="form-floating">
                                       <input class="form-control" type="text" name="txtdelicode" value="<?php echo AutoID('temp_delivery','DeliveryCode','Dl-',6) ?>" readonly />
                                        <label for="name">Delivery Code</label>
                                    </div>
                                </div>
                                     
                                      <div class="col-md-6">
                                        <div class="form-floating">
                                             <input type="date" class="form-control"  name="txtdelidate" value="<?php echo date('Y-m-d'); ?>" required>

                                            <label>Delivery Date</label>
                                        </div>
                                    </div>
                                     <div class="col-md-6">
                                        <div class="form-floating">
                                             <input class="form-control" type="time" name="txtdelitime" required placeholder="Enter Phone Number">

                                            <label>Delivery Time</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                             <input class="form-control" type="text" name="txtdeliaddress" required placeholder="Enter Phone Number">

                                            <label>Delivery Address</label>
                                        </div>
                                    </div>
    

 </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<br>
<table class="table table-bordered">
        <tr>
            <th>Food Image</th>
            <th>MenuType</th>
            <th>Food Name</th>
            <th>Price</th>
            <th>Discount(%)</th>
            <th>Rating</th>
            <th>Ingredient</th>
            <th>Calorie</th>
            <th>Description</th>
            
        </tr>

        <?php  
            $size = isset($_SESSION['ShoppingCart_Function']) ? count($_SESSION['ShoppingCart_Function']) : 0;

            for ($i=0; $i < $size; $i++) 
            { 
                $FID=$_SESSION['ShoppingCart_Function'][$i]['FoodID'];
                $MID=$_SESSION['ShoppingCart_Function'][$i]['MenuTypeName'];
                $FoodName=$_SESSION['ShoppingCart_Function'][$i]['FoodName'];
                $FoodImage=$_SESSION['ShoppingCart_Function'][$i]['FoodImage'];
                $price=$_SESSION['ShoppingCart_Function'][$i]['Price'] ;
                $discount=$_SESSION['ShoppingCart_Function'][$i]['Discount'] ;

                $Rating=$_SESSION['ShoppingCart_Function'][$i]['Rating'];
                $Ingredient=$_SESSION['ShoppingCart_Function'][$i]['Ingredient'];
                $Calorie=$_SESSION['ShoppingCart_Function'][$i]['Calorie'];
                $Description=$_SESSION['ShoppingCart_Function'][$i]['Description'];
            echo "<tr>
                <td><img src='$FoodImage' width='200px' height='200px'></td>
                <td> $MID</td>
                <td>$FoodName</td>
                <td>$price</td>
                <td>$discount</td>
                <td>$Rating</td>
                <td>$Ingredient</td>
                <td>$Calorie</td>
                <td>$Description</td>
               
            
                </tr>";

            }
        
        ?>
        
           
            <tr>
                <td colspan="9">
                    <input class="btn-checkout"  type="submit" value="Save" name="btnsave">
                </td>
            </tr>
        </tr>
    </table>
    </form>
  

        

        <!-- Footer Start -->
        <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Company</h4>
                        <a class="btn btn-link" href="index.php">Home</a>
                        <a class="btn btn-link" href="reservation.php">Reservation</a>
                        <a class="btn btn-link" href="menuview.php">Menu</a>
                        <a class="btn btn-link" href="foodview.php">Food Items</a>
                        <a class="btn btn-link" href="customerfeedback.php">Feedback</a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Contact</h4>
                        <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>No. 12, Pyay Road, Kamayut Township, Yangon</p>
                        <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>09973563738</p>
                        <p class="mb-2"><i class="fa fa-envelope me-3"></i>tastetap@gmail.com</p>
                        <div class="d-flex pt-2">
                            <a class="btn btn-outline-light btn-social" href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light btn-social" href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-social" href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a>
                            <a class="btn btn-outline-light btn-social" href="https://www.linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Opening</h4>
                        <h5 class="text-light fw-normal">Monday - Thursday</h5>
                        <p>06AM - 12PM</p>
                        <h5 class="text-light fw-normal">Saturday - Sunday</h5>
                        <p>06AM - 12PM</p>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Newsletter</h4>
                        <p>Signup to our newsletter for the latest updates and news.</p>
                        <div class="position-relative mx-auto" style="max-width: 400px;">
                            <input class="form-control border-primary w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                            <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="copyright">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                            &copy; <a class="border-bottom" href="#">Your Site Name</a>, All Right Reserved. 
                            
                            
                            Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a><br><br>
                            Distributed By <a class="border-bottom" href="https://themewagon.com" target="_blank">ThemeWagon</a>
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <div class="footer-menu">
                                <a href="">Home</a>
                                <a href="">Cookies</a>
                                <a href="">Help</a>
                                <a href="">FQAs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->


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
