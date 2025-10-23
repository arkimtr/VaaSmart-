<?php
include('config.php');

// Function to display products for a category
function showCategory($conn, $category) {
  echo "<h2 class='text-2xl font-semibold mb-4 text-blue-700'>Category: {$category}</h2>";
  $stmt = $conn->prepare("SELECT * FROM products WHERE category = ?");
  $stmt->bind_param("s", $category);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    echo "<div class='grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6'>";
    while ($row = $result->fetch_assoc()) {
      echo "
        <div class='bg-white rounded-lg shadow p-4 text-center hover:shadow-lg transition'>
          <img src='{$row['image']}' alt='{$row['name']}' class='w-full h-48 object-cover rounded'>
          <h3 class='text-xl font-semibold mt-4'>{$row['name']}</h3>
          <p class='text-gray-600 text-sm'>{$row['description']}</p>
          <p class='mt-2 font-bold text-blue-600'>Ksh {$row['price']}</p>
        </div>";
    }
    echo "</div>";
  } else {
    echo "<p class='text-gray-600'>No products found in this category.</p>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VaaSmart Products</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
  <div class="container mx-auto p-8">
    <h1 class="text-4xl font-bold text-center mb-10 text-blue-700">🛍️ VaaSmart Products</h1>

    <nav class="flex justify-center mb-10 space-x-6 text-lg font-medium">
      <a href="products.php?category=Men" class="hover:text-blue-500">Men</a>
      <a href="products.php?category=Women" class="hover:text-blue-500">Women</a>
      <a href="products.php?category=Children" class="hover:text-blue-500">Children</a>
      <a href="products.php?category=Shoes" class="hover:text-blue-500">Shoes</a>
      <a href="products.php" class="text-gray-500 hover:text-blue-500">All</a>
    </nav>

    <?php
      // Check if category is selected
      if (isset($_GET['category'])) {
        $category = $_GET['category'];
        showCategory($conn, $category);
      } else {
        // Show all if no specific category is chosen
        showCategory($conn, "Men");
        showCategory($conn, "Women");


