<?php
include 'db_connect.php';
require 'vendor/autoload.php';


$today = date('Y-m-d');
$sql = "SELECT * FROM donations WHERE status IN ('assigned', 'pending_ngo', 'pending_pet') AND expiry_date >= '$today'";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $id = $row['id'];
    $donation_date = new DateTime($row['donation_on']);
    $now = new DateTime();
    $days_old = $donation_date->diff($now)->days;
    $token = $row['confirmation_token'];
    $item = $row['food_item'];
    $qty = $row['quantity'];
    $location = $row['location'];

    if ($days_old == 1 && $row['status'] == 'assigned') {
        $ngo_email = "ngo@example.com";
        mysqli_query($conn, "UPDATE donations SET status='pending_ngo', ngo_email='$ngo_email' WHERE id=$id");

        $mail = new PHPMailer;
        $mail->setFrom('your_email@example.com', 'Waste Not');
        $mail->addAddress($ngo_email);
        $mail->Subject = "Food Donation Available";
        $mail->Body = "Item: $item\nQty: $qty\nLocation: $location\nConfirm: http://localhost/ngo_confirm.php?token=$token";
        $mail->send();

    } elseif ($days_old == 2 && $row['status'] == 'pending_ngo' && $row['ngo_confirmation'] == 'no') {
        $pet_email = "petngo@example.com";
        mysqli_query($conn, "UPDATE donations SET status='pending_pet', ngo_email='$pet_email' WHERE id=$id");

        $mail = new PHPMailer;
        $mail->setFrom('your_email@example.com', 'Waste Not');
        $mail->addAddress($pet_email);
        $mail->Subject = "Food Donation for Animals";
        $mail->Body = "Item: $item\nQty: $qty\nLocation: $location\nConfirm: http://localhost/petngo_confirm.php?token=$token";
        $mail->send();

    } elseif ($days_old == 3 && $row['status'] == 'pending_pet' && $row['ngo_confirmation'] == 'no') {
        $bio_email = "biolab@example.com";
        mysqli_query($conn, "UPDATE donations SET status='pending_biolab', ngo_email='$bio_email' WHERE id=$id");

        $mail = new PHPMailer;
        $mail->setFrom('your_email@example.com', 'Waste Not');
        $mail->addAddress($bio_email);
        $mail->Subject = "Food Waste for Fertilizer Use";
        $mail->Body = "Item: $item\nQty: $qty\nLocation: $location\nConfirm: http://localhost/biolab_confirm.php?token=$token";
        $mail->send();
    }
}
?>
