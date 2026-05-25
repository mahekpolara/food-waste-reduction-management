<?php
session_start();
session_destroy();
header("Location: receiver_login.php");
exit();
?>
