<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Train Ticket Receipt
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
 <body class="bg-gray-100 p-6">
  <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-lg">
   <div class="flex justify-between items-center mb-6">
    <div>
     <h1 class="text-2xl font-bold">
      Train Ticket Receipt
     </h1>
     <p class="text-gray-600">
      Thank you for booking with us!
     </p>
    </div>
    <img alt="Company Logo" class="w-24 h-24" height="100" src="https://storage.googleapis.com/a1aa/image/gKhMyj-4azn28HghowTsEyrsxd_uKgXrkbY6CvPRap0.jpg" width="100"/>
   </div>
   <div class="mb-6">
    <h2 class="text-xl font-semibold mb-2">
     Journey Details
    </h2>
    <table class="min-w-full bg-white">
     <thead>
      <tr>
       <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">
        Train Number
       </th>
       <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">
        Train Name
       </th>
       <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">
        Source
       </th>
       <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">
        Destination
       </th>
       <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">
        Departure Time
       </th>
       <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">
        Arrival Time
       </th>
      </tr>
     </thead>
     <tbody>
      <tr>
       <td class="py-2 px-4 border-b border-gray-200">
        12345
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        Express Train
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        City A
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        City B
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        10:00 AM
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        2:00 PM
       </td>
      </tr>
     </tbody>
    </table>
   </div>
   <div class="mb-6">
    <h2 class="text-xl font-semibold mb-2">
     Passenger Information
    </h2>
    <table class="min-w-full bg-white">
     <thead>
      <tr>
       <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">
        Seat Number
       </th>
       <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">
        Name
       </th>
       <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">
        Age
       </th>
       <th class="py-2 px-4 border-b border-gray-200 bg-gray-100 text-left text-sm font-semibold text-gray-700">
        Gender
       </th>
      </tr>
     </thead>
     <tbody>
      <tr>
       <td class="py-2 px-4 border-b border-gray-200">
        21A
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        John Doe
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        30
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        Male
       </td>
      </tr>
      <tr>
       <td class="py-2 px-4 border-b border-gray-200">
        21B
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        Jane Smith
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        28
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        Female
       </td>
      </tr>
      <tr>
       <td class="py-2 px-4 border-b border-gray-200">
        21C
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        Alice Johnson
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        25
       </td>
       <td class="py-2 px-4 border-b border-gray-200">
        Female
       </td>
      </tr>
     </tbody>
    </table>
   </div>
   
   <div class="text-center">
    <button class="bg-blue-500 text-white px-4 py-2 rounded-lg mr-2" onclick="window.print()">
     Print
    </button>
    <button class="bg-green-500 text-white px-4 py-2 rounded-lg" onclick="downloadPDF()">
     Download PDF
    </button>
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js">
  </script>
 </body>
</html>