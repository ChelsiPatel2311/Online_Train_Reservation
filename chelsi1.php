<?php
session_start();
// include("header1.html"); // Uncomment if you have a header file

// Database connection (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize variables for search parameters
$from = isset($_POST['from']) ? mysqli_real_escape_string($conn, $_POST['from']) : '';
$to = isset($_POST['to']) ? mysqli_real_escape_string($conn, $_POST['to']) : '';

// Query to fetch available trains if both parameters are set
$result = null;
if (!empty($from) && !empty($to)) {
    $sql = "SELECT * FROM station WHERE source = '$from' AND destination = '$to'";
    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Trains</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        form {
            margin-bottom: 20px;
        }

        input[type="text"] {
            padding: 10px;
            margin: 5px;
            width: calc(50% - 22px);
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 10px 15px;
            background-color: #5cb85c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #4cae4c;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Search for Available Trains</h2>
    
    <form action="" method="post">
        <input type="text" name="from" placeholder="From" value="<?php echo htmlspecialchars($from); ?>" required>
        <input type="text" name="to" placeholder="To" value="<?php echo htmlspecialchars($to); ?>" required>
        <button type="submit">Search</button>
    </form>

    <h2>Available Trains from <?php echo htmlspecialchars($from); ?> to <?php echo htmlspecialchars($to); ?></h2>
    
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <p>Trains are available for the selected route.</p>
    <?php else: ?>
        <p>No trains available for the selected route.</p>
    <?php endif; ?>
</div>

</body>
</html>

<?php
// Close the database connection
mysqli_close($conn);
?>