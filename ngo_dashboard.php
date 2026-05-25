<?php
session_start();
include 'db_connect.php';


// Restrict to NGO role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Ngo') {
    echo "<script>
            alert('Access Denied: Only NGOs can access this page.');
            window.location = 'receiver_login.php';
         </script>";
    exit();
}



$sql = "SELECT * FROM donations WHERE status='pending' ";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>NGO Dashboard</title>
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
  width: 80%; /* Shrinks the table to 80% of the page width */
  margin: 0 auto 20px auto; /* Centers the table horizontally */
  border-collapse: collapse;
  background-color: rgba(255, 255, 255, 0.9);
  border-radius: 8px;
  overflow: hidden;
}



    th, td { border: 1px solid #5eaf4aff; padding: 10px; text-align: left; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); }
    th { background-color: #27ae60; color: white; }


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
<?php include 'receiver_logout_modal.php'; ?>
<h2>Welcome NGO ! Here are donations available for you:</h2>

<table>
  <tr>
    <th>Food Item</th>
      <th>Quantity</th>
      <th>Location</th>
      <th>Donated On</th>
      <th>Status</th>
      <th>Actions</th>
  </tr>
  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= htmlspecialchars($row['food_item']) ?></td>
        <td><?= htmlspecialchars($row['quantity']) ?></td>
        <td><?= htmlspecialchars($row['location']) ?></td>
        <td><?= htmlspecialchars($row['donation_on']) ?></td>
        <td><span class="badge"><?= ucfirst($row['status']) ?></span></td>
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
    $mail->Subject = "Your Donation Was Accepted by NGO";
    $mail->Body = "Your donation has been accepted by an NGO. Thank you for making an impact!";
    $mail->send();

    //echo "<script>alert('Accepted and donor notified.'); window.location='ngo_dashboard.php';</script>";
}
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

if (isset($_POST['decline'])) {
    $id = $_POST['donation_id'];
    $update = "UPDATE donations SET status='pending_pet', ngo_confirmation='no' WHERE id=$id";
    mysqli_query($conn, $update);
    echo "<script>alert('Declined. Donation escalated to  NGO.'); window.location='ngo_dashboard.php';</script>";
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
