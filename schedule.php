<?php 
include('connect.php');
include('AutoIDFunction.php');
include('schedulefunction.php');
if (isset($_POST['btsumbit'])) 
{
    $schedulecode = $_POST['txtschedulecode'];
    $scheduledate=$_POST['txtscheduledate'];
    $staffID = $_POST['cbostaffname'];
    $shifttype=$_POST['txtstype'];
    $starttime=$_POST['txtstime'];
    $endtime=$_POST['txtendtime'];
    $breaktime=$_POST['txtbreaktime'];
    $description=$_POST['txtdes'];
    

    $insert="INSERT INTO schedule(ScheduleCode,ScheduleDate, StaffID, ShiftType, StartTime, EndTime, BreakTime, Description) 
            VALUES ('$schedulecode','$scheduledate','$staffID','$shifttype','$starttime','$endtime','$breaktime','$description')";
        $query=mysqli_query($connect,$insert);
         if ($query) {
        
        header("Location: scheduledetails.php?code=$schedulecode");
        exit();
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

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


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
                        
                        <a href="menu.php" class="nav-item nav-link">Menu</a>
                        <a href="order.php" class="nav-item nav-link">Order</a>
                        <a href="customerfeedback.php" class="nav-item nav-link">Feedback</a>
                       
                        
                       <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu m-0">
                                <a href="reservation.php" class="dropdown-item active">Reservation</a>
                                <a href="reservationdetails.php" class="dropdown-item">ReserveDetails</a>
                                <a href="table.php" class="dropdown-item">Table</a>
                                <a href="food.php" class="dropdown-item">Food</a>
                                
                               
                                <a class="dropdown-item" href="schedule.php">Schedule</a>
                                <a class="dropdown-item" href="township.php">Township</a>
                                <a class="dropdown-item" href="scheduledetails.php">Schedule Details</a>
                            </div>
                        </div> 
                                          
                        
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown"><i class="fa-regular fa-user fa-lg"></i> Account</a>
                            <div class="dropdown-menu m-0">
                                <a href="staff.php" class="dropdown-item active">Sign Up</a>
                                <a href="staffLogin.php" class="dropdown-item">Login</a>
                                <a href="stafflogout.php" class="dropdown-item">Logout</a>
                                
                            </div>
                        </div>  
                        <a class="nav-item nav-link" class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
                    </div>
                     <a href="dashboard.php" class="btn btn-primary py-2 px-4">Dashboard</a> 
                    <!-- <a class="nav-item nav-link" class="shopping-cart" href="cart.html"><i class="fas fa-shopping-cart"></i></a> -->
                        
                </div>
            </nav>

            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container text-center my-5 pt-5 pb-4">
                    <h1 class="display-3 text-white mb-3 animated slideInDown">Schedule</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Pages</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Schedule</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Navbar & Hero End -->


        <!-- Contact Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                    <h5 class="section-title ff-secondary text-center text-primary fw-normal">Schedule</h5>
                    <h1 class="mb-5">Schedule Form</h1>
                </div>
                <div class="row g-4 d-flex justify-content-center">
                    
                   
                    <div class="col-md-6">
                        <div class="wow fadeInUp" data-wow-delay="0.2s">
                            <form class="form" action="schedule.php" method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                    <div class="form-floating">
                                       <input type="text" class="form-control" name="txtschedulecode"  readonly required value="<?php echo AutoID("schedule","ScheduleCode","Sc_",6) ?>">
                                        <label for="name">Schedule Code</label>
                                    </div>
                                </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input class="form-control" type="date" name="txtscheduledate" value="<?php 	echo date('Y-m-d'); ?>" readonly>

                                            <label for="name">Sechdule Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    <div class="form-floating">
                                        
                                        <select class="form-control" class="cboinput" name="cbouser">
                                            <option>Select Staff Name</option>
                                        
                                            <?php 

                                            $select="SELECT * FROM staff";
                                            $query = mysqli_query($connect, $select);
                                            $count = mysqli_num_rows($query);
                                            for ($i=0; $i <$count ; $i++) 
                                            { 
                                            $fetch=mysqli_fetch_array($query);
                                            $SID = $fetch['StaffID'];
                                            $UN = $fetch['UserName'];

                                            echo "<option value='$SID'>$UN</option>";;

                                            }

                                             ?>
                                            
                                        </select><br>
                                        
                                    </div>
                                </div>
                                     
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select class="form-control" class="cboinput" name="txtstype" required>
                                            <option>Select Shift Type</option>
                                            <option value="Morning">Morning</option>
											<option value="Afternoon">Afternoon</option>
											<option value="Evening">Evening</option>
											<option value="Night">Night</option>

                                          </select>                                
                                        </div>
                                    </div>
                                
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input class="form-control" type="time" name="txtstime" required placeholder="Enter StartTime">

                                            <label>Start Time</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input class="form-control"  type="time" name="txtendtime" required placeholder="Enter End Time">


                                            <label>End Time</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input class="form-control" type="time" name="txtbreaktime" required placeholder="Enter Break Time">

                                            <label>Break Time</label>
                                        </div>
                                    </div>
                                   <div class="col-md-6">
                                        <div class="form-floating">
                                            <textarea class="form-control" name="txtdes" id="" cols="30" rows="10"></textarea>

                                            <label>Description</label>
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="col-12">
                                        <button class="btn btn-primary w-100 py-3" type="submit" name="btsumbit">Submit</button>
                                        
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact End -->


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