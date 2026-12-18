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
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Food Menu</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="container mx-auto p-4">
    <h1 class="text-center text-2xl font-bold mb-4">Food Menu</h1>

    <!-- Sort Button -->
    <div class="flex justify-end mb-4">
      <button onclick="sortMenu()" class="bg-blue-500 text-white px-4 py-2 rounded text-sm">
        Sort A-Z
      </button>
    </div>

    <!-- Food Grid -->
    <div id="menuGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Cards will be added with JavaScript -->
    </div>

    <!-- Show More Button -->
    <div class="text-center mt-6">
      <button onclick="showMore()" class="bg-green-500 text-white px-6 py-2 rounded text-sm">
        Show More
      </button>
    </div>
  </div>

  <script>
    const foodItems = [
      { name: "Chowmein", desc: "Delicious stir-fried noodles.", img: "food/chowman.jpg" },
      { name: "Momos", desc: "Steamed dumplings with sauce.", img: "food/momoes.jpg" },
      { name: "Burger", desc: "Juicy grilled burger.", img: "food/burger.jpg" },
      { name: "Pizza", desc: "Cheesy pepperoni pizza.", img: "food/pizza.jpg" },
      { name: "Pasta", desc: "Creamy Alfredo pasta.", img: "food/pasta.jpg" },
      { name: "Sandwich", desc: "Fresh veggie sandwich.", img: "food/sandwich.jpg" },
      { name: "Fries", desc: "Crispy golden fries.", img: "food/frise.jpg" },
      { name: "Gujarati Thali", desc: "Traditional Gujarati meal platter.", img: "food/gujrati.jpg" },
      { name: "Punjabi Thali", desc: "Flavorful Punjabi-style thali.", img: "food/panjabi.jpg" },
      { name: "Dosa", desc: "Crispy South Indian dosa with chutney.", img: "food/dosa.jpg" },
      { name: "Idli", desc: "Soft steamed rice cakes with sambar.", img: "food/idli.jpg" },
      { name: "Bhel", desc: "Tangy and crunchy bhel puri.", img: "food/bhal.jpeg" },
      { name: "Vada Pav", desc: "Mumbai's famous spicy vada pav.", img: "food/vadapav.jpg" },
      { name: "Kachori", desc: "Crispy and spicy fried kachoris.", img: "food/kachori.jpg" },
      { name: "Chole Bature", desc: "Spicy chickpeas served with fluffy fried bread.", img: "food/chole.jpg" },
      { name: "Samosa", desc: "Crispy pastry filled with spicy potatoes.", img: "food/samosa.jpg" }
    ];

    let shownCount = 4;

    function renderMenu(items) {
      const grid = document.getElementById("menuGrid");
      grid.innerHTML = "";

      items.slice(0, shownCount).forEach(item => {
        const urlParam = encodeURIComponent(item.name);
        grid.innerHTML += `
          <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <img src="${item.img}" alt="${item.name}" class="w-full h-32 object-cover"/>
            <div class="p-4">
              <h2 class="text-lg font-semibold mb-2">${item.name}</h2>
              <p class="text-gray-600 mb-4 text-sm">${item.desc}</p>
              <a href="food.php?item=${urlParam}">
                <button class="bg-orange-500 text-white px-3 py-1 rounded text-sm">
                  Order Now
                </button>
              </a>
            </div>
          </div>
        `;
      });
    }

    function showMore() {
      if (shownCount < foodItems.length) {
        shownCount += 4;
        renderMenu(foodItems);
      }
    }

    function sortMenu() {
      foodItems.sort((a, b) => a.name.localeCompare(b.name));
      renderMenu(foodItems);
    }

    // Initial render
    renderMenu(foodItems);
  </script>
</body>
</html>
