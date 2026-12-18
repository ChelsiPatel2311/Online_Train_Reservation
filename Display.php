<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 0px;
        }

        .table-container {
            max-width: 900px; /* Increased max-width */
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden; /* Ensures rounded corners are visible */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        caption {
            font-size: 24px; /* Increased font size */
            background: linear-gradient(to right, #87CEEB, #6495ED, #800080);
            color: white;
            padding: 10px;
        }

        th {
            font-size: 20px;
            text-align: center;
            color: black;
            background-color: #C6F4D6;
            padding: 15px; /* Increased padding */
        }

        td {
            font-size: 18px;
            text-align: center;
            color: blue;
            padding: 15px; /* Increased padding */
            border: 1px solid white; /* Border for cells */
        }

        tr:nth-child(even) {
            background-color: #f2f2f2; /* Zebra striping for even rows */
        }

        tr:hover {
            background-color: #e0f7fa; /* Highlight row on hover */
        }
    </style>
</head>
<body>

<div class="table-container">
    <?php
    include("connect.php");
    echo "<table>";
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
          </tr>";

    $r = mysqli_query($conn, "SELECT * FROM trains");
    while ($ans = mysqli_fetch_array($r)) {
        echo "<tr>
                <td>{$ans[0]}</td>
                <td>{$ans[1]}</td>
                <td>{$ans[2]}</td>
                <td>{$ans[3]}</td>
                <td>{$ans[4]}</td>
                <td>{$ans[5]}</td>
                <td>{$ans[6]}</td>
                <td>{$ans[7]}</td>
                <td>{$ans[8]}</td>
              </tr>";
    }
    echo "</table>";
    ?>
</div>

</body>
</html>