<?php
session_start();
include 'db_connect.php';

// ✅ Secure access check
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// ✅ Fetch donors
$donors = mysqli_query($conn, "SELECT * FROM user WHERE role='donor'");



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
    margin-bottom: 10px;
  }

  table {
    background-color: rgba(255, 255, 255, 0.85); 
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 40px;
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

  .section {
    margin-bottom: 50px;
  }

  /* ✅ Unified Header Styling */
  .dashboard-header {
    background-color: #27ae60;
    color: white;
    padding: 25px 40px;
    border-radius: 10px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
  }
   

  .dashboard-header .header-title {
    margin: 0;
    font-size: 26px;
    font-weight: 700;
  }
   
   .dashboard-header .header-title {
  color: white;
  font-size: 26px;
  font-weight: 700;
 }

  .dashboard-header .header-nav a {
    color: white;
    margin-left: 25px;
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
    transition: color 0.3s ease;
  }

  .dashboard-header .header-nav a:hover {
    color: #d5f5e3 ;
    text-decoration: underline;
  }
  </style>
</head>
<body>
    <?php include 'admin_header.php';?>
    <?php include 'admin_logout_modal.php'; ?>
   <div class="main-content">
  
    <table>
      <tr>
        <th>Name</th><th>Email</th><th>Phone</th><th>Address</th>
      </tr>
      <?php while ($donor = mysqli_fetch_assoc($donors)) { ?>
        <tr>
          <td><?= htmlspecialchars($donor['name']) ?></td>
          <td><?= htmlspecialchars($donor['email']) ?></td>
          <td><?= htmlspecialchars($donor['phoneno']) ?></td>
          <td><?= htmlspecialchars($donor['address']) ?></td>
        </tr>
      <?php } ?>
    </table>
  </div>

  
</body>
</html>
