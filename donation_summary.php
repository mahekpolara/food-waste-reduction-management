<?php
session_start();
include 'db_connect.php';

$sql = "SELECT status, COUNT(*) AS total FROM donations GROUP BY status";
$result = mysqli_query($conn, $sql);

$summary = [];
while ($row = mysqli_fetch_assoc($result)) {
    $summary[$row['status']] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donation Summary</title>
  <style>
    body { font-family: Arial; background: #f5f7fa; padding: 30px; }
    h2 { color: #27ae60; margin-bottom: 20px; }
    .summary-box { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px #ccc; max-width: 400px; }
    .summary-box h3 { margin-bottom: 10px; color: #2c3e50; }
    .summary-box p { font-size: 16px; margin: 5px 0; }
  </style>
</head>
<body>

<h2>Donation Impact Summary</h2>
<div class="summary-box">
  <h3>Saved Donations</h3>
  <p>Received by Receiver: <?= $summary['received'] ?? 0 ?></p>
  <p>Accepted by NGO: <?= $summary['pending_pet'] ?? 0 ?></p>
  <p>Accepted by Pet NGO: <?= $summary['pending_biolab'] ?? 0 ?></p>
  <p>Used by Biolab: <?= $summary['expired'] ?? 0 ?></p>
  <p>Still Fresh: <?= $summary['assigned'] ?? 0 ?></p>
</div>

</body>
</html>
