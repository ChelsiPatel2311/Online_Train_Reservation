<script>
        function checkLogin(event) {
            var isLoggedIn = <?php echo json_encode($isLoggedIn); ?>; // Convert PHP variable to JavaScript
            if (isLoggedIn) {
                // If logged in, redirect to booking.php
                window.location.href = "adminlogin.php"; // Redirect to booking page
            } else {
                alert("You must first log in to book a train.");
                event.preventDefault(); // Prevent the form from submitting
                window.location.href = "login.php"; // Redirect to login page
            }
        }
    </script>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0px;
            position: fixed;
        }

        .header {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            margin: 0;
        }

        .header-right a {
            color: white;
            text-decoratioOn: none;
            margin-left: 20px;
        }

        .header-right a:hover {
            text-decoration: underline;
        }

        .container {
            display: flex;
        }

        .sidebar {
            width: 200px;
            background-color: #34495e;
            color: white;
            padding: 20px;
            height: calc(100vh - 60px); /* Adjust height based on header */
            overflow-y: auto; /* Allow scrolling if content overflows */
        }

        .sidebar h2 {
            text-align: center;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        .sidebar ul li {
            margin: 30px 0;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            transition: background 0.3s;
        }

        .sidebar ul li a:hover {
            background-color: #3c5773;
        }

        .dropdown-btn {
            background-color: #34495e;
            color: white;
            padding: 10px;
            border: none;
            text-align: left;
            outline: none;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }

        .dropdown-btn:hover {
            background-color: #3c5773;
        }

        .dropdown-container {
            display: none;
            background-color: #2c3e50;
            padding-left: 15px;
        }

        .dropdown-container a {
            padding: 10px;
            text-decoration: none;
            color: white;
            display: block;
            transition: background 0.3s;
        }

        .dropdown-container a:hover {
            background-color: #3c5773;
        }

        .main-content {
            flex-grow: 1;
            padding: 20px;
            height: calc(100vh - 60px); /* Adjust height based on header */
            overflow-y: auto; /* Allow scrolling if content overflows */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>Admin Menu</h2>
            <ul>
                <li><a href="#" onclick="loadPage('dashboard.php')">Dashboard</a></li>
                <li>
                    <button class="dropdown-btn">Train
                        <i class="fa fa-caret-down"></i>
                    </button>
                    <div class="dropdown-container">
                        <a href="#" onclick="loadPage('Display.php')">Display Train</a>
                        <a href="#" onclick="loadPage('insert.php')">Add Train</a>
                        <a href="#" onclick="loadPage('update.php')">Update Train</a>
                        <a href="#" onclick="loadPage('delete.php')">Delete Train</a>
                        <a href="#" onclick="loadPage('search.php')">Search Train</a>
                    </div>
                </li>
                <li><a href="#" onclick="loadPage('pnr2.php')">PNR Status</a></li>
                <li><a href="#" onclick="loadPage('feedback1.php')">View Feedbacks</a></li>
                <li><a href="#" onclick="logout()">Logout</a></li>
            </ul>
        </div>
        <div class="main-content" id="main-content">
            <h1>Welcome to the Admin Page</h1>
            <p>This is where you can manage your application.</p>
            <!-- Main content goes here -->
        </div>
    </div>

    <script>
        // JavaScript to handle dropdown functionality
        const dropdownBtns = document.querySelectorAll('.dropdown-btn');

        dropdownBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const dropdownContainer = this.nextElementSibling;
                dropdownContainer.style.display = dropdownContainer.style.display === 'block' ? 'none' : 'block';
            });
        });

        // Function to load pages dynamically
        function loadPage(page) {
            const mainContent = document.getElementById('main-content');
            fetch(page)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.text();
                })
                .then(data => {
                    mainContent.innerHTML = data;
                })
                .catch(error => {
                    console.error('Error loading page:', error);
                    mainContent.innerHTML = '<p>Error loading content. Please try again later.</p>';
                });
        }

        // Function to handle logout
        function logout() {
            // Implement logout functionality here
            alert('Logging out...');
            // Redirect to logout script or perform logout action
             window.location.href = 'logout1.php'; // Uncomment and set your logout URL
        }
    </script>
</body>
</html>