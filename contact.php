<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $subject = trim($_POST['subject'] ?? '');
  $message = trim($_POST['message'] ?? '');
  if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $message) {
    $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?,?,?,?)");
    $stmt->execute([$name,$email,$subject,$message]);
    header('Location: contact.php?sent=1');
    exit;
  } else {
    $error = 'Please complete the form correctly.';
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Contact - VaaSmart</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-50 font-sans">
  <div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-4">Contact Us</h1>
    <?php if(!empty($error)): ?><div class="p-3 bg-red-50 text-red-700 mb-4"><?=htmlspecialchars($error)?></div><?php endif; ?>
    <?php if(isset($_GET['sent'])): ?><div class="p-3 bg-green-50 text-green-700 mb-4">Message sent — thank you!</div><?php endif; ?>
    <form method="post" class="bg-white p-6 rounded shadow">
      <input name="name" placeholder="Your name" class="w-full border p-2 rounded mb-2" required>
      <input name="email" type="email" placeholder="Email" class="w-full border p-2 rounded mb-2" required>
      <input name="subject" placeholder="Subject" class="w-full border p-2 rounded mb-2">
      <textarea name="message" placeholder="Message" class="w-full border p-2 rounded mb-2" rows="6" required></textarea>
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Send</button>
    </form>
  </div>
</body>
</html>
