<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Button Layout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            padding-top: 120px; /* Space at the top of the page */
            text-align: center; /* Center the content */
        }
        .button-container {
            display: flex; /* Use flexbox for layout */
            flex-wrap: wrap; /* Allow wrapping to the next line */
            justify-content: center; /* Center the buttons horizontally */
            margin: 20px; /* Margin around the container */
        }
        .button-container div {
            margin: 50px; /* Margin around each button group */
            flex: 0 0 22%; /* Set width to approximately 22% for 4 items per row */
            max-width: 100px; /* Optional: Set a max width for the buttons */
        }
        .a {
            display: inline-block; /* Make it behave like a button */
            width: 100px;
            height: 100px;
            border-radius: 50%; /* Circular shape */
            background-color: #007BFF; /* Button color */
            color: white; /* Text color */
            text-align: center; /* Center text */
            line-height: 100px; /* Center text vertically */
            text-decoration: none; /* Remove underline */
            font-size: 48px; /* Font size for the icon */
            cursor: pointer; /* Pointer cursor on hover */
            transition: background-color 0.3s; /* Smooth transition for hover effect */
        }

        .a:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }

        .text {
            display: block; /* Make the text a block element */
            margin-top: 10px; /* Space between the button and the text */
            font-size: 16px; /* Font size for the text */
            color: #333; /* Text color */
        }
    </style>
</head>
<body>
    <div class="button-container">
        <div>
            <a href="https://www.example.com" class="a">
                <i class="fas fa-hotel text-3xl"></i> <!-- Font Awesome icon -->
            </a>
            <span class="text">HOTELS</span> <!-- Text below the link -->
        </div>
        <div>
            <a href="https://www.example.com" class="a">
                <i class="fas fa-concierge-bell text-3xl"></i> <!-- Font Awesome icon -->
            </a>
            <span class="text">E-CATERING</span> <!-- Text below the link -->
        </div>
        <div>
            <a href="https://www.example.com" class="a">
                <i class="fas fa-umbrella-beach text-3xl"></i> <!-- Font Awesome icon -->
            </a>
            <span class="text">HOLIDAY PACKAGES</span> <!-- Text below the link -->
        </div>
        <div>
            <a href="https://www.example.com" class="a">
                <i class="fas fa-mountain icon"></i> <!-- Font Awesome icon -->
            </a>
            <span class="text">HILL RAILWAYS</span> <!-- Text below the link -->
        </div>
    </div>
    <div class="button-container">
        <div>
            <a href="https://www.example.com" class="a">
                <i class="fas fa-train text-3xl"></i> <!-- Font Awesome icon -->
            </a>
            <span class="text">TOURIST TRAIN</span> <!-- Text below the link -->
        </div>
        <div>
            <a href="https://www.example.com" class="a">
                <i class="fas fa-mountain icon"></i> <!-- Font Awesome icon -->
            </a>
            <span class="text">Click Me</span> <!-- Text below the link -->
        </div>
        <div>
            <a href="https://www.example.com" class="a">
                <i class="fas fa-subway text-3xl"></i> <!-- Font Awesome icon -->
            </a>
            <span class="text">CHARTER TRAIN</span>
    </div>
    <div>
            <a href="https://www.example.com" class="a">
                <i class="fas fa-mountain icon"></i> <!-- Font Awesome icon -->
            </a>
            <span class="text">Click Me</span>
    </div>
    </div>
    </body>
    </html>