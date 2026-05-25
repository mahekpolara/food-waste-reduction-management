<?php
include 'db_connect.php';

// Fetch confirmed and routed donations
$sql = "SELECT d.*, h.routed_to, h.routed_on, h.icon 
        FROM donations d 
        LEFT JOIN donation_history h ON d.id = h.donation_id 
        WHERE d.status='received' OR d.status='assigned' OR d.status='rejected_by_donor'
        ORDER BY d.donation_on DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Donation Tracker</title>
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
    .icon {
      font-size: 1.2em;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="text-primary mb-4">📊 Donation Tracker</h2>
    <p class="text-muted">See who donated what, where it went, and how it helped.</p>

    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>Donor</th>
          <th>Food Item</th>
          <th>Quantity</th>
          <th>Receiver</th>
          <th>Confirmed On</th>
          <th>Status</th>
          <th>Routed To</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['donor_email']) ?></td>
            <td><?= htmlspecialchars($row['food_item']) ?></td>
            <td><?= htmlspecialchars($row['quantity']) ?></td>
            <td><?= htmlspecialchars($row['received_by'] ?? '—') ?></td>
            <td><?= htmlspecialchars($row['received_date'] ?? '—') ?></td>
            <td>
              <span class="badge 
                <?= $row['status'] === 'received' ? 'bg-success' : 
                    ($row['status'] === 'assigned' ? 'bg-warning' : 'bg-danger') ?>">
                <?= ucfirst(str_replace('_', ' ', $row['status'])) ?>
              </span>
            </td>
            <td>
              <?= $row['routed_to'] ? $row['routed_to'] . " <span class='icon'>{$row['icon']}</span>" : '—' ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
