<?php
include 'db_connect.php';

$today = date('Y-m-d');
$query = "SELECT * FROM donations WHERE status='pending' OR status='rejected_by_donor'";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $donation_id = $row['id'];
    $donation_date = $row['donation_on'];
    $days_old = (strtotime($today) - strtotime($donation_date)) / (60 * 60 * 24);

    if ($days_old >= 1 && $days_old < 2) {
        $role = 'NGO';
        $icon = '🏥';
    } elseif ($days_old >= 2 && $days_old < 3) {
        $role = 'Pet NGO';
        $icon = '🐾';
    } elseif ($days_old >= 3) {
        $role = 'Biolab';
        $icon = '🧪';
    } else {
        continue;
    }

    // Find a receiver with that role
    $receiver = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM receivers WHERE role='$role' AND avaiability_status='active' LIMIT 1"));
    if ($receiver) {
        $receiver_name = $receiver['name'];
        $update = "UPDATE donations SET assigned_to='$receiver_name', status='assigned' WHERE id=$donation_id";
        mysqli_query($conn, $update);

        // Log routing
        mysqli_query($conn, "INSERT INTO donation_history (donation_id, routed_to, routed_on, icon) VALUES ($donation_id, '$role', CURDATE(), '$icon')");
    }
}
echo "Auto-routing completed.";
?>
