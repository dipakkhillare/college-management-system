<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!='teacher'){
    header("Location: login.php");
    exit;
}
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Mark Attendance</title>
<style>
body{
  font-family:Segoe UI;
  background:#eef2f7;
  padding:30px;
}
.box{
  background:#fff;
  padding:25px;
  border-radius:12px;
  box-shadow:0 8px 20px rgba(0,0,0,.08);
}
table{
  width:100%;
  border-collapse:collapse;
}
th,td{
  padding:10px;
  border-bottom:1px solid #eee;
  text-align:center;
}
th{
  background:#f3f6ff;
}
button{
  padding:10px 20px;
  background:#243b55;
  color:white;
  border:none;
  border-radius:6px;
  cursor:pointer;
}
.present{color:green;font-weight:bold}
.absent{color:red;font-weight:bold}
</style>
</head>
<body>

<div class="box">
<h2>Mark Attendance</h2>

<?php
if(isset($_POST['save_attendance'])){
    $date = $_POST['date'];

    foreach($_POST['attendance'] as $student_id => $status){

        // Duplicate check
        $check = mysqli_query($conn,"SELECT * FROM attendance 
        WHERE student_id='$student_id' AND date='$date'");

        if(mysqli_num_rows($check)==0){
            mysqli_query($conn,"INSERT INTO attendance(student_id,date,status)
            VALUES('$student_id','$date','$status')");
        }
    }

    echo "<p style='color:green;font-weight:bold;'>Attendance Saved Successfully!</p>";
}
?>

<form method="POST">

<label>Select Date:</label>
<input type="date" name="date" required>
<br><br>

<table>
<tr>
<th>Sr No</th>
<th>Student Name</th>
<th>Present</th>
<th>Absent</th>
</tr>

<?php
$students = mysqli_query($conn,"SELECT * FROM students ORDER BY id ASC");
$i=1;
while($row = mysqli_fetch_assoc($students)){
?>

<tr>
<td><?php echo $i++; ?></td>
<td><?php echo $row['name']; ?></td>

<td>
<input type="radio" 
name="attendance[<?php echo $row['id']; ?>]" 
value="Present" required>
</td>

<td>
<input type="radio" 
name="attendance[<?php echo $row['id']; ?>]" 
value="Absent" required>
</td>
</tr>

<?php } ?>

</table>

<br>
<button type="submit" name="save_attendance">
Save Attendance
</button>

</form>

<hr><br>

<h3>Attendance Records</h3>

<table>
<tr>
<th>Sr No</th>
<th>Student Name</th>
<th>Date</th>
<th>Status</th>
</tr>

<?php
$result = mysqli_query($conn,"
SELECT attendance.*, students.name 
FROM attendance 
JOIN students ON attendance.student_id = students.id
ORDER BY attendance.date DESC
");

$j=1;
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $j++; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['date']; ?></td>
<td class="<?php echo ($row['status']=='Present')?'present':'absent'; ?>">
<?php echo $row['status']; ?>
</td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard_teacher.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>