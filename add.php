<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");
include 'db.php';

$msg = '';
if(isset($_POST['save'])){
    $student_id = $_POST['student_id'];
    $date = $_POST['date'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks'];

    if($student_id=='' || $date=='' || $status==''){
        $msg='Please fill required fields.';
    } else {
        $stmt = $conn->prepare("INSERT INTO attendance (student_id,date,status,remarks) VALUES (?,?,?,?)");
        $stmt->bind_param("isss",$student_id,$date,$status,$remarks);
        $stmt->execute();
        header("Location:index.php");
        exit;
    }
}

$students = $conn->query("SELECT * FROM students ORDER BY student_name");
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Attendance</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<nav>
<a href="index.php">Home</a>
<a href="register_student.php">Register Student</a>
<a href="add.php">Add Attendance</a>
<a href="logout.php">Logout</a>
</nav>

<div class="container">
<h2>Add Attendance</h2>
<p style="color:red;"><?php echo $msg; ?></p>
<form method="POST">
<label>Student:
<select name="student_id">
<?php while($s=$students->fetch_assoc()){ ?>
<option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['student_name'])." (".$s['student_id'].")";?></option>
<?php } ?>
</select>
</label><br>
<label>Date: <input type="date" name="date"></label><br>
<label>Status:
<select name="status">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
<option value="Late">Late</option>
</select>
</label><br>
<label>Remarks: <input type="text" name="remarks"></label><br>
<button name="save">Save Attendance</button>
</form>
</div>
</body>
</html>
