<?php
// Start the session
session_start();
ob_start();


// Include the database connection
include("connect.php");


// Prepare the SQL statement to get the last ticket record
$r = $conn->query("SELECT train_number, train_name, source, destination, departure_time, arrival_time FROM ticket ORDER BY ticket_id DESC LIMIT 1");

// Initialize variables
$train_number = '';
$train_name = '';
$source = '';
$destination = '';
$departure_time = '';
$arrival_time = '';

// Check if there are results
if ($row = $r->fetch_assoc()) {
    // Fetch the last record
    $train_number = htmlspecialchars($row["train_number"]);
    $train_name = htmlspecialchars($row["train_name"]);
    $source = htmlspecialchars($row["source"]);
    $destination = htmlspecialchars($row["destination"]);
    $departure_time = htmlspecialchars($row["departure_time"]);
    $arrival_time = htmlspecialchars($row["arrival_time"]);
} else {
    echo "No records found.";
}


// Close database connection 
$conn->close(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Train Ticket Receipt</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-gray-100 p-6">
<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Train Ticket Receipt</h1>
            <p class="text-gray-600">Thank you for booking with us!</p>
        </div>
        <img alt="Company Logo" class="w-24 h-24" height="100" src="a.jpg" width="100"/>
    </div>
    <div class="mb-6">
        <h2 class="text-xl font-semibold mb-2">Journey Details</h2>
        <table class="min-w-full bg-white">
            <thead>
            <tr>
                <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">Train Number</th>
                <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">Train Name</th>
                <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">Source</th>
                <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">Destination</th>
                <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">Departure Time</th>
                <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">Arrival Time</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td class="py-2 px-4 border-b border-gray-200"><?php echo $train_number; ?></td>
                <td class="py-2 px-4 border-b border-gray-200"><?php echo $train_name; ?></td>
                <td class="py-2 px-4 border-b border-gray-200"><?php echo $source; ?></td>
                <td class="py-2 px-4 border-b border-gray-200"><?php echo $destination; ?></td>
                <td class="py-2 px-4 border-b border-gray-200"><?php echo $departure_time; ?></td>
                <td class="py-2 px-4 border-b border-gray-200"><?php echo $arrival_time; ?></td>
            </tr>
            </tbody>
        </table>
    </div>
    
    <div class="mb-6">
    <h2 class="text-xl font-semibold mb-2">Passenger Information</h2>
    <table class="min-w-full bg-white">
        <thead>
        <tr>
        <?php$tickets = array_reverse($tickets);?>
            <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">Ticket No</th>
            
            <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">Name</th>
            <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">Age</th>
            <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">Gender</th>
        </tr>
        </thead>
        <tbody>
        <?php
// Reconnect to the database with XAMPP settings from config.php
require_once __DIR__ . "/config.php";
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to display last inserted tickets
function display_last_inserted_tickets($conn, $count) {
    $result = $conn->query("SELECT ticket_no,  name, age, gender FROM ticket1 ORDER BY ticket_no DESC LIMIT $count");

    if ($result && $result->num_rows > 0) {
        $tickets = array();
        while ($row = $result->fetch_assoc()) {
            $tickets[] = $row; // Store each row in the tickets array
        }

        // Reverse the array to display in ascending order
        $tickets = array_reverse($tickets);

        // Display the tickets
        foreach ($tickets as $ticket) {
            echo "<tr>
                    <td class='py-2 px-4 border-b border-gray-200'>" . htmlspecialchars($ticket['ticket_no']) . "</td>
                    
                    <td class='py-2 px-4 border-b border-gray-200'>" . htmlspecialchars($ticket['name']) . "</td>
                    <td class='py-2 px-4 border-b border-gray-200'>" . htmlspecialchars($ticket['age']) . "</td>
                    <td class='py-2 px-4 border-b border-gray-200'>" . htmlspecialchars($ticket['gender']) . "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5' class='py-2 px-4 border-b border-gray-200 text-center'>No tickets found</td></tr>";
    }
}

// If there are passengers in the session, display their tickets
if (isset($_SESSION['passengers']) && !empty($_SESSION['passengers'])) {
    display_last_inserted_tickets($conn, count($_SESSION['passengers']));
} else {
    echo "<tr><td colspan='5' class='py-2 px-4 border-b border-gray-200 text-center'>No passengers in session</td></tr>";
}

$conn->close();
?>


        </tbody>
    </table>
</div>

    
    <div class="text-center">
        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg mr-2" onclick="window.print()">Print</button>
        <button class="bg-green-500 text-white px-4 py-2 rounded-lg" onclick="downloadPDF()">Download PDF</button>
    </div>
</div>


<script>
    function downloadPDF() {
        const element = document.body.innerHTML;
        const opt = {
            margin: 1,
            filename: 'train_ticket_receipt.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2 },
            jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
        };
        html2pdf().from(element).set(opt).save();
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
</body>
</html>
<style>
    body {
    font-family: 'Roboto', sans-serif;
}

.bg-gray-100 {
    background-color: #f7fafc;
}

.max-w-3xl {
    max-width: 768px;
}

.mx-auto {
    margin-left: auto;
    margin-right: auto;
}

.bg-white {
    background-color: #ffffff;
}

.p-8 {
    padding: 2rem;
}

.rounded-lg {
    border-radius: 0.5rem;
}

.shadow-lg {
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.text-2xl {
    font-size: 1.5rem;
}

.font-bold {
    font-weight: 700;
}

.text-gray-600 {
    color: #718096;
}

.mb-6 {
    margin-bottom: 1.5rem;
}

.text-xl {
    font-size: 1.25rem;
}

.font-semibold {
    font-weight: 600;
}

.min-w-full {
    min-width: 100%;
}

.py-2 {
    padding-top: 0.5rem;
    padding-bottom: 0.5rem;
}

.px-4 {
    padding-left: 1rem;
    padding-right: 1rem;
}

.border-b {
    border-bottom: 1px solid #e2e8f0;
}

.border-gray-200 {
    border-color: #edf2f7;
}

.bg-gray-100 {
    background-color: #f7fafc;
}

.text-left {
    text-align: left;
}

.text-sm {
    font-size: 0.875rem;
}

.text-gray-700 {
    color: #4a5568;
}

.text-center {
    text-align: center;
}

.bg-blue-500 {
    background-color: #4299e1;
}

.text-white {
    color: #ffffff;
}

.px-4 {
    padding-left: 1rem;
    padding-right: 1rem;
}

.py-2 {
    padding-top: 0.5rem;
    padding-bottom: 0.5rem;
}

.rounded-lg {
    border-radius: 0.5rem;
}

.mr-2 {
    margin-right: 0.5rem;
}

.bg-green-500 {
    background-color: #48bb78;
}
</style>