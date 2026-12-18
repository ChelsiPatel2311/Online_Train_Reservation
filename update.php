<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        table {
            border-radius: 10px;
            border-color: white;
            width: 900px;
            margin: auto;
        }
        caption {
            font-size: 24px;
            background: linear-gradient(to right, #87CEEB, #6495ED, #800080);
        }
        td {
            font-size: 18px;
            text-align: center;
            color: blue;	
            border-color: white;
        }
        th {
            font-size: 20px;
            text-align: center;
            color: black;
            background-color: #C6F4D6; 
            border-color: white;
        }
    </style>
</head>
<body>
    <?php
    include("connect.php");

    // Check if an update request has been made
    if (isset($_POST['update'])) {
        $Train_number = mysqli_real_escape_string($conn, $_POST['tn']); // Corrected to match the hidden input name
        $Train_name = mysqli_real_escape_string($conn, $_POST['tm']);
        $source = mysqli_real_escape_string($conn, $_POST['so']);
        $destination = mysqli_real_escape_string($conn, $_POST['des']);
        $departure_time = mysqli_real_escape_string($conn, $_POST['dep']);
        $arrival_time = mysqli_real_escape_string($conn, $_POST['arr']);
        $duration = mysqli_real_escape_string($conn, $_POST['dur']);
        $price = mysqli_real_escape_string($conn, $_POST['fa']); // Corrected to match the fare input name

        // Update query
        $update_query = "UPDATE trains SET 
            train_name = '$Train_name', 
            source = '$source', 
            destination = '$destination', 
            departure_time = '$departure_time', 
            arrival_time = '$arrival_time', 
            duration = '$duration', 
            price = '$price' 
            WHERE train_number = '$Train_number'"; // Ensure the correct column name is used

        // Execute the update query
        $result = mysqli_query($conn, $update_query) or die("Error updating record: " . mysqli_error($conn));

        if (mysqli_affected_rows($conn) > 0) {
            echo "<h1>Record updated successfully</h1>";
        } else {
            echo "<h1>No changes made or record not found</h1>";
        }
    }

    // Display train details with update buttons
    echo "<h3>Train Details</h3>";
    echo "<table border='1' align='center'>";
    echo "<tr>
             <th>ID</th>
             <th>Train No</th>
             <th>Train Name</th>
             <th>Source</th>
             <th>Destination</th>
             <th>Departure Time</th>
             <th>Arrival Time</th>
             <th>Duration</th>
             <th>Price</th>
             <th>Action</th>
          </tr>";

    $r = mysqli_query($conn, "SELECT * FROM trains");
    while ($ans = mysqli_fetch_array($r)) {
        echo "<tr>
                <td>".$ans['id']."</td>
                <td>".$ans['train_number']."</td>
                <td>
                    <form method='post' action=''>
                        <input type='text' name='tm' value='".$ans['train_name']."' required>
                </td>
                <td>
                    <input type='text' name='so' value='".$ans['source']."' required>
                </td>
                <td>
                    <input type='text' name='des' value='".$ans['destination']."' required>
                </td>
                <td>
                    <input type='time' name='dep' value='".$ans['departure_time']."' required>
                </td>
                <td>
                    <input type='time' name='arr' value='".$ans['arrival_time']."' required>
                </td>
                <td>
                    <input type='text' name='dur' value='".$ans['duration']."' required>
                </td>
                <td>
                    <input type='number' name='fa' value='".$ans['price']."' step='0.01' required>
                </td>
                <td>
                    <input type='hidden' name='tn' value='".$ans['train_number']."'>
                    <input type='submit' name='update' value='Update'>
                    </form>
                </td>
              </tr>";
    }
    echo "</table>";
    ?>
</body>
</html>