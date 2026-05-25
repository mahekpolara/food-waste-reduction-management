<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'donor') {
    echo "<h3>Access denied. Donors only.</h3>";
    exit();
}

$donor_email = $_SESSION['email'];

// Fetch donations that were accepted by a receiver but not yet confirmed by donor
$sql = "SELECT * FROM donations 
        WHERE donar_email='$donor_email' 
        AND status='received' 
        AND donor_confirmation IS NULL";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Donor Feedback</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f9fdf9;
      padding: 30px;
      font-family: 'Segoe UI', sans-serif;
    }
    .badge {
      font-size: 0.9em;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="text-primary mb-4">📬 Confirm Your Donation Match</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>Food Item</th>
            <th>Quantity</th>
            <th>Receiver</th>
            <th>Location</th>
            <th>Confirmed On</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= htmlspecialchars($row['food_item']) ?></td>
              <td><?= htmlspecialchars($row['quantity']) ?></td>
              <td><?= htmlspecialchars($row['received_by']) ?></td>
              <td><?= htmlspecialchars($row['location']) ?></td>
              <td><?= htmlspecialchars($row['received_date']) ?></td>
              <td>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="donation_id" value="<?= $row['id'] ?>">
                  <button type="submit" name="approve" class="btn btn-success btn-sm">✅ Yes</button>
                </form>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="donation_id" value="<?= $row['id'] ?>">
                  <button type="submit" name="reject" class="btn btn-danger btn-sm">❌ No</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-muted">No pending confirmations. All donations are finalized.</p>
    <?php endif; ?>
  </div>

<?php
// Handle donor approval
if (isset($_POST['approve'])) {
    $id = $_POST['donation_id'];
    $update = "UPDATE donations SET donor_confirmation='yes' WHERE id=$id";
    mysqli_query($conn, $update);
    echo "<script>alert('Thank you! Your donation has been finalized.'); window.location='donor_feedback.php';</script>";
}

// Handle donor rejection
if (isset($_POST['reject'])) {
    $id = $_POST['donation_id'];
    $update = "UPDATE donations SET status='rejected_by_donor', donor_confirmation='no' WHERE id=$id";
    mysqli_query($conn, $update);
    echo "<script>alert('Donation will be reassigned by admin.'); window.location='donor_feedback.php';</script>";
}
?>
</body>
</html>
