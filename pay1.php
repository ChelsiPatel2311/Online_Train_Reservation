<html>
<head>
    <link rel="stylesheet" href="styles.css"> <!-- Link to the external CSS -->
    <style>
        /* styles.css */
        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: white;
        }

        .content-container {
            text-align: center; /* Center text inside the div */
            padding: 30px; /* Add padding around the container */
            border: 1px solid #ddd; /* Light gray border */
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        .relative {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 8rem; /* 32 */
            height: 8rem; /* 32 */
            border: 4px solid #BFDBFE; /* blue-200 */
            border-radius: 9999px; /* full */
        }

        .w-16 {
            width: 4rem; /* 16 */
        }

        .h-16 {
            height: 4rem; /* 16 */
        }

        .text-green-500 {
            color: #10B981; /* green-500 */
        }

        .mt-4 {
            margin-top: 1rem; /* 4 */
        }

        .text-xl {
            font-size: 1.25rem; /* xl */
        }

        .font-semibold {
            font-weight: 600; /* semi-bold */
        }

        .text-gray-700 {
            color: #374151; /* gray-700 */
        }

        .done-button {
            margin-top: 1rem; /* space above the button */
            padding: 10px 20px;
            background-color: #4CAF50; /* Green */
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }

        .done-button:hover {
            background-color: #45a049; /* Darker green */
        }
    </style>
</head>
<body>
    <div class="content-container">
        <div class="relative">
            <svg class="w-16 h-16 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293a1 1 0 00-1.414 1.414l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <p class="mt-4 text-xl font-semibold text-gray-700">Payment is completed</p>
        <button class="done-button" onclick="location.href='recipt.php'">Done</button> <!-- Adjust the URL -->
    </div>
</body>
</html>
