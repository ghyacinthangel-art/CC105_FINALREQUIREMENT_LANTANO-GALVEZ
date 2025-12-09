<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");
include 'db.php';

$search = $_GET['search'] ?? '';

if ($search != '') {
    $stmt = $conn->prepare("SELECT a.*, s.student_name, s.student_id, s.grade 
                            FROM attendance a 
                            JOIN students s ON a.student_id=s.id 
                            WHERE s.student_name LIKE ? OR s.student_id LIKE ? 
                            ORDER BY a.date DESC");
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
} else {
    $stmt = $conn->prepare("SELECT a.*, s.student_name, s.student_id, s.grade 
                            FROM attendance a 
                            JOIN students s ON a.student_id=s.id 
                            ORDER BY a.date DESC");
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Attendance Records</title>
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
<h2>Attendance Records</h2>
<form method="GET">
<input type="search" name="search" placeholder="Search student name or ID" value="<?php echo htmlspecialchars($search); ?>">
<button>Search</button>
</form>

<table>
<tr>
<th>ID</th>
<th>Student Name</th>
<th>Student ID</th>
<th>Grade</th>
<th>Date</th>
<th>Status</th>
<th>Remarks</th>
<th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['student_name']); ?></td>
<td><?php echo htmlspecialchars($row['student_id']); ?></td>
<td><?php echo htmlspecialchars($row['grade']); ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['remarks']; ?></td>
<td>
<a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
<a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this record?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
