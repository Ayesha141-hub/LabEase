<!-- Spinner Start -->
<!-- <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div> -->
<!-- Spinner End -->
<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
} 
 ?>


<!-- Topbar Start -->
<div class="container-fluid py-2 d-none d-lg-flex">
    <div class="container">
        <div class="d-flex justify-content-between">
            <div>
                <small class="me-3"><i class="fa fa-map-marker-alt me-2"></i>A 563, Main Shahrah-e-Usman, Sector
                    11-A</small>
                <small class="me-3"><i class="fa fa-clock me-2"></i>Mon-Sat 09am-5pm, Sun Closed</small>
            </div>
            <nav class="breadcrumb mb-0">
                <a class="breadcrumb-item small text-body" href="#">Career</a>
                <a class="breadcrumb-item small text-body" href="#">Support</a>
                <a class="breadcrumb-item small text-body" href="#">Terms</a>
                <a class="breadcrumb-item small text-body" href="#">FAQs</a>
            </nav>
        </div>
    </div>
</div>
<!-- Topbar End -->


<!-- Brand Start -->
<div class="container-fluid text-white pt-4 pb-5 d-none d-lg-flex" style="background-color: #2E86AB; color: white;">
    <div class="container pb-2">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex">
                <i class="bi bi-telephone-inbound fs-2"></i>
                <div class="ms-3">
                    <h5 class="text-white mb-0">Call Now</h5>
                    <span>+(021) 23456789</span>
                </div>
            </div>
            <a href="index.php" class="h1 text-white mb-0">Lab<span class="text-dark">Ease</span></a>
            <div class="d-flex">
                <i class="bi bi-envelope fs-2"></i>
                <div class="ms-3">
                    <h5 class="text-white mb-0">Mail Now</h5>
                    <span>info@labease.com</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Brand End -->


<!-- Navbar Start -->
<div class="container-fluid sticky-top">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-lg-0 px-lg-3">
            <a href="index.php" class="navbar-brand d-lg-none">
                <h1 class="text-primary m-0">Lab<span class="text-dark">Ease</span></h1>
            </a>
            <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav">
                    <a href="index.php" class="nav-item nav-link">Home</a>
                    <a href="about.php" class="nav-item nav-link">About</a>
                    <a href="service.php" class="nav-item nav-link">Services</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu bg-light m-0">
                            <a href="feature.php" class="dropdown-item">Features</a>
                            <a href="team.php" class="dropdown-item">Our Team</a>
                            <a href="appoinment.php" class="dropdown-item">Appoinment</a>
                            <?php
                            require 'assets/connection.php';

                            // Check if 'status' is set in the session and if it equals 'Admin'
                            if (isset($_SESSION['Status']) && $_SESSION['Status'] == 'Admin') {
                                echo "<a href='dashboard.php' class='dropdown-item'>Dashboard</a>";
                            } else {

                            }
                            ?>


                        </div>
                    </div>
                    <a href="contact.php" class="nav-item nav-link">Contact</a>
                    <a href="login.php" class="nav-item nav-link">login</a>
                    <!-- <div class="col-12 text-center"> -->
                    <!-- <button class="btn btn-primary w-100 py-3" type="submit"> -->
                    <a href="appoinment.php" class="nav-item nav-link" style="color: #2E86AB;">Book Appoinment</a>
                    <a href="index.php#apoint" class="nav-item nav-link" style="color: #2E86AB;">Check Result</a>

                    <!-- </button> -->

                    <!-- </div> -->
                </div>
                <div class="ms-auto d-none d-lg-flex">
                    <a class="btn btn-sm-square ms-2" style="background-color: #2E86AB; color: white;" href="https://www.facebook.com/"><i
                            class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-sm-square ms-2" style="background-color: #2E86AB; color: white;" href="https://x.com/"><i
                            class="fab fa-twitter"></i></a>
                    <a class="btn btn-sm-square ms-2" style="background-color: #2E86AB; color: white;" href="https://www.linkedin.com/"><i
                            class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-sm-square ms-2" style="background-color: #2E86AB; color: white;" href="https://www.youtube.com/"><i
                            class="fab fa-youtube"></i></a>
                </div>
            </div>
        </nav>
    </div>
</div>