<?php
require 'config.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();
if (!$product) {
  http_response_code(404);
  echo "Product not found.";
  exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($product['name']) ?> - VaaSmart</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">
  <div class="max-w-4xl mx-auto p-6">
    <div class="grid md:grid-cols-2 gap-6 bg-white rounded shadow p-6">
      <div>
        <img src="<?= htmlspecialchars($product['image'] ?: 'images/placeholder.png') ?>" alt="" class="w-full h-96 object-cover rounded">
      </div>
      <div>
        <h1 class="text-2xl font-bold"><?= htmlspecialchars($product['name']) ?></h1>
        <p class="text-sm text-gray-600 mt-2"><?= htmlspecialchars($product['category']) ?></p>
        <div class="mt-4 font-bold text-blue-600">Ksh <?= number_format($product['price'],2) ?></div>
        <p class="mt-4 text-gray-700"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

        <form method="post" action="cart.php" class="mt-6">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
          <div class="flex items-center gap-3">
            <label>Qty</label>
            <input name="qty" type="number" value="1" min="1" class="w-20 border rounded px-2 py-1">
          </div>
          <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Add to Cart</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
