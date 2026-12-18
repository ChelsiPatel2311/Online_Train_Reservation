<?php
session_start();
include("header1.html");
// Database connection (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";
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
    $sql = "SELECT * FROM trains WHERE source = '$from' AND destination = '$to'";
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
            transition: background 0.3s;
        }

        .navbar ul li a:hover {
            background: red;
            border-radius: 2px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            padding: 100px 20px 20px; /* Added top padding to avoid overlap with navbar */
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Search for Available Trains</h2>
    
    <form action="" method="post">
        <input type="text" name="from" placeholder="From" value="<?php echo htmlspecialchars($from); ?>" required>
        <input type="text" name="to" placeholder="To" value="<?php echo htmlspecialchars($to); ?>" required>
        <button type="submit">Modify</button>
    </form>
    </div>
    <div>

    <h2>Available Trains from <?php echo htmlspecialchars($from); ?> to <?php echo htmlspecialchars($to); ?></h2>
    
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>Train Number</th>
                <th>Train Name</th>
                <th>Departure Time</th>
                <th>Arrival Time</th>
                <th>Duration</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['train_number']); ?></td>
        <td><?php echo htmlspecialchars($row['train_name']); ?></td>
        <td><?php echo htmlspecialchars($row['departure_time']); ?></td>
        <td><?php echo htmlspecialchars($row['arrival_time']); ?></td>
        <td><?php echo htmlspecialchars($row['duration']); ?></td>
        <td><?php echo htmlspecialchars($row['price']); ?></td>
        <td>
    <button type='button' name="insert" onclick='location.href="harvi.php?train_number=<?php echo htmlspecialchars($row['train_number']); ?>"'>Add</button>
</td>
    </tr>
<?php endwhile; ?>
</table>
<?php else: ?>
    <p>No trains available for the selected route.</p>
<?php endif; ?>

</div>

</body>
</html>

<?php
mysqli_close($conn);
?>


<?php
include("connect.php");
if(isset($_REQUEST['insert']))
{
    
$Train_number=$_REQUEST['tn'];
$Train_name=$_REQUEST['tm'];

$departure_time=$_REQUEST['so'];
$arrival_time=$_REQUEST['des'];
$duration=$_REQUEST['dep'];
$price=$_POST['arr'];

$q="INSERT INTO ticket (train_number, train_name,  departure_time, arrival_time, duration, price) VALUES 
          ('".$Train_number."', 
           '".$Train_name."', 
           '".$departure_time."', 
           '".$arrival_time."', 
           '".$duration."', 
           '".$price."')";
                                     							   
mysqli_query($conn, $q) or exit(mysqli_error($conn));
if(mysqli_affected_rows($conn)>0)  
{
echo "<h1>recode inserted successfully</h1>";
include("Display.php");
}
else
{
echo "<h1>recode is not inserted </h1>";
}
}
?>