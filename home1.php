<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indian Railway</title>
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
            width: 98%;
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

        .navbar ul {
            list-style: none;
            display: flex;
            align-items: center;
        }

        .navbar ul li {
            margin: 0 8px;
        }

        .navbar ul li a {
            text-decoration: none;
            color: white;
            font-size: 20px;
            padding: 6px 13px;
        }

        .navbar ul li a.active {
            background: red;
            border-radius: 2px;
        }

        .l1 {
            border-radius: 50%;
            height: 60px;
            width: 80px;
        }

        header {
            background-color: #333;
            color: #fff;
            padding: 1em;
            text-align: center;
            position: fixed;
            top: 80px;
            width: 100%;
            z-index: 999;
        }

        header nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        header nav ul li {
            display: inline-block;
            margin-right: 20px;
        }

        header nav a {
            color: #fff;
            text-decoration: none;
        }

        main {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 120px 20px;
        }

        .content {
            max-width: 5000px;
            width: 90%;
            text-align: center;
            color: black;
        }

        p {
            color: black;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <nav class="navbar">
            <img class="l1" src="q.jpg" alt="Logo">
            <h3>Indian Railway</h3>
            <ul>
                <li><a class="active" href="pihu.php">LOGOUT</a></li>
            </ul>
        </nav>
        
        <header>
            <nav>
                <ul>
                    <li><a href="home.php">Home</a></li>
                    <li><a class="active" href="booking.php">Book Ticket</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="ragister.php">Register</a></li>
                    <li><a href="#">Check PNR</a></li>
                    <li><a href="contectus.php">Contact Us</a></li>
                </ul>
            </nav>
        </header>
    </div>
</body>
</html>