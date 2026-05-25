<?php
include 'db_connect.php';
session_start();

if (!isset($_GET['id'])) {
    echo "<h3>Invalid receipt request.</h3>";
    exit();
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM donations WHERE id=$id");
if (mysqli_num_rows($result) !== 1) {
    echo "<h3>Donation not found.</h3>";
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Donation Receipt</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
          background-image: url('assests/images/download%20(1).jfif');
            background-size: cover;
            background-position: center;
           background-repeat: no-repeat;
           background-color: #76ca76ff;
      
      font-family: 'Segoe UI', sans-serif;
      padding: 40px;
    }
    .receipt {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px #ccc;
      max-width: 600px;
      margin: auto;
    }
    h2 {
      color: #27ae60;
    }
    .badge {
      font-size: 1em;
    }
     .btn-home {
      margin-top: 25px;
    }
  </style>
</head>
<body>
  <div class="receipt">
    <h2>✅ Donation Confirmed</h2>
    <p><strong>Donor Email:</strong> <?= htmlspecialchars($row['donar_email']) ?></p>
    <p><strong>Food Item:</strong> <?= htmlspecialchars($row['food_item']) ?></p>
    <p><strong>Quantity:</strong> <?= htmlspecialchars($row['quantity']) ?></p>
    <p><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
    <p><strong>Confirmed By:</strong> <?= htmlspecialchars($row['received_by']) ?></p>
    <p><strong>Confirmed On:</strong> <?= htmlspecialchars($row['received_date']) ?></p>
    <p><strong>Status:</strong> <span class="badge bg-success">Received ✅</span></p>
    <a href="ngo_dashboard.php" class="btn btn-light btn-home" >Rceive Again</a>
    <a href="homepage.php" class="btn btn-outline-light btn-home">Go to home</a>
  </div>
</body>
</html>
