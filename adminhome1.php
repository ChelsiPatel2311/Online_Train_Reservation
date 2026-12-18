<?php
include("header1.html");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style type="text/css">
        body {
            margin: 0;
            background: url('p.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, Helvetica, sans-serif;
            color: #fff; /* Default text color */
        }

        nav {
            position: fixed; /* Fixed position for navigation */
            top: 75px; /* Adjust for spacing */
            left: 0; /* Align to left */
            width: 250px; /* Adjusted width */
            height: calc(100% - 75px); /* Full height minus top spacing */
            background-color: rgba(44, 62, 80, 0.9); /* Slightly transparent background */
            padding: 10px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.5); /* Shadow for depth */
        }

        nav button, nav select {
            display: block;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background-color: #34495e; /* Button background color */
            color: #fff; /* Button text color */
            cursor: pointer;
            margin-bottom: 10px;
            transition: background-color 0.3s;
            font-size: 16px; /* Increased font size */
        }

        nav button:hover, nav select:hover {
            background-color: #1a252f; /* Darker background on hover */
        }

        nav select {
            background-color: #2c3e50; /* Dropdown background color */
        }

        .main-content {
            margin-left: 270px; /* To account for the fixed nav */
            height: calc(100vh - 75px); /* Full height minus the navigation bar */
            padding: 20px; /* Add some padding for content */
            /*background-color: rgba(255, 255, 255, 0.9); /* Light background for content area */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5); /* Shadow for depth */
            overflow-y: auto; /* Scroll if content overflows */
        }

        h1 {
            margin-top: 0; /* Remove default margin */
        }
    </style>
</head>
<body>
    <nav>
        <button onclick="loadPage('show.php');">Dashboard</button>
        <select onchange="if(this.value) loadPage(this.value);">
            <option value="">Train:</option>
            <option value="Display.php">Show Train</option>
            <option value="Insert.php">Add Train</option>
            <option value="Delete.php">Delete Train</option>
            <option value="Update.php">Update Train</option>
            <option value="search.php">Search Train</option>
            <option value="pshow.php">Passenger List</option>
        </select>
        <button onclick="loadPage('Display.php');">View Tickets</button>
        <button onclick="loadPage('show.php');">PNR Status</button>
        <button onclick="loadPage('show.php');">View Feedbacks</button>
    </nav>
    <div class="main-content" id="main-content">
        <!-- This area will load the content of the selected page -->
    </div>

    <script>
        function loadPage(page) {
            // Load the specified page into the main-content div
            fetch(page)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('main-content').innerHTML = data;
                })
                .catch(error => {
                    console.error('Error loading page:', error);
                });
        }
    </script>
</body>
</html>