<?php
session_start();
include 'db_connect.php';

// If already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: donate.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Food Waste Reduction</title>
    <style>
        body {
            background-image: url('assests/images/download%20(1).jfif');
            background-size: cover;
            background-position: center;
           background-repeat: no-repeat;
           background-color: #76ca76ff;
            font-family: Arial, sans-serif;
            
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
            width: 380px;
        }
        h2 {
            text-align: center;
            color: #27ae60;
        }
        input, button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }
        button {
            background: #27ae60;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #219150;
        }
        .register-link {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }
        .register-link a {
            color: #27ae60;
            text-decoration: none;
        }
        .error {
            color: red;
            text-align: center;
            font-size: 14px;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>User Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required autocomplete="new-email" value="">
        <input type="password" name="password" placeholder="Enter Password" required autocomplete="new-password" value="">
        <button type="submit" name="login">Login</button>
    </form>
     
    <div class="register-link">
        Don’t have an account? <a href="donor_register.php">Register here</a>
    </div>

    <?php
    if (isset($_POST['login'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = $_POST['password'];

        // Fetch user by email
        $query = "SELECT * FROM user WHERE email='$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            // Verify password (password_hash recommended for registration)
            if (password_verify($password, $user['password'])) {
                // Create session
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['full_name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                
            } else {
                echo "<div class='error'>Invalid password!</div>";
            }
        } else {
            echo "<div class='error'>Email not found!</div>";
        }
    }
    ?>
</div>

</body>
</html>
