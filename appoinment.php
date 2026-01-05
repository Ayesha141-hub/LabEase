<?php
session_start();
require 'assets/connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// ✅ Check if user is logged in
if (!isset($_SESSION['U_ID'])) {
    echo "<script>
        alert('Please login to book an appointment');
        window.location.href='login.php';
    </script>";
    exit();
}

if (isset($_POST['btn'])) {
    require 'vendor/autoload.php';

    $mail = new PHPMailer(true);

    try {
        // ✅ SMTP Configuration
        $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Debugging (disable in production)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ayeshasajan202455@gmail.com'; 
        $mail->Password   = 'qznhyyeoaifcjzqe'; // ✅ App Password (no spaces)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // ✅ SSL Ignore (for localhost/XAMPP)
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        // ✅ Mail Setup
        $mail->setFrom('ayeshasajan202455@gmail.com', 'LabEase');
        $mail->addAddress($_SESSION['email']); // Always send to logged-in user's email
        $mail->isHTML(true);

        // ✅ Generate and send verification code
        $code = rand(100000, 999999);
        $mail->Subject = 'Security Email';
        $mail->Body    = "This is your verification code <b>$code</b>";
        $mail->send();

        // ✅ Insert appointment into database
        if ($connect) {
            $query = "INSERT INTO appointment (name, email, quantity, test, textarea, code) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($connect, $query);
            mysqli_stmt_bind_param($stmt, "ssisss", $_POST['un'], $_SESSION['email'], $_POST['quan'], $_POST['service'], $_POST['text'], $code);
            $result = mysqli_stmt_execute($stmt);

            if ($result) {
                echo "<script>
                    alert('Code sent to your email');
                    window.location.href='index.php';
                </script>";
            } else {
                echo "<script>alert('Database insert failed');</script>";
            }

            mysqli_stmt_close($stmt);
            mysqli_close($connect);
        }

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>LabEase/appointment.com</title>
    <?php require './assets/csslink.php'; ?>
</head>
<body>

<?php require './assets/nav.php'; ?>

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5 mt-4">
        <h1 class="display-2 text-white mb-3 animated slideInDown">Appointment</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">Appointment</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Appointment Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <h1 class="display-6 mb-4 h1">We Ensure You Will Always Get The Best Result</h1>
                <p>Our commitment is to deliver exceptional results through top-notch technology and expert care.</p>
                <hr>
                <div class="d-flex align-items-start wow fadeIn" data-wow-delay="0.3s">
                    <div class="icon-box-primary">
                        <i class="bi bi-geo-alt text-dark fs-1"></i>
                    </div>
                    <div class="ms-3">
                        <h5>Office Address</h5>
                        <span>123 Street, New York, USA</span>
                    </div>
                </div>
                <hr>
                <div class="d-flex align-items-start wow fadeIn" data-wow-delay="0.4s">
                    <div class="icon-box-primary">
                        <i class="bi bi-clock text-dark fs-1"></i>
                    </div>
                    <div class="ms-3">
                        <h5>Office Time</h5>
                        <span>Mon-Sat 09am-5pm, Sun Closed</span>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                <h2 class="mb-4">Online Appointment</h2>
                <form method="post">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="name" placeholder="Your Name" name="un" required>
                                <label for="name">Your Name</label>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="mail" 
                                       value="<?php echo htmlspecialchars($_SESSION['email']); ?>" 
                                       readonly>
                                <label for="mail">Your Email</label>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="mobile" placeholder="Quantity" name="quan" required>
                                <label for="mobile">Product Quantity</label>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-floating">
                                <select class="form-select" id="service" name="service" required>
                                    <?php
                                    require 'assets/connection.php';
                                    if ($connect) {
                                        $query = "SELECT * FROM test_cat";
                                        $res = mysqli_query($connect, $query);
                                        if ($res) {
                                            while ($data = mysqli_fetch_assoc($res)) {
                                                echo "<option value='" . htmlspecialchars($data['t_name']) . "'>" . htmlspecialchars($data['t_name']) . "</option>";
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                                <label for="service">Choose A Service</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" placeholder="Leave a message here" id="message" style="height: 130px" name="text" required></textarea>
                                <label for="message">Message</label>
                            </div>
                        </div>
                        <div class="col-12 text-center">
                            <button class="btn w-100 py-3" style="background-color: #2E86AB; color: white;" type="submit" name="btn">Submit Now</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Appointment End -->

<?php require './assets/foot.php'; ?>
<a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top">
    <i class="bi bi-arrow-up"></i>
</a>

<?php require './assets/jslink.php'; ?>
</body>
</html>
