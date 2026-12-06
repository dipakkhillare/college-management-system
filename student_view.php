<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: login.html");
    exit;
}
include 'db.php';

// JOIN query to get course name
$data = mysqli_query($conn,"
SELECT s.*, c.course_name 
FROM students s
LEFT JOIN courses c ON s.course_id=c.id
ORDER BY s.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>View Students</title>
<style>
body{font-family:Segoe UI;background:#f4f6fb}
.box{
  width:90%;margin:40px auto;
  background:#fff;padding:20px;
  border-radius:10px;
}
table{
  width:100%;border-collapse:collapse;
}
th,td{
  padding:10px;border-bottom:1px solid #eee;
}
th{background:#f2f5ff}
a{padding:5px 8px;border-radius:4px;color:#fff;text-decoration:none}
.del{background:#ff6b6b}
.add{background:#4a7bd0}
</style>
</head>
<body>

<div class="box">
<h2>Student List</h2>
<a href="student_add.php" class="add">+ Add Student</a>

<table>
<tr>
  <th>Sr No</th>
  <th>Name</th>
  <th>Email</th>
  <th>Course</th>
  <th>Year</th>
  <th>Action</th>
</tr>

<?php 
$no = 1;
while($row = mysqli_fetch_assoc($data)){ 
?>
<tr>
  <td><?php echo $no++; ?></td>
  <td><?php echo $row['name']; ?></td>
  <td><?php echo $row['email']; ?></td>
  <td><?php echo $row['course_name']; ?></td>
  <td><?php echo $row['year']; ?></td>
  <td>
    <a class="del" 
       href="student_delete.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Delete student?')">
       Delete
    </a>
  </td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>