<?php
$message = "";
if (isset($_GET['email']) && isset($_GET['item'])) {
    include 'db_connect.php';
    $email = $_GET['email'];
    $item = $_GET['item'];

    $sql = "UPDATE donations SET status='confirmed' WHERE ngo_email='$email' AND food_item='$item'";
    if (mysqli_query($conn, $sql)) {
        $message = "<h2 style='color:green;'>✅ Donation confirmed successfully!</h2>";
    } else {
        $message = "<h2 style='color:red;'>❌ Error confirming donation.</h2>";
    }
} else {
    $message = "<h2 style='color:orange;'>⚠️ Missing parameters in the URL.</h2>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donation Confirmation</title>
    <style>
        body {
            background-color: #f0fff0;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .message-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px #ccc;
            text-align: center;
        }
        .message-box h2 {
            margin-bottom: 20px;
        }
        .back-link {
            color: #27ae60;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <?= $message ?>
        <a href="donate.php" class="back-link">⬅️ Back to Donate Page</a>
    </div>
</body>
</html>
