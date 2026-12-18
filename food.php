<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Food Order</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Optional custom styles */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    input:focus, textarea:focus {
      border-color: #4ade80; /* Tailwind green-400 */
      outline: none;
      box-shadow: 0 0 0 3px rgba(74, 222, 128, 0.3); /* green ring */
    }
  </style>
</head>
<body class="bg-gray-100 p-4">

  <!-- Food Ordering Section -->
  <main class="max-w-2xl mx-auto">
    <section class="bg-white p-6 rounded-lg shadow-lg">
      <h2 class="text-xl font-bold mb-4 text-gray-800">Order Food</h2>
      <form class="space-y-4">
        <div class="flex flex-col md:flex-row md:space-x-4">
          <div class="flex-1">
            <label for="train-number" class="block text-sm font-medium text-gray-700">Train Number</label>
            <input type="text" id="train-number" name="train-number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" placeholder="Enter train number">
          </div>
          <div class="flex-1 mt-4 md:mt-0">
            <label for="seat-number" class="block text-sm font-medium text-gray-700">Seat Number</label>
            <input type="text" id="seat-number" name="seat-number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" placeholder="Enter seat number">
          </div>
        </div>

        <div>
          <label for="food-items" class="block text-sm font-medium text-gray-700">Food Items</label>
          <textarea id="food-items" name="food-items" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" placeholder="Enter food items"></textarea>
        </div>

        <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-md shadow-md hover:bg-green-700 transition duration-200">
          Order Food
        </button>
      </form>
    </section>
  </main>

</body>
</html>
