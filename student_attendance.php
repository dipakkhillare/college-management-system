<?php
session_start();
include "db.php";

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

// Attendance Records Fetch
$query = mysqli_query($conn,"
SELECT date, status
FROM attendance
WHERE student_id='$student_id'
ORDER BY date DESC
");

// Percentage Calculate
$total = 0;
$present = 0;

$count_query = mysqli_query($conn,"
SELECT status FROM attendance 
WHERE student_id='$student_id'
");

while($row = mysqli_fetch_assoc($count_query)){
    $total++;
    if($row['status']=="Present"){
        $present++;
    }
}

$percent = 0;
if($total > 0){
    $percent = round(($present/$total)*100);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Attendance</title>
<style>
body{font-family:Segoe UI;background:#f4f6fb;margin:0}
.container{
width:90%;
margin:30px auto;
background:#fff;
padding:20px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}
h2{color:#2a5298}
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
th{background:#2a5298;color:white}
.present{color:green;font-weight:bold}
.absent{color:red;font-weight:bold}
.top-box{
background:#2a5298;
color:white;
padding:15px;
border-radius:8px;
width:220px;
text-align:center;
font-size:18px;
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

<h2>My Attendance</h2>

<div class="top-box">
Attendance: <?php echo $percent; ?>%
</div>

<table>
<tr>
<th>Date</th>
<th>Status</th>
</tr>

<?php
if(mysqli_num_rows($query) > 0){
while($row = mysqli_fetch_assoc($query)){
$status_class = ($row['status']=="Present") ? "present" : "absent";
echo "<tr>
<td>".$row['date']."</td>
<td class='$status_class'>".$row['status']."</td>
</tr>";
}
} else {
echo "<tr><td colspan='2'>No Attendance Records Found</td></tr>";
}
?>

</table>

</div>

</body>
</html>