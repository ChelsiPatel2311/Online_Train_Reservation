<?php
session_start();
include("connect.php"); // Ensure this file contains the database connection logic
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Page</title>
    <script src="jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#hide").click(function() {
                // Check if the user is logged in
                <?php if (!isset($_SESSION['user_id'])): ?>
                    alert("You must log in first.");
                <?php else: ?>
                    // Redirect to booking.php
                    window.location.href = "booking.php";
                <?php endif; ?>
            });
        });
    </script>
</head>
<body>
    <button id="hide">Book Now</button>
</body>
</html>