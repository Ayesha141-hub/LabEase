<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>LabEase/Services.com</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <?php
require './assets/csslink.php'
?>
</head>

<body>
  
    <!-- Navbar End -->
<?php
require './assets/nav.php'
?>


    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5 mt-4">
            <h1 class="display-2 text-white mb-3 animated slideInDown">Services</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item" aria-current="page">Services</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    
    <!-- Service Start -->
    <div class="container-fluid container-service py-5">
        <div class="container pt-5">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="display-6 mb-3">Reliable & High-Quality Testing Services</h1>
                <p class="mb-5">We deliver reliable, high-quality testing services with cutting-edge automation and
                    expert oversight.</p>
            </div>

            <div class="row g-4 ">
                <?php
                require 'assets/connection.php';
                if ($connect) {
                    $query = "select * from test_cat";
                    $res = mysqli_query($connect, $query);
                    if ($res) {
                        while ($data = mysqli_fetch_assoc($res)) {
                            // var_dump($data);
                
                            ?>
                            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="service-item">
                                    <div class="icon-box-primary mb-4">
                                        <i class="bi bi-heart-pulse text-dark"></i>
                                    </div>
                                    <h5 class="mb-3"><?= $data['t_name'] ?></h4>
                                        <p class="mb-4"><?= $data['t_desc'] ?></p>
                                        <a class="btn btn-light px-3" href="appoinment2.php?id=<?= $data['t_id'] ?>">Read More<i
                                                class="bi bi-chevron-double-right ms-1"></i></a>
                                </div>
                            </div>
                            <?php
                        }
                    }
                }
                ?>






            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- Testimonial Start -->
    <div class="container-fluid testimonial py-5">
        <div class="container pt-5">
            <div class="row gy-5 gx-0">
                <div class="col-lg-6 pe-lg-5 wow fadeIn" data-wow-delay="0.3s">
                    <h1 class="display-6 text-white mb-4">What Clients Say About Our Lab Services!</h1>
                    <p class="text-white mb-5">Our clients praise our lab services for their exceptional quality and
                        reliability. We consistently exceed expectations with cutting-edge technology and expert
                        support.</p>
                    <a href="" class="btn btn-primary py-3 px-5">More Testimonials</a>
                </div>

                <div class="col-lg-6 mb-n5 wow fadeIn" data-wow-delay="0.5s">
                    <div class="bg-white p-5">
                        <div class="owl-carousel testimonial-carousel wow fadeIn" data-wow-delay="0.1s">
                            <div class="testimonial-item">
                                <div class="icon-box-primary mb-4">
                                    <i class="bi bi-chat-left-quote text-dark"></i>
                                </div>
                                <p class="fs-5 mb-4">"Our experience with the lab has been outstanding. The services are
                                    reliable, and the results are consistently accurate. The advanced technology and
                                    professional expertise truly set this lab apart."</p>

                                <div class="d-flex align-items-center">
                                    <img class="flex-shrink-0" src="img/testimonial-1.jpg" alt="Client Image">
                                    <div class="ps-3">
                                        <h5 class="mb-1">Jane Doe</h5>
                                        <span class="text-primary">Medical Researcher</span>
                                    </div>
                                </div>

                            </div>
                            <div class="testimonial-item">
                                <div class="icon-box-primary mb-4">
                                    <i class="bi bi-chat-left-quote text-dark"></i>
                                </div>
                                <p class="fs-5 mb-4">"Our experience with the lab has been outstanding. The services are
                                    reliable, and the results are consistently accurate. The advanced technology and
                                    professional expertise truly set this lab apart."</p>

                                <div class="d-flex align-items-center">
                                    <img class="flex-shrink-0" src="img/testimonial-2.jpg" alt="Client Image">
                                    <div class="ps-3">
                                        <h5 class="mb-1">John Smith</h5>
                                        <span class="text-primary">Clinical Scientist</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->


<!-- Footer Start -->
<?php
    require './assets/foot.php'
   ?>
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>


   
</body>
<?php
   require './assets/jslink.php'
   ?>
</html>