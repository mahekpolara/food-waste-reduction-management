<?php
include 'db_connect.php';
require 'vendor/autoload.php';
 // or Composer autoload

$today = date('Y-m-d');

// 1. Get all donations that are still unclaimed
$sql = "SELECT * FROM donations WHERE status IN ('assigned', 'pending_ngo', 'pending_pet') AND expiry_date >= '$today'";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $donation_id = $row['id'];
    $donation_date = new DateTime($row['donation_on']);
    $now = new DateTime();
    $days_old = $donation_date->diff($now)->days;

    $food_item = $row['food_item'];
    $quantity = $row['quantity'];
    $location = $row['location'];
    $token = $row['confirmation_token'];

    if ($days_old == 1 && $row['status'] == 'assigned') {
        // Escalate to NGO
        $ngo_email = "ngo@example.com"; // Replace with actual NGO logic
        $update = "UPDATE donations SET status='pending_ngo', ngo_email='$ngo_email' WHERE id=$donation_id";
        mysqli_query($conn, $update);

        // Send email to NGO
        $mail = new PHPMailer;
        $mail->setFrom('your_email@example.com', 'Waste Not');
        $mail->addAddress($ngo_email);
        $mail->Subject = "Food Donation Available";
        $mail->Body = "
A food donation is available:

- Item: $food_item
- Quantity: $quantity
- Location: $location

Do you want to accept this donation?

Click to confirm: http://localhost/ngo_confirm.php?token=$token
";
        $mail->send();

    } elseif ($days_old == 2 && $row['status'] == 'pending_ngo' && $row['ngo_confirmation'] == 'no') {
        // Escalate to Pet NGO
        $pet_email = "petngo@example.com";
        $update = "UPDATE donations SET status='pending_pet', ngo_email='$pet_email' WHERE id=$donation_id";
        mysqli_query($conn, $update);

        $mail = new PHPMailer;
        $mail->setFrom('your_email@example.com', 'Waste Not');
        $mail->addAddress($pet_email);
        $mail->Subject = "Food Donation for Animals";
        $mail->Body = "
A food donation is available for animal shelters:

- Item: $food_item
- Quantity: $quantity
- Location: $location

Click to confirm: http://localhost/petngo_confirm.php?token=$token
";
        $mail->send();

    } elseif ($days_old == 3 && $row['status'] == 'pending_pet' && $row['ngo_confirmation'] == 'no') {
        // Escalate to Biolab
        $bio_email = "biolab@example.com";
        $update = "UPDATE donations SET status='pending_biolab', ngo_email='$bio_email' WHERE id=$donation_id";
        mysqli_query($conn, $update);

        $mail = new PHPMailer;
        $mail->setFrom('your_email@example.com', 'Waste Not');
        $mail->addAddress($bio_email);
        $mail->Subject = "Food Waste for Fertilizer Use";
        $mail->Body = "
Unclaimed food is now available for composting or biolab use:

- Item: $food_item
- Quantity: $quantity
- Location: $location

Click to confirm: http://localhost/biolab_confirm.php?token=$token
";
        $mail->send();
    }
}
?>
