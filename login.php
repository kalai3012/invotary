<?php
include("config/db.php");
session_start();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - AI Inventory System</title>
    <style>
        body {
            margin:0;
            font-family: 'Segoe UI', sans-serif;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .login-box {
            background:white;
            padding:40px;
            width:350px;
            border-radius:12px;
            box-shadow:0 15px 35px rgba(0,0,0,0.2);
            text-align:center;
        }

        .login-box h2 {
            margin-bottom:20px;
            color:#333;
        }

        input {
            width:100%;
            padding:12px;
            margin:10px 0;
            border-radius:6px;
            border:1px solid #ddd;
        }

        button {
            width:100%;
            padding:12px;
            border:none;
            background:#667eea;
            color:white;
            border-radius:6px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover {
            background:#5a67d8;
            transform:scale(1.05);
        }

        .error {
            color:red;
            margin-top:10px;
        }

        .logo {
            font-size:20px;
            font-weight:bold;
            margin-bottom:15px;
            color:#667eea;
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="logo"><div class="logo"></div>
</div>
    <h2>Login</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
</div>

</body>
</html>
