<?php
session_start();
include 'db_connect.php';

// Restrict to receiver role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'person') {
    echo "<script>
            alert('Access Denied: Only receivers can access this page.');
            window.location = 'receiver_login.php';
         </script>";
    exit();
}


$receiver_email = $_SESSION['email'];
$receiver_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Receiver';

// Fetch assigned donations
$sql = "SELECT * FROM donations WHERE status='pending' ";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🙎‍♂️ Receiver Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body { 
        background-image: url('assests/images/9bf9649039e94652049f495a3a5542d5.jpg');
       background-size: cover;
       background-position: center;
       background-repeat: no-repeat;
       background-color: #76ca76ff;
       font-family: Arial; 
       margin:0;  }
    .main-content { padding: 30px;}
    h2 { color: #27ae60; margin-bottom: 20px; }
    table { background-color: rgba(255, 255, 255, 0.85); width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    th, td { border: 1px solid #5eaf4aff; padding: 12px; text-align: left;  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); }
    th { background-color: #58b37fff; color: white; }
    button { padding: 8px 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
    .accept { background-color: #2ecc71; color: white; }
    .decline { background-color: #e74c3c; color: white; }
    .badge { padding: 5px 10px; border-radius: 6px; background-color: #f1c40f; color: black; font-weight: bold; }
  </style>
</head>
<body>
<?php include 'header.php';?>
<?php include 'receiver_logout_modal.php'; ?>

<div class="main-content">
<h2>🙎‍♂️ Welcome, <?= htmlspecialchars($receiver_name) ?>! Here are your assigned donations:</h2>

<table>
  <thead>
    <tr>
      <th>Food Item</th>
      <th>Quantity</th>
      <th>Location</th>
      <th>Donated On</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?= htmlspecialchars($row['food_item']) ?></td>
        <td><?= htmlspecialchars($row['quantity']) ?></td>
        <td><?= htmlspecialchars($row['location']) ?></td>
        <td><?= htmlspecialchars($row['donation_on']) ?></td>
        <td><span class="badge"><?= ucfirst($row['status']) ?></span></td>
        <td>
          <form method="POST" style="display:inline;">
            <input type="hidden" name="donation_id" value="<?= $row['id'] ?>">
            <button type="submit" name="confirm" class="accept">✅ Accept</button>
          </form>
          <form method="POST" style="display:inline;">
            <input type="hidden" name="donation_id" value="<?= $row['id'] ?>">
            <button type="submit" name="reject" class="decline">❌ Reject</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['accept'])) {
    $id = $_POST['donation_id'];
    $update = "UPDATE donations SET status='received', received_by='NGO', received_date=CURDATE(), ngo_confirmation='yes' WHERE id=$id";
    mysqli_query($conn, $update);

    // Email to donor
    $donorQuery = mysqli_query($conn, "SELECT donar_email FROM donations WHERE id=$id");
    $donor = mysqli_fetch_assoc($donorQuery);
    $mail = new PHPMailer;
    $mail->setFrom('your_email@example.com', 'Waste Not');
    $mail->addAddress($donor['donar_email']);
    $mail->Subject = "Your Donation Was Accepted by a person";
    $mail->Body = "Your donation has been accepted by a Person . Thank you for making an impact!";
    $mail->send();

    //echo "<script>alert('Accepted and donor notified.'); window.location='receiver_dashbards.php';</script>";
}
// Handle confirmation
if (isset($_POST['confirm'])) {
    $id = $_POST['donation_id'];
    $update = "UPDATE donations 
               SET status='received', 
                   received_by='$receiver_name', 
                   received_date=CURDATE() 
               WHERE id=$id";
    if (mysqli_query($conn, $update)) {
        echo "<script>window.location.href='receipt.php?id=$id';</script>";
    } else {
        echo "<script>alert('Error confirming donation');</script>";
    }
}

// Handle rejection
if (isset($_POST['reject'])) {
    $id = $_POST['donation_id'];
    $update = "UPDATE donations SET status='rejected_by_receiver' WHERE id=$id";
    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Donation rejected. Admin will reassign.'); window.location='receiver_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error rejecting donation');</script>";
    }
}
?>

</body>
</html>
