<?php
include 'db_connect.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Fetch donation
    $query = "SELECT * FROM donations WHERE confirmation_token='$token' AND status='assigned'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $donation = mysqli_fetch_assoc($result);
        $receiver_email = $_GET['receiver_email']; // passed in email link
        $receiver_name = $_GET['receiver_name'];   // passed in email link

        // Update donation record
        $update = "UPDATE donations SET 
                      status='received',
                      received_by='$receiver_name',
                      received_date=CURDATE()
                   WHERE confirmation_token='$token'";
        if (mysqli_query($conn, $update)) {
            echo "<h3>Thank you, $receiver_name! You've accepted the donation.</h3>";
        } else {
            echo "<h3>Error updating donation status.</h3>";
        }
    } else {
        echo "<h3>Invalid or expired token.</h3>";
    }
}
?>
