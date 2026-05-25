<?php
session_start();
include 'db_connect.php';

// Optional: restrict access to admin only
if ($_SESSION['role'] !== 'admin') {
    echo "<h3>Access denied. Admins only.</h3>";
    exit();
}

// Fetch all donations
$sql = "SELECT * FROM donations ORDER BY donation_on DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donation Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="assets/style.css">
  <style>
    body {
       background-image: url('assests/images/f.jpg');
            background-size: cover;
            background-position: center;
           background-repeat: no-repeat;
           background-color: #76ca76ff;
      font-family: Arial, sans-serif;
     
      margin:0;
    }
     .main-content { padding: 30px;}
    h2 {
      color: #27ae60;
      margin-bottom: 20px;
    }
    .section {
      margin-bottom: 40px;
    }
    .section h3 {
      color: #2c3e50;
      margin-bottom: 10px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: left;
    }
    th {
      background-color: #27ae60;
      color: white;
    }
    .fresh { background-color: #e8f5e9; }
    .day1 { background-color: #fffde7; }
    .day2 { background-color: #fff3e0; }
    .day3 { background-color: #fce4ec; }
    .received { background-color: #e3f2fd; }
    .expired { background-color: #ef9a9a; }
  </style>
</head>

 <body>
   <?php include 'admin_header.php';?>
<?php include 'admin_logout_modal.php'; ?>
<div class="main-content">
<h2>Donation Status Dashboard</h2>

<?php
function renderSection($title, $rows, $class) {
    if (count($rows) > 0) {
        echo "<div class='section'>";
        echo "<h3>$title</h3>";
        echo "<table class='$class'>";
        echo "<tr><th>Item</th><th>Qty</th><th>Location</th><th>Status</th><th>Donated On</th></tr>";
        foreach ($rows as $row) {
            echo "<tr>
                    <td>{$row['food_item']}</td>
                    <td>{$row['quantity']}</td>
                    <td>{$row['location']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['donation_on']}</td>
                  </tr>";
        }
        echo "</table></div>";
    }
}

// Categorize donations
$fresh = $day1 = $day2 = $day3 = $received = $expired = [];

while ($row = mysqli_fetch_assoc($result)) {
    $donation_date = new DateTime($row['donation_on']);
    $now = new DateTime();
    $days_old = $donation_date->diff($now)->days;

    if ($row['status'] == 'received') {
        $received[] = $row;
    } elseif ($row['status'] == 'expired') {
        $expired[] = $row;
    } elseif ($days_old == 0) {
        $fresh[] = $row;
    } elseif ($days_old == 1) {
        $day1[] = $row;
    } elseif ($days_old == 2) {
        $day2[] = $row;
    } elseif ($days_old >= 3) {
        $day3[] = $row;
    }
}

// Render sections
renderSection("Fresh Donations (Day 0)", $fresh, "fresh");
renderSection("Pending NGO (Day 1)", $day1, "day1");
renderSection("Pending Pet NGO (Day 2)", $day2, "day2");
renderSection("Pending Biolab (Day 3+)", $day3, "day3");
renderSection("Received Donations", $received, "received");
renderSection("Expired Donations", $expired, "expired");
?>

</body>
</html>
