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

    // Check if a delete request has been made
    if (isset($_POST['delete'])) {
        $Trainno = mysqli_real_escape_string($conn, $_POST['train_no']); // Use the correct field name
        // Delete the record from the database
        $delete_query = "DELETE FROM trains WHERE train_number = '$Trainno'"; // Use the correct column name
        mysqli_query($conn, $delete_query) or die(mysqli_error($conn));
    }

    echo "<table border=1>";
    echo "<caption>Train Details</caption>";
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
                <td>".$ans['train_name']."</td>
                <td>".$ans['source']."</td>
                <td>".$ans['destination']."</td>
                <td>".$ans['departure_time']."</td>
                <td>".$ans['arrival_time']."</td>
                <td>".$ans['duration']."</td>
                <td>".$ans['price']."</td>
                <td>
                    <form method='post' action=''>
                        <input type='hidden' name='train_no' value='".$ans['train_number']."'>
                        <input type='submit' name='delete' value='Delete' onclick='return confirm(\"Are you sure you want to delete this train?\");'>
                    </form>
                </td>
              </tr>";
    }
    echo "</table>";
    ?>
</body>
</html>