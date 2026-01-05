<?php
require 'assets/connection.php';
session_start();

if (isset($_POST['send'])) {
    $name = mysqli_real_escape_string($connect, $_POST['name']);
    $email = $_SESSION['email']; // ✅ Directly session email use kar rahe hain
    $subject = mysqli_real_escape_string($connect, $_POST['subject']);
    $message = mysqli_real_escape_string($connect, $_POST['message']);

    if ($connect) {
        $query = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);
        $result = mysqli_stmt_execute($stmt);

        if ($result) {
            echo "<script>alert('Your message has been sent successfully!'); window.location.href='contact.php';</script>";
        } else {
            echo "<script>alert('Database error. Please try again later.');</script>";
        }

        mysqli_stmt_close($stmt);
        mysqli_close($connect);
    }
}
?>
