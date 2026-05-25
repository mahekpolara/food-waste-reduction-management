<?php
session_start();
include 'db_connect.php';

// Restrict to admin role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Ngo') {
    echo "<script>
            alert('Access Denied: Only NGOs can access this page.');
            window.location = 'admin_login.php';
         </script>";
    exit();
}



// Fetch all donations
$result = mysqli_query($conn, "SELECT * FROM donations ORDER BY donation_on DESC");

?>



<!DOCTYPE html>
<html>
<head>
  <title  style="color: #27ae60;">Admin Dashboard</title>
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

  
  </style>
</head>
<body>
  <?php include 'admin_header.php';?>
<?php include 'admin_logout_modal.php'; ?>

  
 <div class="main-content">

  <table>
    <thead class="table-dark">
      <tr>
        <th>Donor</th><th>Food Item</th><th>Quantity</th><th>Location</th><th>Status</th><th>Receiver</th><th>Donated On</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= $row['donar_email'] ?></td>
          <td><?= $row['food_item'] ?></td>
          <td><?= $row['quantity'] ?></td>
          <td><?= $row['location'] ?></td>
          <td>
            <span class="badge 
              <?= $row['status'] === 'received' ? 'bg-success' : 
                  ($row['status'] === 'assigned' ? 'bg-warning' : 
                  ($row['status'] === 'rejected_by_donor' ? 'bg-danger' : 'bg-secondary')) ?>">
              <?= ucfirst(str_replace('_', ' ', $row['status'])) ?>
            </span>
          </td>
          <td><?= $row['received_by'] ?? '—' ?></td>
          <td><?= $row['donation_on'] ?></td>
          <td>
            <form onsubmit="handleReassign(event)">
              <input type="hidden" name="donation_id" value="<?= $row['id'] ?>">
              <select name="new_receiver" class="form-select form-select-sm"  required>
                <option value="">Reassign to...</option>
                <option value="Ngo">🏥 NGO</option>
                <option value="pet_ngo">🐾 Pet NGO</option>
                <option value="bio_lab">🧪 Biolab</option>
              </select>
              <button type="submit" class="btn btn-sm btn-primary mt-1">Reassign</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <script>
function handleReassign(event) {
  event.preventDefault(); // Stop form from submitting

  const form = event.target;
  const receiver = form.new_receiver.value;

  let message = '';
  switch (receiver) {
    case 'Ngo':
      message = 'Donation has been submitted to NGO.';
      break;
    case 'pet_ngo':
      message = 'Donation has been submitted to Pet NGO.';
      break;
    case 'bio_lab':
      message = 'Donation has been submitted to Biolab.';
      break;
    default:
      message = 'Please select a valid receiver.';
  }

  alert(message);
}
</script>

</body>
  </html>