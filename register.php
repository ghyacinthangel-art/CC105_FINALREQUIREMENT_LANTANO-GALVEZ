<?php
session_start();
include 'db.php';
$msg = '';

if(isset($_POST['register'])){
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if($fullname=='' || $username=='' || $password==''){
        $msg = "All fields are required.";
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $res = $stmt->get_result();
        if($res->num_rows>0){
            $msg = "Username already exists.";
        } else {
            $hash = password_hash($password,PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, username, password_hash, role) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss",$fullname,$username,$hash,$role);
            $stmt->execute();
            $msg = "Registration successful! <a href='login.php'>Login here</a>.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register Teacher/Admin</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="register-box">
<h3>Register Teacher/Admin</h3>
<p><?php echo $msg;?></p>
<form method="POST">
<input type="text" name="fullname" placeholder="Full Name" required>
<input type="text" name="username" placeholder="Username" required>

<div class="password-container">
<input type="password" name="password" id="password" placeholder="Password" required>
<span class="toggle-password" onclick="togglePassword('password')">👁️</span>
</div>

<label>Role:
<select name="role">
<option value="teacher">Teacher</option>
<option value="admin">Admin</option>
</select>
</label>

<button name="register">Register</button>
</form>
<p>Already have an account? <a href="login.php">Login</a></p>
</div>

<script>
function togglePassword(id){
    var x = document.getElementById(id);
    if(x.type === "password") x.type = "text";
    else x.type = "password";
}
</script>
</body>
</html>
