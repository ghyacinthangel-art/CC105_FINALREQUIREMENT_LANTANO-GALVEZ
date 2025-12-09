<?php
session_start();
include 'db.php';
$msg = '';

if(isset($_POST['register'])){
    $student_name = $_POST['student_name'];
    $student_id = $_POST['student_id'];
    $grade = $_POST['grade'];

    if($student_name==''||$student_id==''||$grade==''){
        $msg = "All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (student_name, student_id, grade) VALUES (?,?,?)");
        $stmt->bind_param("sss",$student_name,$student_id,$grade);
        $stmt->execute();
        $msg = "Student registered successfully!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register Student</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<nav>
<a href="index.php">Home</a>
<a href="register_student.php">Register Student</a>
<a href="logout.php">Logout</a>
</nav>
<div class="container">
<h2>Register Student</h2>
<p style="color:red;"><?php echo $msg;?></p>
<form method="POST">
<input type="text" name="student_name" placeholder="Student Name">
<input type="text" name="student_id" placeholder="Student ID">
<input type="text" name="grade" placeholder="Grade">
<button name="register">Register Student</button>
</form>
</div>
</body>
</html>
