<?php
session_start(); // Start the session
include("connect.php"); // Include database connection
include("header1.html"); // Include header part 1
include("header2.html"); // Include header part 2

// Check if the user is logged in using email
$isLoggedIn = isset($_SESSION['email']); // Check if the email session variable is set
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Train Reservation</title>
    <style>
        * {
            padding: 0;
            margin: 0;
        }

        body {
            background-color: white;
        }

        .navbar {
            position: fixed;
            height: 80px;
            width: 100%;
            background: gray;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
        }

        .navbar h3 {
            margin-right: auto;
            color: white;
        }

        header {
            background-color: #333;
            color: #fff;
            padding: 1em;
            text-align: center;
           
            top: 80px;
            width: 100%;
            z-index: 999;
        }

        main {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 200px 20px; /* Adjust padding to account for fixed navbar and header */
        }

        .content {
            max-width: 5000px;
            width: 90%;
            text-align: center;
            color: black;
        }

        .button {
            padding: 15px 30px; /* Adjust padding for better button size */
            font-size: 18px;
            color: white;
            background-color: #4CAF50;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s; /* Smooth transition for hover effect */
        }

        .button:hover {
            background-color: #45a049; /* Darker green on hover */
        }
    </style>
    <script>
        function checkLogin(event) {
            var isLoggedIn = <?php echo json_encode($isLoggedIn); ?>; // Convert PHP variable to JavaScript
            if (isLoggedIn) {
                // If logged in, redirect to booking.php
                window.location.href = "booking.php"; // Redirect to booking page
            } else {
                alert("You must first log in to book a train.");
                event.preventDefault(); // Prevent the form from submitting
                window.location.href = "login.php"; // Redirect to login page
            }
        }
    </script>
</head>
<body>
    <main>
        <div class="content">
            <h1>Welcome to Online Train Reservation</h1>
            <form id="bookingForm" method="POST" onsubmit="checkLogin(event); return true;"> <!-- Prevent default form submission -->
                <button type="submit" class="button">Book Now</button>
            </form>
        </div>
    </main>
</body>
</html>
<?php
include("headerdetails.php");
?>