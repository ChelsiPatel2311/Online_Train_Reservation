<?php
// Start the session
session_start();



// If the user is logged in, you can include the header
include("header1.html");

// You can also display a welcome message or the user's email
//echo "Welcome, " . htmlspecialchars($_SESSION['email']) . "!";

// Configuration (XAMPP settings from config.php)
require_once __DIR__ . "/config.php";

// Connect to database 
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection 
if ($conn->connect_error) {     
    die("Connection failed: " . $conn->connect_error); 
}  

// Function to validate input 
function validate_input($data) {     
    return !empty($data['no']) && !empty($data['name']) && !empty($data['age']) && !empty($data['gender']) && !empty($data['con']); 
}  

// Function to add multiple passengers 
function add_multiple_passengers($conn) {     
    // Clear previous passengers from session     
    $_SESSION['passengers'] = array();      

    $nos = $_POST['no']; // Get the no field
    $names = $_POST['name'];     
    $ages = $_POST['age'];     
    $genders = $_POST['gender'];     
    $contacts = $_POST['con'];      

    $insertedCount = 0; // To count successfully inserted records     
    $passengers = array(); // Changed to array() for compatibility      

    for ($i = 0; $i < count($names); $i++) {
        $no = $nos[$i]; // Get the no for each passenger
        $name = $names[$i];         
        $age = $ages[$i];         
        $gender = $genders[$i];         
        $contact = $contacts[$i];          

        // Prepare and bind         
        $stmt = $conn->prepare("INSERT INTO passenger (no, name, age, gender, contact) VALUES (?, ?, ?, ?, ?)");         
        $stmt->bind_param("ssiss", $no, $name, $age, $gender, $contact); // Corrected binding types

        if ($stmt->execute()) {             
            $insertedCount++;             
            // Add passenger to the array             
            $passengers[] = array(                 
                'no' => $no, // Add no to the array
                'name' => $name,                 
                'age' => $age,                 
                'gender' => $gender,                 
                'contact' => $contact             
            );         
        } else {             
            echo "Error adding passenger: " . $stmt->error . "<br>";         
        }     
    }     
    $stmt->close();     

    // Store the passengers in session     
    if ($insertedCount > 0) {         
        $_SESSION['passengers'] = $passengers;     
    }         

    return $insertedCount; 
}  

// Handle form submission 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['insert'])) {     
    if (validate_input($_POST)) {         
        $insertedCount = add_multiple_passengers($conn);         
        echo "<div class='success-message'>$insertedCount passenger(s) added successfully!</div>";     
    } else {         
        echo "<div class='error-message'>Please fill in all fields.</div>";     
    } 
} 

// Function to display passengers 
function display_passengers() {     
    // Check if passengers are stored in session     
    if (isset($_SESSION['passengers'])) {         
        $passengers = $_SESSION['passengers'];         
        echo "<h2>Passenger List:</h2>";         
        echo "<table class='passenger-table'>                 
                <tr>                     
                    <th>No</th>                     
                    <th>Name</th>                     
                    <th>Age</th>                     
                    <th>Gender</th>                     
                    <th>Contact</th>                 
                </tr>";         
        foreach ($passengers as $passenger) {             
            echo "<tr>                     
                    <td>" . htmlspecialchars($passenger['no']) . "</td>                     
                    <td>" . htmlspecialchars($passenger['name']) . "</td>                     
                    <td>" . htmlspecialchars($passenger['age']) . "</td>                     
                    <td>" . htmlspecialchars($passenger['gender']) . "</td>                     
                    <td>" . htmlspecialchars($passenger['contact']) . "</td>                   
                  </tr>";         
        }         
        echo "</table>";     
    } else {         
        echo "<h2>No Passengers Found</h2>";     
    }

    // "Continue" button
    echo "<form method='post' action='n.php'>"; // Update action as needed
    echo "<button type='submit' name='continue' class='continue-button'>Continue</button>";
    echo "</form>";
}

// CSS for styling
echo "
   <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e9ecef;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            
        }
        h2 {
            color: #343a40;  
            text-align: center; 
            margin-top: 120px; 
            font-size: 24px;
        }
        .passenger-table {
            width: 80%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }
        .passenger-table th, .passenger-table td {
            border: 1px solid #dee2e6;
            padding: 12px;
            text-align: left;
        }
        .passenger-table th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        .passenger-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .passenger-table tr:hover {
            background-color: #e2e6ea;
        }
        .continue-button {
            display: block; 
            margin: 20px auto; 
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .continue-button:hover {
            background-color: #218838;
        }
        .success-message {
            color: #28a745;
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
        }
        .error-message {
            color: #dc3545;
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
        }
    </style>
";


// Display passengers after insertion 
display_passengers();  

// Close database connection 
$conn->close(); 
?>
