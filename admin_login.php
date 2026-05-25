<?php
session_start();
include 'db_connect.php';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT admin_id, password FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($admin_id, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['admin_id'] = $admin_id;
             $_SESSION['role'] = 'admin'; // ✅ Add this line here
            header("Location: admin_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid password!');</script>";
        }
    } else {
        echo "<script>alert('No admin found with that email!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   <style>
         body {
            background-image: url('assests/images/download%20(1).jfif');
            background-size: cover;
            background-position: center;
           background-repeat: no-repeat;
           background-color: #76ca76ff;
            font-family: Arial, sans-serif;
            
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
            width: 380px;
        }
        h2 {
            text-align: center;
            color: #27ae60;
        }
        input, button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }
        button {
            background: #27ae60;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #219150;
        }
        .register-link {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }
        .register-link a {
            color: #27ae60;
            text-decoration: none;
        }
        .error {
            color: red;
            text-align: center;
            font-size: 14px;
            margin-top: 8px;
        }
    </style>
</head>
<body>
  <div class="container mt-5">
    <form method="POST" class="p-4 border rounded bg-light shadow-sm">
      <h2 class="mb-4 text-success">🛡️ Admin Login</h2>
      <input type="email" name="email" class="form-control mb-3" placeholder="Admin Email" required autocomplete="new-email" value="">
      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required  autocomplete="new-password" value="">
      <button type="submit" name="login" class="btn btn-success w-100">Login</button>
    </form>
  </div>
</body>
</html>



























