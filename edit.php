<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");
include 'db.php';
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM attendance WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();

if(isset($_POST['update'])){
    $student_id = $_POST['student_id'];
    $date = $_POST['date'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks'];

    $stmt = $conn->prepare("UPDATE attendance SET student_id=?, date=?, status=?, remarks=? WHERE id=?");
    $stmt->bind_param("isssi",$student_id,$date,$status,$remarks,$id);
    $stmt->execute();
    header("Location:index.php");
    exit;
}

$students = $conn->query("SELECT * FROM students ORDER BY student_name");
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Attendance</title>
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
<h2>Edit Attendance</h2>
<form method="POST">
<label>Student:
<select name="student_id">
<?php while($s=$students->fetch_assoc()){ ?>
<option value="<?php echo $s['id']; ?>" <?php if($s['id']==$record['student_id']) echo "selected"; ?>>
<?php echo htmlspecialchars($s['student_name'])." (".$s['student_id'].")";?></option>
<?php } ?>
</select>
</label><br>
<label>Date: <input type="date" name="date" value="<?php echo $record['date'];?>"></label><br>
<label>Status:
<select name="status">
<option value="Present" <?php if($record['status']=="Present") echo "selected";?>>Present</option>
<option value="Absent" <?php if($record['status']=="Absent") echo "selected";?>>Absent</option>
<option value="Late" <?php if($record['status']=="Late") echo "selected";?>>Late</option>
</select>
</label><br>
<label>Remarks: <input type="text" name="remarks" value="<?php echo $record['remarks'];?>"></label><br>
<button name="update">Update Attendance</button>
</form>
</div>
</body>
</html>
