<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);
    $phoneno  = mysqli_real_escape_string($conn, $_POST['phoneno']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $role     = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO user (name, address, phoneno, email, password, role)
            VALUES ('$name', '$address', '$phoneno', '$email', '$password', '$role')";

    if ($conn->query($sql)) {
        echo "<script>alert('Registration successful! Please login.'); window.location='login.php';</script>";
    } else {
        echo "<div class='error'>Error: " . $conn->error . "</div>";
    }
}
?>






<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | Food Waste Reduction</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
     background-image: url('assests/images/download%20(1).jfif');
     background-size: cover;
     background-position: center;
     background-repeat: no-repeat;
     background-color: #76ca76ff;

      font-family: 'Segoe UI', sans-serif;
      animation: fadeIn 0.6s ease-in;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .form-container {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px #ccc;
      animation: fadeIn 0.8s ease-in-out;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2e7d32;
      animation: fadeIn 1s ease-in-out;
    }

    .form-control {
      margin-bottom: 15px;
    }

    .btn-success {
      width: 100%;
    }

    .login-link {
      text-align: center;
      margin-top: 15px;
    }

    .login-link a {
      color: #2e7d32;
      text-decoration: none;
    }

    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="form-container mt-5">
    <h2><i class="bi bi-person-heart"></i> Register as a Donor</h2>
    <form action="donor_register.php" method="POST">
        <div class="mb-3">
          <label>Name</label>
         <input type="text" name="name" class="form-control" placeholder="name" required autocomplete="new-name" value="">
        </div>
        <div class="mb-3">
          <label>Address</label>
         <input type="text" name="address" class="form-control" placeholder="address" required autocomplete="new-address" value="">
        </div>
        <div class="mb-3">
          <label>Contact Number</label>
         <input type="tel" name="phoneno" class="form-control" placeholder="phoneno" required autocomplete="new-phoneno" value="">
        </div>
        <div class="mb-3">
          <label>Email</label>
         <input type="email" name="email" class="form-control" placeholder="email" required  autocomplete="new-email" value="">
        </div>
        <div class="mb-3">
          <label>Password</label>
         <input type="password" name="password" class="form-control" placeholder="password" required autocomplete="new-password" value="">
        </div>
        <div class="mb-3">
          <label>Confirm_password</label>
         <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
        </div>
         <button type="submit" class="btn btn-success">Register</button>
    </form>
    <div class="login-link">
      <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
  </div>

</body>
</html>
