<?php
session_start();
include('db.php');
include('links.php');


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

if ($user && $password === $user['password']) {
  $_SESSION['user_id'] = $user['user_id'];
  $_SESSION['role'] = $user['role'];
  $_SESSION['name'] = $user['user_name'];


        // Role ke hisaab se redirect karo:
        if ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
        } elseif ($user['role'] === 'receptionist') {
            header("Location: receptionist/dashboard.php");
        } elseif ($user['role'] === 'stylist') {
            header("Location: stylist/dashboard.php");
        } else {
            echo "Invalid role!";
        }
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
 <title>GLOW-LOUNGE SALON</title>
</head>
<body>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    body::before {
      content: "";
      background: url('https://as1.ftcdn.net/v2/jpg/02/19/38/54/1000_F_219385465_IQgSvWCyRjA0aR3nFffCqkDfjuCC85NG.jpg') no-repeat center center fixed;
      background-size: cover;
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      filter: blur(5px);
      z-index: -1;
    }

    .login-wrapper {
      width: 500px;
      padding: 40px;
      border-radius: 15px;
      background: linear-gradient(-135deg, #bce0b3 50%, #ffffff 50%);
      box-shadow: 0 8px 20px rgba(0,0,0,0.6);
      color: #333;
      position: relative;
      z-index: 1;
    }

    h2 {
      text-align: center;
  font-family: 'Playfair Display', serif;
      font-size: 2.7rem;
      margin-bottom: 30px;
      color:  #ffffff;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    input[type="email"],
    input[type="password"] {
      padding: 14px;
      margin: 10px 0;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      background: #f3f3f396;
    }

    label {
      font-size: 14px;
      margin-top: 10px;
      
    }

    .options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 13px;
      margin-top: 10px;
    }

    button {
      padding: 14px;
      background-color:#8bad83;
      color: white;
      border: none;
      border-radius: 8px;
      margin-top: 20px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.4s;
    }

    button:hover {
      background-color:20, 7, 9, 0.342;
      color: rgba(20, 7, 9, 0.342);
    }

    .footer {
      margin-top: 20px;
      text-align: center;
      font-size: 13px;
      color: #777;
    }

    a {
      color: #0432af;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
    .back a{
         display: flex;
      justify-content: center;
      align-items: center;
      font-size: 1.3rem;
      margin-top: 10px;
      color: rgb(59, 59, 59);
    }
  </style>
</head>
<body>
  <div class="login-wrapper">
    <h2> Login Form</h2>
   <form method="POST" action="">

 <?php if (!empty($error)) : ?>
    <div style="color: red; font-size: 17px; display: flex; justify-content: center; margin-bottom: 10px;">
      <?= $error ?>
    </div>
  <?php endif; ?>

  <label for="email">Email</label>
  <input type="email" id="email" name="email" placeholder="Enter your email" required>

  <label for="password">Password</label>
  <input type="password" id="password" name="password" placeholder="Enter your password" required>

  <div class="options">
    <label><input type="checkbox"   onclick="togglePassword()"> Show Password</label>
    <a href="#">Forgot Password?</a>
  </div>

 

  <button type="submit">LOGIN</button>
</form>

    <div class="footer">
      ©  login now glow lounge!
    </div>
  <div class="back">
    <a href="index.php">Back to home</a>
  </div>
  </div>


<script>
   function togglePassword() {
      const pw = document.getElementById("password");
      pw.type = pw.type === "password" ? "text" : "password";
    }
</script>
</body>
</html>
