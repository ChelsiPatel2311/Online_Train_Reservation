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

<html>
<head>
    <title>Quick Search</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>
<body class="bg-white text-black">
    <div class="container mx-auto p-4">
        <div class="text-left">
            <h1 class="text-blue-500 text-xl font-bold">Quick</h1>
            <h2 class="text-4xl font-bold">Search hotel </h2>
        </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mt-6">
            <div class="flex items-center">
                <img src="hotel/d.jpg" alt="Image of Delhi" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Delhi</h3>
                    <p>Hotels, Budget Hotels, Resorts, Best Hotels, Near IGI Airport</p>
                </div>
            </div>
            <div class="flex items-center">
                <img src="hotel/g.jpg" alt="Image of Goa" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Goa</h3>
                    <p>Hotels, Budget Hotels, Resorts, Best Hotels, North Goa, Villas</p>
                </div>
            </div>
            <div class="flex items-center">
                <img src="hotel/b.jpg" alt="Image of Bangalore" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Bangalore</h3>
                    <p>Hotels, Budget Hotels, Resorts, Near Airport, Guhantara Resort</p>
                </div>
            </div>
        
            <div class="flex items-center">
                <img src="hotel/m.jpg" alt="Image of Mumbai" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Mumbai</h3>
                    <p>Hotels, Budget Hotels, Resorts, Couple Hotels, Near Mumbai Airport</p>
                </div>
            </div>
           
            <div class="flex items-center">
                <img src="hotel/j.jpg" alt="Image of Jaipur" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Jaipur</h3>
                    <p>Hotels, Resorts, Budget Hotels, Best Hotels, Near Railway Station</p>
                </div>
            </div>
            <div class="flex items-center">
                <img src="hotel/ma.jpg" alt="Image of Manali" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Manali</h3>
                    <p>Hotels, Resorts, Budget Hotels, Best Hotels, Near Mall Road</p>
                </div>
            </div>
          
            <div class="flex items-center">
                <img src="hotel/p.jpg" alt="Image of Pune" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Pune</h3>
                    <p>Hotels, Resorts, Budget Hotels, Best Hotels</p>
                </div>
            </div>
            <div class="flex items-center">
                <img src="hotel/v.jpg" alt="Image of Varanasi" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Varanasi</h3>
                    <p>Hotels, Resorts, Budget Hotels, Best Hotels</p>
                </div>
            </div>
            <div class="flex items-center">
                <img src="hotel/u.jpg" alt="Image of Udaipur" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Udaipur</h3>
                    <p>Hotels, Resorts, Budget Hotels, Best Hotels</p>
                </div>
            </div>
            <div class="flex items-center">
                <img src="hotel/h.jpg" alt="Image of Hyderabad" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Hyderabad</h3>
                    <p>Hotels, Resorts, Budget Hotels, Best Hotels</p>
                </div>
            </div>
            <div class="flex items-center">
                <img src="hotel/k.jpg" alt="Image of Kolkata" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Kolkata</h3>
                    <p>Hotels, Resorts, Budget Hotels, Best Hotels</p>
                </div>
            </div>
           
            <div class="flex items-center">
                <img src="hotel/t.jpg" alt="Image of Tirupati" class="rounded-full w-16 h-16">
                <div class="ml-4">
                    <h3 class="font-bold">Tirupati</h3>
                    <p>Hotels, Resorts, Budget Hotels, Best Hotels</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>



<html>
 <head>
  <title>
   Top Hotels
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
 </head>
 <body class="bg-gray-100">
  <div class="container mx-auto p-4">
   <h1 class="text-3xl font-bold mb-6">
    Top Hotels
   </h1>
   <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Hotel 1 -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
     <img alt="Interior of IRCTC Guest House Food Station and Shopping Lounge" class="w-full h-48 object-cover" height="400" src="https://storage.googleapis.com/a1aa/image/giRMyZbl8BNeahpGe7xdIcMRumpjj67tfM6lkmDoA4E.jpg" width="600"/>
     <div class="p-4">
      <h2 class="text-xl font-bold mb-2">
       IRCTC GUEST HOUSE FOOD STATION AND SHOPPING LOUNGE
      </h2>
      <p class="text-gray-600 mb-2">
       <i class="fas fa-bed">
       </i>
       1 Room per night
      </p>
      <p class="text-gray-600 mb-2">
       <i class="fas fa-map-marker-alt">
       </i>
       Katra
      </p>
      <p class="text-2xl font-bold mb-4">
       RS. 532/-
      </p>
      <button class="bg-blue-500 text-white px-4 py-2 rounded">
       Book Now
      </button>
     </div>
    </div>
    <!-- Hotel 2 -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
     <img alt="Interior of Crescent Park - Chennai" class="w-full h-48 object-cover" height="400" src="https://storage.googleapis.com/a1aa/image/MKsiJk8d2CyRNxJuKaB9bK8U2Y-49iNhiM78jh1T33E.jpg" width="600"/>
     <div class="p-4">
      <h2 class="text-xl font-bold mb-2">
       CRESCENT PARK - CHENNAI
      </h2>
      <p class="text-gray-600 mb-2">
       <i class="fas fa-bed">
       </i>
       1 Room per night
      </p>
      <p class="text-gray-600 mb-2">
       <i class="fas fa-map-marker-alt">
       </i>
       Chennai
      </p>
      <p class="text-2xl font-bold mb-4">
       RS. 2796/-
      </p>
      <button class="bg-blue-500 text-white px-4 py-2 rounded">
       Book Now
      </button>
     </div>
    </div>
    <!-- Hotel 3 -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
     <img alt="Exterior of MPT Avantika, Ujjain" class="w-full h-48 object-cover" height="400" src="https://storage.googleapis.com/a1aa/image/vdP5qQewqBEuGI7f1atJuNn3AmELFLnyHrLgH9cb6dw.jpg" width="600"/>
     <div class="p-4">
      <h2 class="text-xl font-bold mb-2">
       MPT AVANTIKA, UJJAIN
      </h2>
      <p class="text-gray-600 mb-2">
       <i class="fas fa-bed">
       </i>
       1 Room per night
      </p>
      <p class="text-gray-600 mb-2">
       <i class="fas fa-map-marker-alt">
       </i>
       Ujjain
      </p>
      <p class="text-2xl font-bold mb-4">
       RS. 1050/-
      </p>
      <button class="bg-blue-500 text-white px-4 py-2 rounded">
       Book Now
      </button>
     </div>
    </div>
    <!-- Hotel 4 -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
     <img alt="Interior of Rahi Tourist Bungalow, Varanasi" class="w-full h-48 object-cover" height="400" src="https://storage.googleapis.com/a1aa/image/wGhjRnddTdWeBRE4MJy3xn1CQrF4cbRQBcHEmPyYSDQ.jpg" width="600"/>
     <div class="p-4">
      <h2 class="text-xl font-bold mb-2">
       RAHI TOURIST BUNGALOW, VARANASI
      </h2>
      <p class="text-gray-600 mb-2">
       <i class="fas fa-bed">
       </i>
       1 Room per night
      </p>
      <p class="text-gray-600 mb-2">
       <i class="fas fa-map-marker-alt">
       </i>
       Varanasi
      </p>
      <p class="text-2xl font-bold mb-4">
       RS.2700/-
      </p>
      <button class="bg-blue-500 text-white px-4 py-2 rounded">
       Book Now
      </button>
     </div>
    </div>
   </div>
  </div>
 </body>
</html>
