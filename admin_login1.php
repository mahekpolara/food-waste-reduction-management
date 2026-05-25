<?php
include 'db_connect.php';

$email = 'zainab@gmail.com';
$plain_password = 'zainab123';
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO admins (email, password) VALUES (?, ?)");
$stmt->bind_param("ss", $email, $hashed_password);
$stmt->execute();

echo "Admin inserted!";
?>
