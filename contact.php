<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>LabEase/contact.com</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="laboratory, lab services, medical testing, contact us" name="keywords">
    <meta content="Labsky provides exceptional laboratory services with advanced technology and expert care. Get in touch with us for accurate and reliable testing." name="description">

    <?php require './assets/csslink.php'; ?>
</head>

<body>
  
    <!-- Navbar End -->
    <?php require './assets/nav.php'; ?>

    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5 mt-4">
            <h1 class="display-2 text-white mb-3 animated slideInDown">Contact</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item" aria-current="page">Contact</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Contact Start -->
   <div class="container-fluid py-5">
    <div class="container py-5">
        <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="display-6 mb-3">Have Any Query? Feel Free To Contact Us</h1>
            <p class="mb-5">Fill out the form below and our team will get back to you as soon as possible.</p>
        </div>

        <div class="row contact-info position-relative g-0 mb-5">
            <div class="col-lg-6">
                <a href="tel:+0123456789" class="d-flex justify-content-lg-center p-4" style="background-color: #2E86AB; color: white;">
                    <div class="icon-box-light flex-shrink-0">
                        <i class="bi bi-phone text-dark"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="text-white">Call Us</h5>
                        <h2 class="text-white mb-0">+012 345 67890</h2>
                    </div>
                </a>
            </div>
            <div class="col-lg-6">
                <a href="mailto:info@example.com" class="d-flex justify-content-lg-center p-4" style="background-color: #2E86AB; color: white;">
                    <div class="icon-box-light flex-shrink-0">
                        <i class="bi bi-envelope text-dark"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="text-white">Mail Us</h5>
                        <h2 class="text-white mb-0">info@example.com</h2>
                    </div>
                </a>
            </div>
        </div>

        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <form action="contact01.php" method="POST">
    <div class="row g-3">
        <div class="col-md-6">
            <div class="form-floating">
                <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required>
                <label for="name">Your Name</label>
            </div>
        </div>

        <!-- ✅ Session Email Auto-filled and Readonly -->
        <div class="col-md-6">
            <div class="form-floating">
                <input type="email" class="form-control" id="email" 
                       name="email"
                       value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>" 
                       readonly required>
                <label for="email">Your Email</label>
            </div>
        </div>

        <div class="col-12">
            <div class="form-floating">
                <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required>
                <label for="subject">Subject</label>
            </div>
        </div>
        <div class="col-12">
            <div class="form-floating">
                <textarea class="form-control" name="message" placeholder="Leave a message here" id="message" style="height: 200px" required></textarea>
                <label for="message">Message</label>
            </div>
        </div>
        <div class="col-12">
            <button class="btn btn-primary py-3 px-5" type="submit" name="send">Send Message</button>
        </div>
    </div>
</form>

            </div>

            <!-- Google Map -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                <iframe class="w-100 h-100"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3001156.4288297426!2d-78.01371936852176!3d42.72876761954724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4ccc4bf0f123a5a9%3A0xddcfc6c1de189567!2sNew%20York%2C%20USA!5e0!3m2!1sen!2sbd!4v1603794290143!5m2!1sen!2sbd"
                    frameborder="0" style="min-height: 300px; border:0;" allowfullscreen="" aria-hidden="false"
                    tabindex="0"></iframe>
            </div>
        </div>
    </div>
</div>

    <!-- Contact End -->

    <!-- Footer Start -->
    <?php require './assets/foot.php'; ?>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>

</body>
<?php require './assets/jslink.php'; ?>
</html>
