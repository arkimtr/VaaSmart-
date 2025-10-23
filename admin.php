<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VaaSmart Admin Panel</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">

  <!-- Navbar -->
  <nav class="bg-blue-600 text-white p-4">
    <div class="max-w-6xl mx-auto flex justify-between">
      <h1 class="font-bold text-xl">🛍️ VaaSmart Admin</h1>
      <a href="products.php" class="underline">View Site</a>
    </div>
  </nav>

  <div class="max-w-5xl mx-auto mt-10">
    <h2 class="text-3xl font-bold mb-6 text-center">Add New Product</h2>

    <!-- Product Upload Form -->
    <form method="POST" enctype="multipart/form-data" class="bg-white shadow-md rounded p-6 mb-10">
      <div class="grid md:grid-cols-2 gap-6">
        <div>
          <label class="block mb-2 font-medium">Product Name</label>
          <input type="text" name="name" required class="w-full border p-2 rounded">
        </div>

        <div>
          <label class="block mb-2 font-medium">Category</label>
          <select name="category" required class="w-full border p-2 rounded">
            <option value="">Select Category</option>
            <option value="Men">Men</option>
            <option value="Women">Women</option>
            <option value="Children">Children</option>
            <option value="Shoes">Shoes</option>
          </select>
        </div>

        <div>
          <label class="block mb-2 font-medium">Price (Ksh)</label>
          <input type="number" name="price" step="0.01" required class="w-full border p-2 rounded">
        </div>

        <div>
          <label class="block mb-2 font-medium">Image</label>
          <input type="file" name="image" accept="image/*" required class="w-full border p-2 rounded">
        </div>
      </div>

      <div class="mt-6">
        <label class="block mb-2 font-medium">Description</label>
        <textarea name="description" rows="3" required class="w-full border p-2 rounded"></textarea>
      </div>

      <button type="submit" name="add_product" class="mt-6 bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
        Add Product
      </button>
    </form>

    <?php
    // Handle product upload
    if (isset($_POST['add_product'])) {
      $name = $_POST['name'];
      $category = $_POST['category'];
      $price = $_POST['price'];
      $description = $_POST['description'];

      // Upload image
      $target_dir = "uploads/";
      $image_name = basename($_FILES["image"]["name"]);
      $target_file = $target_dir . time() . "_" . $image_name;

      if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO products (name, category, price, description, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $name, $category, $price, $description, $target_file);
        if ($stmt->execute()) {
          echo "<p class='text-green-600 font-semibold text-center'>✅ Product added successfully!</p>";
        } else {
          echo "<p class='text-red-600 text-center'>❌ Database error: " . $conn->error . "</p>";
        }
        $stmt->close();
      } else {
        echo "<p class='text-red-600 text-center'>⚠️ Failed to upload image.</p>";
      }
    }

    // Display existing products
    echo "<h2 class='text-2xl font-bold mt-12 mb-4 text-center'>Current Products</h2>";
    $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
    echo "<div class='grid sm:grid-cols-2 md:grid-cols-3 gap-6'>";
    while ($row = $result->fetch_assoc()) {
      echo "
      <div class='bg-white shadow rounded-lg p-4 text-center'>
        <img src='{$row['image']}' class='w-full h-40 object-cover rounded mb-2'>
        <h3 class='font-bold'>{$row['name']}</h3>
        <p class='text-gray-500 text-sm'>{$row['category']}</p>
        <p class='font-semibold text-blue-600'>Ksh {$row['price']}</p>
      </div>";
    }
    echo "</div>";

    $conn->close();
    ?>
  </div>

</body>
</html>

