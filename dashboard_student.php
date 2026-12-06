<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!='student'){
    header("Location: login.php");
    exit;
}

$name = isset($_SESSION['name']) ? $_SESSION['name'] : "Student";
?>

<!DOCTYPE html>
<html>
<head>

<title>Student Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI';
}

body{
display:flex;
background:#f4f6f9;
}

/* SIDEBAR */

.sidebar{
width:240px;
height:100vh;
background:#1e3c72;
color:white;
padding:20px;
position:fixed;
}

.sidebar h2{
margin-bottom:30px;
text-align:center;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
border-radius:6px;
margin:8px 0;
transition:0.3s;
}

.sidebar a:hover{
background:#2a5298;
}

/* MAIN */

.main{
margin-left:240px;
width:100%;
}

/* TOPBAR */

.topbar{
background:white;
padding:15px 30px;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
display:flex;
justify-content:space-between;
align-items:center;
}

.topbar h3{
color:#333;
}

/* CARDS */

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
padding:30px;
}

.card{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 4px 12px rgba(0,0,0,0.1);
transition:0.3s;
cursor:pointer;
}

.card:hover{
transform:translateY(-6px);
box-shadow:0 10px 20px rgba(0,0,0,0.2);
}

.card i{
font-size:28px;
margin-bottom:10px;
color:#2a5298;
}

.card h4{
margin-bottom:5px;
}

/* SECTION */

.section{
padding:30px;
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
background:white;
border-radius:10px;
overflow:hidden;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

th,td{
padding:12px;
border-bottom:1px solid #eee;
}

th{
background:#2a5298;
color:white;
text-align:left;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h2>Student Panel</h2>

<a href="dashboard_student.php"><i class="fa fa-home"></i> Dashboard</a>

<a href="student_profile.php"><i class="fa fa-user"></i> Profile</a>

<a href="student_attendance.php"><i class="fa fa-calendar-check"></i> Attendance</a>

<a href="student_result.php"><i class="fa fa-file-lines"></i> Result</a>

<a href="student_fees.php"><i class="fa fa-money-bill"></i> Fees</a>

<a href="student_courses.php"><i class="fa fa-book"></i> Courses</a>

<a href="student_notices.php"><i class="fa fa-bell"></i> Notices</a>

<a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>

</div>

<!-- MAIN -->

<div class="main">

<!-- TOPBAR -->

<div class="topbar">

<h3>Welcome <?php echo $name; ?></h3>

<div>
<i class="fa fa-user-circle fa-2x"></i>
</div>

</div>

<!-- CARDS -->

<div class="cards">

<div class="card">
<i class="fa fa-calendar-check"></i>
<h4>Attendance</h4>
<p>View your attendance</p>
</div>
<div class="card" onclick="location.href='student_services.php'">
<i class="fa fa-id-card"></i>
<h4>Student Services</h4>
<p>Apply for certificates</p>
</div>

<div class="card" onclick="location.href='certificate_download.php'">
<i class="fa fa-download"></i>
<h4>Certificates</h4>
<p>Download your certificates</p>
</div>

<div class="card">
<i class="fa fa-file-lines"></i>
<h4>Results</h4>
<p>Check exam results</p>
</div>

<div class="card">
<i class="fa fa-money-bill"></i>
<h4>Fees</h4>
<p>View fee details</p>
</div>

<div class="card">
<i class="fa fa-bell"></i>
<h4>Notices</h4>
<p>Latest announcements</p>
</div>

</div>

<!-- NOTICE SECTION -->

<div class="section">

<h3>Latest Notices</h3>

<br>

<table>

<tr>
<th>Date</th>
<th>Notice</th>
</tr>

<tr>
<td>05 Mar 2026</td>
<td>Semester exam will start from 20 March.</td>
</tr>

<tr>
<td>02 Mar 2026</td>
<td>College annual function next week.</td>
</tr>

</table>

</div>

</div>

</body>
</html>