<?php
session_start();

// Connection to the MySQL database (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve session data
$source = isset($_SESSION['source']) ? $_SESSION['source'] : '';
$destination = isset($_SESSION['destination']) ? $_SESSION['destination'] : '';

// Fetch route coordinates based on source and destination
$route_query = $conn->prepare("SELECT latitude, longitude FROM station WHERE source = ? OR destination = ?");
if (!$route_query) {
    die("Prepare failed: " . $conn->error);
}

$route_query->bind_param("ss", $source, $destination);
$route_query->execute();
$route_query->bind_result($latitude, $longitude);

// Store coordinates for the map
$trainRoute = array(); // Use array() instead of []
while ($route_query->fetch()) {
    $trainRoute[] = array($latitude, $longitude); // Use array() instead of []
}

$route_query->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Map Tracking</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        #map {
            height: 600px; /* Set the height of the map */
            width: 100%; /* Full width */
        }
    </style>
</head>
<body>

<h1 class="text-center">Train Map Tracking</h1>
<div id="map"></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    // Initialize the map
    const map = L.map('map').setView([28.6139, 77.2090], 5); // Default location (New Delhi)

    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Train route coordinates from PHP
    const trainRoute = <?php echo json_encode($trainRoute); ?>;

    // Add the train route to the map
    const routePolyline = L.polyline(trainRoute, { color: 'blue' }).addTo(map);

    // Fit map to the route
    map.fitBounds(routePolyline.getBounds());

    // Add markers for each station
    trainRoute.forEach((coord, index) => {
        L.marker(coord)
            .addTo(map)
            .bindPopup(`Station ${index + 1}: ${coord[0]}, ${coord[1]}`)
            .openPopup();
    });
</script>

</body>
</html>

<?php
$conn->close(); // Close the database connection
?>
