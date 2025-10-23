<?php
include('config.php');
session_start();

// If already logged in, redirect to admin
if (isset($_SESSION['admin'])) {
  header('Location: admin.php');
  exit;
}

// Handle login
if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = md5($_POST['password']); // MD5 encryption

  $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $_SESSION['admin'] = $username;
    header('Location: admin.php');
    exit;
  } else {
    $error = "❌ Invalid username or password.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VaaSmart Admin Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center h-screen bg-gray-100 font-sans">
  <div class="bg-white shadow-lg p-8 rounded w-96 text-center">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">🔐 VaaSmart Admin Login</h1>
    <?php if (isset($error)) echo "<p class='text-red-600 mb-4'>$error</p>"; ?>

    <form method="POST">
      <input type="text" name="username" placeholder="Username" required class="w-full border p-2 mb-4 rounded">
      <input type="password" name="password" placeholder="Password" required class="w-full border p-2 mb-4 rounded">
      <button type="submit" name="login" class="bg-blue-600 text-white px-6 py-2 rounded w-full">Login</button>
    </form>
  </div>
</body>
</html>
