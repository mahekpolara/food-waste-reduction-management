<?php
include 'db_connect.php';
session_start();

if (isset($_POST['submit'])) {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $contact  = $_POST['contact'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $role     = $_POST['role'];
    $address  = $_POST['address'];
    $city     = $_POST['city'];
    $state    = $_POST['state'];
    $pincode  = $_POST['pincode'];

    if ($password !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $check = $conn->prepare("SELECT * FROM receivers WHERE email = ?");
        if (!$check) {
            die("Prepare failed: " . $conn->error);
        }
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "Email already registered!";
        } else {
            $stmt = $conn->prepare("INSERT INTO receivers (name, email, contact_number, password, role, address, city, state, pincode, avaiability_status, register_on)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW())");
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("sssssssss", $name, $email, $contact, $hashed, $role, $address, $city, $state, $pincode);

            if ($stmt->execute()) {
                $_SESSION['full_name'] = $name;
                $_SESSION['email']     = $email;
                $_SESSION['role']      = 'receiver';
                header("Location: receiver_login.php");
                exit();
            } else {
                $error = "Registration failed: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Receiver Registration</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
      animation: fadeIn 1s ease-in-out;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <div class="form-container">
      <h2 class="text-success mb-4">🌱 Register as a Receiver</h2>

      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label>Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Contact Number</label>
          <input type="text" name="contact" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Role</label>
          <select name="role" class="form-select" required>
            <option value="">Choose your role</option>
            <option value="Ngo">🏥 NGO</option>
            <option value="pet_ngo">🐾 Pet NGO</option>
            <option value="bio_lab">🧪 Biolab</option>
            <option value="person">👤 Individual</option>
          </select>
        </div>


        <div class="mb-3">
          <label>Address</label>
          <input type="text" name="address" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>City</label>
          <input type="text" name="city" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>State</label>
          <input type="text" name="state" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Pincode</label>
          <input type="text" name="pincode" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Confirm Password</label>
          <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-success w-100">Register</button>
      </form>
       <div class="text-center mt-3">
        Already have an account? <a href="receiver_login.php">Login here</a>
    </div>>
     </div>
   
     
  </div>
</body>
</html>
