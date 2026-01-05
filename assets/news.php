<?php
// PHP code to handle newsletter subscription
if (isset($_POST['newsletter_submit'])) {
    require 'assets/connection.php'; // Your database connection file
    
    $email = mysqli_real_escape_string($connect, $_POST['newsletter_email']);
    
    // Check if email already exists
    $check_query = "SELECT * FROM newsletter_subscriptions WHERE email = '$email'";
    $check_result = mysqli_query($connect, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $subscription_success = false;
        $message = "This email is already subscribed to our newsletter.";
    } else {
        // Insert into database
        $insert_query = "INSERT INTO newsletter_subscriptions (email, subscription_date) 
                         VALUES ('$email', NOW())";
        
        if (mysqli_query($connect, $insert_query)) {
            $subscription_success = true;
            $message = "Subscription successful!";
            
            // You can also send a confirmation email here if you want
        } else {
            $subscription_success = false;
            $message = "Error: " . mysqli_error($connect);
        }
    }
    
    // Show modal automatically after form submission
    echo '<script>
    document.addEventListener("DOMContentLoaded", function() {
        var myModal = new bootstrap.Modal(document.getElementById("exampleModal"));
        myModal.show();
    });
    </script>';
}
?>