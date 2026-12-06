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

<title>My Courses</title>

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
transition:0.3s;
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

/* Course Grid */

.course-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-top:20px;
}

.course-card{
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
text-align:center;
transition:0.3s;
}

.course-card:hover{
transform:translateY(-6px);
box-shadow:0 10px 20px rgba(0,0,0,0.2);
}

.course-card i{
font-size:30px;
margin-bottom:10px;
color:#2a5298;
}

.course-card h3{
font-size:18px;
}

</style>

</head>

<body>

<!-- Sidebar -->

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

<!-- Main -->

<div class="main">

<h2>My Courses</h2>

<div class="course-grid">

<div class="course-card">
<i class="fa fa-code"></i>
<h3>Java Programming</h3>
</div>

<div class="course-card">
<i class="fa fa-laptop-code"></i>
<h3>PHP Web Development</h3>
</div>

<div class="course-card">
<i class="fa fa-database"></i>
<h3>Database Management</h3>
</div>

<div class="course-card">
<i class="fa fa-network-wired"></i>
<h3>Computer Networks</h3>
</div>

</div>

</div>

</body>
</html>