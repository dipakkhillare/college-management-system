<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!='student'){
header("Location: login.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>My Result</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
display:flex;
background:#f4f6f9;
}

/* Sidebar */

.sidebar{
width:240px;
height:100vh;
background:#1e3c72;
color:white;
padding:20px;
position:fixed;
}

.sidebar h2{
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
margin:8px 0;
border-radius:6px;
}

.sidebar a:hover{
background:#2a5298;
}

/* Main */

.main{
margin-left:240px;
width:100%;
padding:30px;
}

/* Result Card */

.result-card{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

/* Table */

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
}

th,td{
padding:12px;
border-bottom:1px solid #eee;
text-align:left;
}

th{
background:#2a5298;
color:white;
}

.gradeA{
color:green;
font-weight:bold;
}

.gradeB{
color:#ff9800;
font-weight:bold;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>Student Panel</h2>

<a href="dashboard_student.php">Dashboard</a>
<a href="student_profile.php">Profile</a>
<a href="student_attendance.php">Attendance</a>
<a href="student_result.php">Result</a>
<a href="student_fees.php">Fees</a>
<a href="student_courses.php">Courses</a>
<a href="student_notices.php">Notices</a>
<a href="logout.php">Logout</a>

</div>

<div class="main">

<h2>My Result</h2>

<div class="result-card">

<table>

<tr>
<th>Subject</th>
<th>Marks</th>
<th>Grade</th>
</tr>

<tr>
<td>Java</td>
<td>85</td>
<td class="gradeA">A</td>
</tr>

<tr>
<td>PHP</td>
<td>90</td>
<td class="gradeA">A+</td>
</tr>

<tr>
<td>Database</td>
<td>80</td>
<td class="gradeB">B+</td>
</tr>

</table>

</div>

</div>

</body>
</html>