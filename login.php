<?php
session_start();

// ✅ Agar already login hai, direct view page bhej do
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: viewbooking.php");
    exit;
}

// ✅ Check jab form submit ho
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // 👇 Apna username & password yahan set karo
    $admin_user = "admin";
    $admin_pass = "12345";

    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION['loggedin'] = true;
        header("Location: viewbooking.php");
        exit;
    } else {
        $error = "❌ Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login | Prime Home Clean</title>
<style>
body {
  background: #0c0c0c;
  color: #fff;
  font-family: Arial, sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}
form {
  background: #1a1a1a;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 0 10px #00B8D4;
  width: 300px;
  text-align: center;
}
input {
  width: 90%;
  margin: 10px 0;
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #333;
  background: #101010;
  color: white;
}
button {
  background: #00B8D4;
  color: #000;
  border: none;
  padding: 10px 20px;
  font-weight: 700;
  border-radius: 8px;
  cursor: pointer;
}
button:hover { background: #fff; }
.error { color: #ff5757; font-size: 0.9rem; }
</style>
</head>
<body>
<form method="POST">
  <h2>Admin Login</h2>
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
  <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
</form>
</body>
</html>
