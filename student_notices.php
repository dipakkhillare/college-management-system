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

<title>College Notices</title>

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

/* Notice Cards */

.notice{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
margin-bottom:15px;
transition:0.3s;
}

.notice:hover{
transform:translateY(-5px);
}

.notice-date{
color:#2a5298;
font-weight:bold;
margin-bottom:5px;
}

.notice-text{
font-size:15px;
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

<h2>College Notices</h2>

<br>

<div class="notice">

<div class="notice-date">
<i class="fa fa-calendar"></i> 05 Mar 2026
</div>

<div class="notice-text">
Semester exam will start from 20 March.
</div>

</div>

<div class="notice">

<div class="notice-date">
<i class="fa fa-calendar"></i> 02 Mar 2026
</div>

<div class="notice-text">
College annual function next week.
</div>

</div>

</div>

</body>
</html>