<?php
session_start(); // Start the session
ob_start();
include("connect.php");

// Check if the user is logged in
if (isset($_SESSION['email'])) {
    $userEmail = $_SESSION['email']; // Get the user's email

    // Send logout notification email
    $to = $userEmail;
    $subject = "Logout Notification";
    $message = "You have successfully logged out of your account.";
    $headers = "From: no-reply@yourdomain.com"; // Replace with your domain

    // Use mail() function to send the email
    if (mail($to, $subject, $message, $headers)) {
        // Email sent successfully
    } else {
        // Handle email sending failure
        echo "Failed to send logout notification email.";
    }

    // Destroy the session
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session

    // Redirect to the login page or home page
    header("Location: adminlogin.php"); // Change to your login page
    exit();
} else {
    // If the user is not logged in, redirect to the login page
    header("Location: adminlogin.php");
    exit();
}
?>