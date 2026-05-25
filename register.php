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
    background-color: #e6ffed;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    animation: fadeInBody 0.6s ease-in;
  }

  @keyframes fadeInBody {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .container {
    width: 100%;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .form-box {
    background-color: #fff;
    padding: 30px 40px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 400px;
    animation: fadeInForm 0.8s ease-in-out;
  }

  @keyframes fadeInForm {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
  }

  .form-box h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2e7d32;
    animation: fadeInTitle 1s ease-in-out;
  }

  @keyframes fadeInTitle {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .form-box input[type="text"],
  .form-box input[type="email"],
  .form-box input[type="password"],
  .form-box input[type="tel"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
  }

  .form-box button {
    width: 100%;
    padding: 10px;
    background-color: #2e7d32;
    color: white;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .form-box button:hover {
    background-color: #1b5e20;
  }

  .form-box p {
    text-align: center;
    margin-top: 15px;
  }

  .form-box a {
    color: #2e7d32;
    text-decoration: none;
  }
</style>

</head>
<body>

<div class="container ">
  <div class="form-box">
    
    <h2 class="text-success mb-4">🙎‍♂️ Register as a Donor</h2>

     <form method="POST">
         <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" required autocomplete="new-name" value="">
         </div>
         <div class="mb-3">
        <label>Address</label>
        <input type="text" name="address" required autocomplete="new-address" value="">
        </div>

        <div class="mb-3">
        <label>Phone Number</label>
        <input type="number" name="phoneno" required autocomplete="new-phoneno" value="">
        </div>
        <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" required autocomplete="new-email" value="">
          <div>
            <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" required autocomplete="new-password" value=""> 
           <div>
        <div class="mb-3">
        <label>Role</label>
        <select name="role" required>
            <option value="donor">Donor</option>
            
        </select>
        </div>
        <button type="submit" name="register">Register</button>
     </form>

     <div class="text-center mt-3">
        Already have an account? <a href="login.php">Login here</a>
      </div>
   </div>
</div>

</body>
</html>


















































