
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Go Back Button</title>
    <style>
       

        button {
            color: white; /* Text color */
            background-color: green; /* Button background color */
            border: none; /* Remove default border */
            padding: 10px 20px; /* Add padding */
            border-radius: 5px; /* Rounded corners */
            font-size: 16px; /* Font size */
            cursor: pointer; /* Pointer cursor on hover */
            transition: background-color 0.3s; /* Smooth transition for background color */
            margin-top:50px;
        }

        button:hover {
            background-color: darkgreen; /* Darker green on hover */
        }
    </style>
    <script>
        function goBack() {
            window.history.back();
        }
    </script>
</head>
<body>

    <button onclick="goBack()">Go Back</button>

</body>
</html>

<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Bharat Gaurav Trains
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&amp;display=swap" rel="stylesheet"/>
  <style>
   body {
            font-family: 'Roboto', sans-serif;
        }
  </style>
 </head>
 <body class="bg-gray-100">
  <div class="container mx-auto p-4">
   <h1 class="text-3xl font-bold text-center mb-4">
    Bharat Gaurav Trains
   </h1>
   <p class="text-center mb-8">
    Indian Railways introduced the concept of operating tourist trains on theme based circuits under the banner of Bharat Gaurav Tourist Trains. The journeys undertaken on these trains are on the diverse circuits which are offered in the form of tour packages wherein services like off-board travel and excursions by buses, stay at hotels, tour guides, meals, travel insurance etc are provided along with comfortable train journey and allied onboard services.
   </p>
   <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
     <img alt="IRCTC’s Bharat Gaurav Tourist Train" class="w-full h-48 object-cover" height="400" src="turest/a.jpg" width="600"/>
     <div class="p-4">
      <h2 class="text-lg font-bold mb-2">
       IRCTC’s Bharat Gaurav Tourist Train
      </h2>
      <p>
      These trains have a mixed composition of Sleeper (Non-AC), AC III tier and AC II tier coaches. The exterior of these trains showcases popular Indian monuments, sculptures, landmarks, and dance forms etc having a total capacity of around 600 - 700 seats and are fitted with infotainment systematic and CCTV cameras and a well-equipped pantry car for preparing fresh meals onboard.
      </p>
     </div>
    </div>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
     <img alt="Deluxe AC Bharat Gaurav Tourist Train" class="w-full h-48 object-cover" height="400" src="turest/b.jpg" width="600"/>
     <div class="p-4">
      <h2 class="text-lg font-bold mb-2">
       Deluxe AC Bharat Gaurav Tourist Train
      </h2>
      <p>
      This train is fully air-conditioned with AC I, AC II and AC III tier accommodation onboard. The train has one dedicated modern kitchen car (flameless), two rail restaurants, coaches fitted with washrooms having shower cubicles, electronic safes in each cabin, foot massagers, infotainment system, CCTV cameras etc giving it a very exclusive semi-luxury feel. The total train capacity is 268 seats.
      </p>
     </div>
    </div>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
     <img alt="Karnataka Bharat Gaurav Tourist Train" class="w-full h-48 object-cover" height="400" src="turest/c.jpg" width="600"/>
     <div class="p-4">
      <h2 class="text-lg font-bold mb-2">
       Karnataka Bharat Gaurav Tourist Train
      </h2>
      <p>
      Government of Karnataka (GoK) in association with IRCTC is running Bharat Gaurav train for destinations such as Kashi, Prayag, Gaya and Ayodhya. The fully AC train has 11 AC III tier coaches and accommodates 700 tourists. It is equipped with a modified pantry car and the train exterior depicts prominent heritage and temples of Karnataka. Government of Karnataka is offering a subsidy to the pilgrims.
      </p>
     </div>
    </div>
   </div>
  </div>
 </body>
</html>
