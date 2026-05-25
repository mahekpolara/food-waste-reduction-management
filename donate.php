<?php
session_start();


include 'db_connect.php';

// ✅ Ensure donor is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'donor') 
{
    echo "Session started. No user ID found or role mismatch.";
    header("Location: login.php");
    exit();
} 

// Import PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php'; // adjust if PHPMailer is elsewhere

// When form submitted
if (isset($_POST['donate'])) {
    $donor_id = $_SESSION['user_id'];
$donor_email = $_SESSION['email'];
$donor_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Anonymous';
$food_item = $_POST['food_item'];
$food_type = $_POST['food_type'];
$quantity = $_POST['quantity'];
$location = $_POST['location'];
$contact_number = $_POST['contact_number'];
$expiry_date = $_POST['expiry_date'];
$receiver_email = $_POST['receiver_email'];
 $latitude = $_POST['latitude'];
  $longitude = $_POST['longitude'];

$sql = "INSERT INTO donations (donor_id, food_item, food_type, quantity, location, contact_number, expiry_date, donar_email, ngo_email)
        VALUES ('$donor_id', '$food_item', '$food_type', '$quantity', '$location', '$contact_number', '$expiry_date', '$donor_email', '$receiver_email')";

    if (mysqli_query($conn, $sql)) {

        // ✅ Send email to NGO
        $mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'syedzainab805@gmail.com';
    $mail->Password = 'tlln rulw ymwk hypu';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('syedzainab805@gmail.com', 'Food Waste Reduction System');
    $mail->addAddress($receiver_email);

    $donor_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Anonymous';

    $mail->isHTML(true);
    $mail->Subject = "🍱 New Food Donation Received";
    $mail->Body = "
        <h3>New Donation Details:</h3>
        <p><strong>Donor Name:</strong> $donor_name</p>
        <p><strong>Donor Email:</strong> $donor_email</p>
        <p><strong>Contact Number:</strong> $contact_number</p>
        <p><strong>Food Item:</strong> $food_item</p>
        <p><strong>Food Type:</strong> $food_type</p>
        <p><strong>Quantity:</strong> $quantity</p>
        <p><strong>Location:</strong> $location</p>
        <p><strong>Expiry Date:</strong> $expiry_date</p>
        <hr>
        <p>Do you want to accept this donation? Click below to confirm:</p>
        <a href='http://localhost/project/confirm_donation.php?email=$receiver_email&item=$food_item' 
           style='background:#27ae60;color:white;padding:10px 15px;border-radius:5px;text-decoration:none;'>
           ✅ Confirm Donation   
        </a>
    ";

    if ($mail->send()) {
        echo "<script>alert('✅ Donation submitted and email sent to receiver!'); window.location.href='thank_you.php';</script>";
    } else {
        echo "<script>alert('❌ Error email not found'); window.location.href='thank_you.php';</script>";
    }
    exit();

} catch (Exception $e) {
    echo "<script>alert('❌ Error email not found'); window.location.href='thank_you.php';</script>";
    exit();
}


    }   
    else 
       {
        echo "<script>alert('❌ Error saving donation');</script>";
       }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Donate Food | Food Waste Reduction</title>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootst rap.bundle.min.js"></script>
 
<style>
body {
         background-image: url('assests/images/f718c483-874e-4887-9281-ce93efddd625.jfif');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-color: #76ca76ff;
            font-family: Arial, sans-serif;
           padding-top:100px;
            justify-content: center;
           
            margin:0;

}

.main-content {
    background: white;
    width: 450px;
    margin: 60px auto;
    padding: 60px;
    border-radius: 12px;
    box-shadow: 0 0 10px #ccc;
}
h2 {
    text-align: center;
    color: #27ae60;
}
input, select, textarea, button {
    width: 100%;
    margin-top: 10px;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
button {
    background: #27ae60;
    color: white;
    font-weight: bold;
    border: none;
}
button:hover {
    background: #219150;
}
#map {
  height: 300px;
  width: 100%;
  min-width: 300px;
}

</style>
<script>
function confirmDonation() {
    return confirm("⚠️ Are you sure you want to donate this food?\n\nOnce confirmed, an email will be sent to the receiver with your donation details.");
}
</script>
</head>
<body>
    

<div class="main-content">
    <h2>Donate Food</h2>
    <form method="POST" action=""  onsubmit="return confirmDonation();">
        <input type="text" name="food_item" placeholder="Food Item" required>
        <select name="food_type">
            <option value="Veg">Veg</option>
            <option value="Non-Veg">Non-Veg</option>
        </select>
        <input type="text" name="quantity" placeholder="Quantity (e.g., 5 plates, 2 kg)" required>
        
       <div class="green-frame" >
      
        <input type="text" id="address" name="location" placeholder="Enter pickup address" class="form-control" required>
        
        <input type="text" name="contact_number" placeholder="Contact Number" required>
        <input type="text" name="receiver_email" placeholder="Receiver Mail" required>
        <input type="date" name="expiry_date" required>
        
        <button type="submit" name="donate">Donate Now</button>
    </form>
</div>



</body>
</html>
