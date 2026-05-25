<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'bio_lab') {
    echo "<script>
            alert('Access Denied: Only receivers can access this page.');
            window.location = 'receiver_login.php';
         </script>";
    exit();
}

$bio_email = $_SESSION['email'];

$sql = "SELECT * FROM donations WHERE status='expired' AND ngo_email='$bio_email'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Biolab Dashboard</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
   body {
  background-image: url('assests/images/9bf9649039e94652049f495a3a5542d5.jpg'); /* Use a compost-themed image */
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-color: #76ca76ff;
  font-family: Arial;
  margin: 0;
}

.main-content {
  padding: 30px;
  background-color: rgba(255, 255, 255, 0.85);
  border-radius: 10px;
  margin: 30px;
}

h2 {
  color: #27ae60;
  margin-bottom: 20px;
  font-weight: bold;
}

table {
  width: 100%;
  border-collapse: collapse;
  background-color: rgba(255, 255, 255, 0.9);
  border-radius: 8px;
  overflow: hidden;
}

th, td {
  border: 1px solid #5eaf4aff;
  padding: 12px;
  text-align: left;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

th {
  background-color: #58b37fff;
  color: white;
}

.badge {
  padding: 5px 10px;
  border-radius: 6px;
  background-color: #f1c40f;
  color: black;
  font-weight: bold;
}

button {
  padding: 8px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
}

.accept {
  background-color: #2ecc71;
  color: white;
}

.decline {
  background-color: #e74c3c;
  color: white;
}

  </style>
</head>
<body>
<?php include 'header.php';?>
<?php include 'logout_modal.php'; ?>


<div class="main-content">
  <h2>Biolab Dashboard – Compostable Donations</h2>
  <?php if (mysqli_num_rows($result) > 0): ?>
    <table>
      <tr>
        <th>Item</th>
        <th>Qty</th>
        <th>Location</th>
        <th>Donated On</th>
        <th>Actions</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= htmlspecialchars($row['item']) ?></td>
          <td><?= htmlspecialchars($row['quantity']) ?></td>
          <td><?= htmlspecialchars($row['location']) ?></td>
          <td><?= htmlspecialchars($row['donated_on']) ?></td>
          <td>
            <form method="post" action="biolab_action.php" style="display:inline;">
              <input type="hidden" name="donation_id" value="<?= $row['donation_id'] ?>">
              <button type="submit" name="action" value="accept" class="accept">Accept</button>
            </form>
            <form method="post" action="biolab_action.php" style="display:inline;">
              <input type="hidden" name="donation_id" value="<?= $row['donation_id'] ?>">
              <button type="submit" name="action" value="decline" class="decline">Decline</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p>No compostable donations available.</p>
  <?php endif; ?>
</div>


<?php
//require 'PHPMailer/PHPMailerAutoload.php';
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['accept'])) {
    $id = $_POST['donation_id'];
    $update = "UPDATE donations SET status='received', received_by='Biolab', received_date=CURDATE(), ngo_confirmation='yes' WHERE id=$id";
    mysqli_query($conn, $update);

    $donorQuery = mysqli_query($conn, "SELECT donar_email FROM donations WHERE id=$id");
    $donor = mysqli_fetch_assoc($donorQuery);
    $mail = new PHPMailer;
    $mail->setFrom('your_email@example.com', 'Waste Not');
    $mail->addAddress($donor['donar_email']);
    $mail->Subject = "Your Donation Was Accepted by Biolab";
    $mail->Body = "Your donation has been accepted for composting. Thank you for reducing waste!";
    $mail->send();

    echo "<script>alert('Accepted and donor notified.'); window.location='biolab_confirm.php';</script>";
}

if (isset($_POST['decline'])) {
    $id = $_POST['donation_id'];
    $update = "UPDATE donations SET status='expired', ngo_confirmation='no' WHERE id=$id";
    mysqli_query($conn, $update);
    echo "<script>alert('Declined. Donation marked as expired.'); window.location='biolab_confirm.php';</script>";
}
?>
</body>
</html>
