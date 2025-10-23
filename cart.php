<?php
session_start();
require 'config.php';

// initialize cart
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// handle add/remove/checkout actions
$action = $_POST['action'] ?? $_GET['action'] ?? '';
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $pid = (int)$_POST['product_id'];
  $qty = max(1, (int)$_POST['qty']);
  if (isset($_SESSION['cart'][$pid])) {
    $_SESSION['cart'][$pid] += $qty;
  } else {
    $_SESSION['cart'][$pid] = $qty;
  }
  header('Location: cart.php');
  exit;
}
if ($action === 'remove' && isset($_GET['pid'])) {
  $pid = (int)$_GET['pid'];
  unset($_SESSION['cart'][$pid]);
  header('Location: cart.php');
  exit;
}
if ($action === 'checkout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  // basic checkout: save order to DB
  $name = $_POST['name'] ?? '';
  $email = $_POST['email'] ?? '';
  $phone = $_POST['phone'] ?? '';
  $address = $_POST['address'] ?? '';
  $payment = $_POST['payment'] ?? 'M-Pesa';

  // build items JSON and total
  $items = [];
  $total = 0.0;
  if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, name, price FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();
    foreach ($rows as $r) {
      $qty = $_SESSION['cart'][$r['id']];
      $items[] = ['id' => $r['id'], 'name' => $r['name'], 'qty' => $qty, 'price' => $r['price']];
      $total += $r['price'] * $qty;
    }
    $items_json = json_encode($items);
    $ins = $pdo->prepare("INSERT INTO orders (customer_name, email, phone, address, items, total, payment_method) VALUES (?,?,?,?,?,?,?)");
    $ins->execute([$name,$email,$phone,$address,$items_json,$total,$payment]);
    // clear cart
    $_SESSION['cart'] = [];
    header('Location: cart.php?success=1');
    exit;
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Cart - VaaSmart</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-50 font-sans">
  <div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-4">Your Cart</h1>

    <?php if(!empty($_SESSION['cart'])):
      $ids = array_keys($_SESSION['cart']);
      $placeholders = implode(',', array_fill(0, count($ids), '?'));
      $stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE id IN ($placeholders)");
      $stmt->execute($ids);
      $rows = $stmt->fetchAll();
    ?>
      <div class="bg-white rounded shadow p-4">
        <?php $grand = 0; foreach($rows as $r): $qty = $_SESSION['cart'][$r['id']]; $line = $r['price'] * $qty; $grand += $line; ?>
          <div class="flex items-center gap-4 border-b py-3">
            <img src="<?= htmlspecialchars($r['image'] ?: 'images/placeholder.png') ?>" class="w-20 h-20 object-cover rounded">
            <div class="flex-1">
              <div class="font-semibold"><?= htmlspecialchars($r['name']) ?></div>
              <div class="text-sm text-gray-600">Ksh <?= number_format($r['price'],2) ?> × <?= $qty ?></div>
            </div>
            <div class="text-right">
              <div class="font-bold">Ksh <?= number_format($line,2) ?></div>
              <a href="cart.php?action=remove&pid=<?= $r['id'] ?>" class="text-sm text-red-600">Remove</a>
            </div>
          </div>
        <?php endforeach; ?>

        <div class="mt-4 text-right">
          <div class="text-lg font-bold">Total: Ksh <?= number_format($grand,2) ?></div>
        </div>
      </div>

      <!-- Checkout form -->
      <form method="post" action="cart.php?action=checkout" class="mt-6 bg-white p-4 rounded shadow">
        <h2 class="font-semibold mb-3">Checkout</h2>
        <input name="name" required placeholder="Full name" class="w-full border p-2 rounded mb-2">
        <input name="email" required type="email" placeholder="Email" class="w-full border p-2 rounded mb-2">
        <input name="phone" required placeholder="Phone" class="w-full border p-2 rounded mb-2">
        <textarea name="address" required placeholder="Delivery address" class="w-full border p-2 rounded mb-2"></textarea>
        <select name="payment" class="w-full border p-2 rounded mb-2">
          <option value="M-Pesa">M-Pesa</option>
          <option value="Card">Card (offline sample)</option>
          <option value="Cash">Cash on delivery</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Place Order</button>
      </form>

    <?php else: ?>
      <div class="bg-white p-6 rounded shadow">Your cart is empty. <a href="products.php" class="text-blue-600">Shop now</a></div>
    <?php endif; ?>

    <?php if(isset($_GET['success'])): ?>
      <div class="mt-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded">Order placed successfully! We'll be in touch.</div>
    <?php endif; ?>
  </div>
</body>
</html>
