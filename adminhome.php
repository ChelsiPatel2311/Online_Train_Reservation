<?php
session_start();  

if (!isset($_SESSION['username'])) {
    header("Location: adminlogin.php");  
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            font-family: "Lato", sans-serif;
            margin: 0;
			background-color:#a404ee;
        }

        /* Fixed sidenav, full height */
        .sidenav {
            height: 100%;
            width: 300px;
            position: fixed;
            z-index: 1;
            top: 0;
            left: 0;
            background-color: #111;
            overflow-x: hidden;
            padding-top: 20px;
        }

        /* Style the sidenav links and the dropdown button */
        .sidenav a, .dropdown-btn {
            padding: 6px 8px 6px 16px;
            text-decoration: none;
            font-size: 20px;
            color: #818181;
            display: block;
            border: thick;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            outline: none;
        }

        /* On mouse-over */
        .sidenav a:hover, .dropdown-btn:hover {
            color: #f1f1f1;
        }

        /* Add an active class to the active dropdown button */
        .active {
            background-color: #BB34D8;
            color: white;
        }

        /* Dropdown container (hidden by default). Optional: add a lighter background color and some left padding */
        .dropdown-container {
            display: none;
            background-color: #262626;
            padding-left: 8px;
        }

        /* Optional: Style the caret down icon */
        .fa-caret-down {
            float: right;
            padding-right: 8px;
        }

        /* Main content */
        .main {
            margin-left: 200px;
            font-size: 20px;
            padding: 0px 10px;
        }

        /* Some media queries for responsiveness */
        @media screen and (max-height: 450px) {
            .sidenav {padding-top: 15px;}
            .sidenav a {font-size: 18px;}
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidenav">
    <h2 style="color: #fff; padding-left: 16px;">Dashboard</h2>
    
    <button class="dropdown-btn">Manage Services
        <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-container">
        <a href="plans.php">Add Services</a>
        <a href="delete.php">Delete Services</a>
        <a href="sample_display.php">Update Services</a>
        <a href="display.php">Display Services</a>
    </div>
<br>
    <button class="dropdown-btn">Customer Details
        <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-container">
        <a href="bookdis.php">Customer Orders</a>
        <a href="contdisp.php">Customer Messages</a>
        <a href="complete_remove.php">Customer Complete Order Remove</a>
    </div>
<BR>
    <button class="dropdown-btn">Maid Details
        <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-container">
        <a href="maid.php">Maid Details Insert</a>
        <a href="maid_display.php">Maid Details Update</a>
		<a href="maid_delete.php">Delete Maid Details </a>
    </div>
<BR>
    <button class="dropdown-btn">Price Details
        <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-container">
        <a href="pricetable.php">Insert Price</a>
        <a href="price_delete.php">Delete Price</a>
    </div>

    <a href="admin_logout.php" style="color: #fff; padding: 6px 8px; text-decoration: none;">Logout</a>
</div>

<!-- Main Content -->
<div class="main">
    <h2 align="center">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    
</div>
<!-- Notification Bell Icon -->
<div class="notification">
    <i class="fa fa-bell"></i>
    <span id="notification-count" class="notification-count"><?php echo $newOrdersCount; ?></span>
</div>

<script>
    /* Loop through all dropdown buttons to toggle between hiding and showing its dropdown content */
    var dropdown = document.getElementsByClassName("dropdown-btn");
    var i;

    for (i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var dropdownContent = this.nextElementSibling;
            if (dropdownContent.style.display === "block") {
                dropdownContent.style.display = "none";
            } else {
                dropdownContent.style.display = "block";
            }
        });
    }
</script>

</body>
</html>
<?php
// Database connection (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data (example: get the number of users)
$sql = "SELECT COUNT(*) AS total_users FROM register";
$result = $conn->query($sql);

// Check if there are results
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $totalUsers = $row['total_users'];
} else {
    $totalUsers = 0;
}

// You can fetch other types of data, like orders, products, etc. Example:
$sqlOrders = "SELECT COUNT(*) AS total_orders FROM booking";
$resultOrders = $conn->query($sqlOrders);
if ($resultOrders->num_rows > 0) {
    $rowOrders = $resultOrders->fetch_assoc();
    $totalOrders = $rowOrders['total_orders'];
} else {
    $totalOrders = 0;
}

$conn->close();
?>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
        }
        .container {
            display: flex;
            gap: 20px;
        }
        .report-card {
            border: 1px solid #ddd;
            padding: 20px;
		
            border-radius: 5px;
            background-color: #f9f9f9;
            		
        }
        .report-card h3 {
            margin: 0 0 10px;
        }
        .report-card p {
            font-size: 15px;
            margin: 5px 0;
			size:10px;
        }
    </style>
    <h1 align="center" style="padding-left:180px;">Admin Dashboard - Report</h1>

    <div class="container" style="padding-left:270px">
        <div class="report-card">
            <h3>Total Users</h3>
            <p>Number of users registered: <?php echo $totalUsers; ?></p>
        </div>
        
        <div class="report-card">
            <h3>Total Orders</h3>
            <p>Number of orders placed: <?php echo $totalOrders; ?></p>
        </div>

        <!-- Add more reports here if needed -->
    </div>

</body>
</html>