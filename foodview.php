<?php 
include('connect.php');
session_start();
if (isset($_GET['FID'])) 
{
    $FID=$_GET['FID'];

    $query="SELECT * FROM food f, menutype mt
    WHERE f.MenuID=mt.MenuID
    And FoodID='$FID'";


    $query2=mysqli_query($connect,$query);
    $data=mysqli_fetch_array($query2);
    $FID = $data['FoodID'];
    $menuID = $data['MenuTypeName'];
  $fname = $data['FoodName'];
  $fimg = $data['FoodImage'];
  $price = $data['Price'];
  $discount=$data['Discount'];
  $rate = $data['Rating'];
  $ingredient = $data['Ingredient'];
  $calorie = $data['Calorie'];
  $des = $data['Description'];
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
                    <h1 class="display-3 text-white mb-3 animated slideInDown">Food Items</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Pages</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">fooditem</li>
                        </ol>
                    </nav>
                </div>
            </div> 
        </div> 
        <!-- Navbar & Hero End -->

        <!--display menu type -->
        <?php 
        if (isset($_GET['MenuID'])) {
            $menuID = $_GET['MenuID'];
            $query = "SELECT mt.MenuTypeName FROM menutype mt WHERE mt.MenuID = '$menuID'";
            $result = mysqli_query($connect, $query);
            $menuType = mysqli_fetch_assoc($result)['MenuTypeName'];
        } else {
            $menuType = "All";
        }
        ?>
        <h2 class="list-header"><?php echo $menuType; ?> Menus</h2>

        <section class="items">
        
        <?php 
    if (isset($_GET['MenuID'])) {
        $menuID = $_GET['MenuID'];
        $query = "SELECT * FROM food WHERE MenuID = '$menuID'";
    } else {
        $query = "SELECT * FROM food";
    }

    $query2 = mysqli_query($connect, $query);
    $count = mysqli_num_rows($query2);
    if ($count == 0) {
        echo "<p>No Food Found</p>";
    } else {
        for ($i = 0; $i < $count; $i += 4) { // row
            $query3 = "SELECT * FROM food WHERE MenuID = '$menuID' ORDER BY FoodID LIMIT $i,4";
            $ret1 = mysqli_query($connect, $query3);
            $count1 = mysqli_num_rows($ret1);

            for ($j = 0; $j < $count1; $j++) { // column
                $data = mysqli_fetch_array($ret1);

                $FID = $data['FoodID'];
                $fname = $data['FoodName'];
                $MID = $data['MenuID'];

                $fimg = $data['FoodImage'];
                $price = $data['Price'];
                $discount = $data['Discount'];
                $rate = $data['Rating'];
                ?>

                    

                    <div class="item">
                         
                        <img class="food-img" src="<?php echo $fimg; ?>" width="300px" height="200px">                   
<br>
                        
                        <b><?php echo $fname; ?></b> <br>
                        
                        <b><?php echo $price; ?> MMK</b><br>
                        
                        
                 <div class="rating1">
                    <?php 
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= $rate) {
                            echo "<i class='fa-solid fa-star filled'></i>";
                        } else {
                            echo "<i class='fa-solid fa-star'></i>";
                        }
                    }
                    ?>
                </div>
                 

                    
                                                                        
                        <br>

                    <a class="seemore" href="Fooddetails.php?FID=<?php echo $FID;?>">SeeMore>></a> 
                        
                    </div>

                
                    <?php 
                }
                
            }
        }
 ?>
    </section>   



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
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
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
