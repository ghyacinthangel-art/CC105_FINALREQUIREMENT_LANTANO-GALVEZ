<?php
session_start();
include 'db.php';
$msg = '';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if($username=='' || $password==''){
        $msg = "Username and password required.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $res = $stmt->get_result();
        if($res->num_rows==1){
            $user = $res->fetch_assoc();
            if(password_verify($password, $user['password_hash'])){
                $_SESSION['user'] = $user;
                header("Location:index.php"); exit;
            } else $msg = "Incorrect password.";
        } else $msg = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="login-box">
<h3>Teacher/Admin Login</h3>
<p><?php echo $msg;?></p>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>

<div class="password-container">
<input type="password" name="password" id="login-password" placeholder="Password" required>
<span class="toggle-password" onclick="togglePassword('login-password')">👁️</span>
</div>

<button name="login">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register</a></p>
</div>

<script>
function togglePassword(id){
    var x = document.getElementById(id);
    x.type = (x.type==="password")?"text":"password";
}
</script>
</body>
</html>
