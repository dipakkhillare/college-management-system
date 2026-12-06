<?php
session_start();
include "db.php";

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

// Exams Fetch
$query = mysqli_query($conn,"
SELECT e.exam_name, e.exam_date, c.course_name 
FROM exams e
LEFT JOIN courses c ON e.course_id = c.id
ORDER BY e.exam_date ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Exams</title>

<style>
body{
font-family:Segoe UI;
background:#f4f6fb;
margin:0;
}

.container{
width:90%;
margin:30px auto;
background:#fff;
padding:20px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

h2{
color:#2a5298;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th,td{
padding:10px;
border-bottom:1px solid #ddd;
text-align:center;
}

th{
background:#2a5298;
color:white;
}

.back{
text-decoration:none;
background:#28a745;
color:white;
padding:6px 12px;
border-radius:5px;
float:right;
}
</style>

</head>
<body>

<div class="container">

<a href="dashboard_student.php" class="back">⬅ Back</a>

<h2>My Exams</h2>

<table>
<tr>
<th>Exam Name</th>
<th>Course</th>
<th>Exam Date</th>
</tr>

<?php
if(mysqli_num_rows($query) > 0){
while($row = mysqli_fetch_assoc($query)){
echo "<tr>
<td>".$row['exam_name']."</td>
<td>".$row['course_name']."</td>
<td>".$row['exam_date']."</td>
</tr>";
}
} else {
echo "<tr><td colspan='3'>No Exams Available</td></tr>";
}
?>

</table>

</div>

</body>
</html>