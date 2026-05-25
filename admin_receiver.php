<?php
session_start();
include 'db_connect.php';

// ✅ Secure access check
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}
// ✅ Fetch receivers
$receivers = mysqli_query($conn, "SELECT * FROM receivers");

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

  /
  </style>
</head>
<body>
  
   <?php include 'admin_header.php';?>
   <?php include 'admin_logout_modal.php'; ?>
  <div class="main-content">
  



  

  
    
    <table>
      <tr>
        <th>Name</th><th>Email</th><th>Contact</th><th>City</th><th>Status</th>
      </tr>
      <?php while ($receiver = mysqli_fetch_assoc($receivers)) { ?>
        <tr>
          <td><?= htmlspecialchars($receiver['name']) ?></td>
          <td><?= htmlspecialchars($receiver['email']) ?></td>
          <td><?= htmlspecialchars($receiver['contact_number']) ?></td>
          <td><?= htmlspecialchars($receiver['city']) ?></td>
          <td><?= htmlspecialchars($receiver['avaiability_status']) ?></td>
        </tr>
      <?php } ?>
    </table>
  </div>

  

</body>
</html>
