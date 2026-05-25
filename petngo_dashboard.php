<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pet_ngo') {
    echo "<script>
            alert('Access Denied: Only Pet NGOs can access this page.');
            window.location = 'receiver_login.php';
         </script>";
    exit();
}


$pet_email = $_SESSION['email'];

$sql = "SELECT * FROM donations WHERE status='pending' ";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🐶Pet NGO Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body { background-image: url('assests/images/9bf9649039e94652049f495a3a5542d5.jpg');
       background-size: cover;
       background-position: center;
       background-repeat: no-repeat;
       background-color: #76ca76ff;
       font-family: Arial; 
        margin:0; }
    .main-content { padding: 30px;}
    h2 { color: #27ae60; margin-bottom: 20px; }
    table { background-color: rgba(255, 255, 255, 0.85); width: 100%; border-collapse: collapse; margin-bottom: 30px; }
    th, td { border: 1px solid #5eaf4aff; padding: 10px; text-align: left; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); }
    th { background-color: #27ae60; color: white; }
    button { padding: 8px 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
    .accept { background-color: #2ecc71; color: white; }
    .decline { background-color: #e74c3c; color: white; }
  </style>
</head>
<body>
<?php include 'header.php';?>
<?php include 'receiver_logout_modal.php'; ?>

<div class="main-content">
<h2>Welcome To Pet Ngo! Here are donations available for you:</h2>

<table>
  <tr>
    <th>Item</th><th>Qty</th><th>Location</th><th>Donated On</th><th>Actions</th>
  </tr>
  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['food_item'] ?></td>
      <td><?= $row['quantity'] ?></td>
      <td><?= $row['location'] ?></td>
      <td><?= $row['donation_on'] ?></td>
      <td>
        <form method="POST" style="display:inline;">
          <input type="hidden" name="donation_id" value="<?= $row['id'] ?>">
          <button type="submit" name="accept" class="accept">Accept</button>
        </form>
        <form method="POST" style="display:inline;">
          <input type="hidden" name="donation_id" value="<?= $row['id'] ?>">
          <button type="submit" name="decline" class="decline">Decline</button>
        </form>
      </td>
    </tr>
  <?php } ?>
</table>

<?php
//require 'PHPMailer/PHPMailerAutoload.php';
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



$mail = new PHPMailer(true);
if (isset($_POST['accept'])) {
    $id = $_POST['donation_id'];

    // Update donation status
    $update = "UPDATE donations SET status='received', received_by='Pet NGO', received_date=CURDATE(), ngo_confirmation='yes' WHERE id=$id";
    mysqli_query($conn, $update);

    // Fetch donor email
    $donorQuery = mysqli_query($conn, "SELECT donar_email FROM donations WHERE id=$id");
    $donor = mysqli_fetch_assoc($donorQuery);
    $donor_email = $donor['donar_email'];

    // Fetch Pet NGO email from session
    $pet_email = $_SESSION['email'];

    // Send email to both donor and Pet NGO
    $mail = new PHPMailer(true);
    try {
        $mail->setFrom('your_email@example.com', 'Waste Not');
        $mail->addAddress($donor_email);       // Donor
        $mail->addAddress($pet_email);         // Pet NGO
        $mail->Subject = "Donation Accepted by Pet NGO";
        $mail->Body = "Hello,\n\nThe donation has been accepted by Pet NGO.\n\nThank you for supporting animal welfare!";
        $mail->send();
    } catch (Exception $e) {
        echo "<script>alert('Email failed: {$mail->ErrorInfo}');</script>";
    }

    echo "<script>alert('Accepted and both parties notified.'); window.location='petngo_dashboard.php';</script>";
}


if (isset($_POST['decline'])) {
    $id = $_POST['donation_id'];
    $update = "UPDATE donations SET status='pending_biolab', ngo_confirmation='no' WHERE id=$id";
    mysqli_query($conn, $update);
    echo "<script>alert('Declined. Donation escalated to Biolab.'); window.location='petngo_dashboard.php';</script>";
}
?>
</body>
</html>
