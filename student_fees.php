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

<title>Student Fees</title>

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
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
border-radius:6px;
margin:8px 0;
}

.sidebar a:hover{
background:#2a5298;
}

/* MAIN */

.main{
margin-left:240px;
width:100%;
padding:30px;
}

/* CARDS */

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
margin-bottom:30px;
}

.card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
text-align:center;
}

.card i{
font-size:25px;
margin-bottom:10px;
color:#2a5298;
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
text-align:left;
}

th{
background:#2a5298;
color:white;
}

.paid{
color:green;
font-weight:bold;
}

.pending{
color:red;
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

<h2>Fees Overview</h2>

<div class="cards">

<div class="card">
<i class="fa fa-money-bill"></i>
<h3>Total Fees</h3>
<p>30000</p>
</div>

<div class="card">
<i class="fa fa-check-circle"></i>
<h3>Paid</h3>
<p>15000</p>
</div>

<div class="card">
<i class="fa fa-clock"></i>
<h3>Pending</h3>
<p>15000</p>
</div>

</div>

<h3>Fees Details</h3>

<table>

<tr>
<th>Semester</th>
<th>Amount</th>
<th>Status</th>
</tr>

<tr>
<td>Semester 1</td>
<td>15000</td>
<td class="paid">Paid</td>
</tr>

<tr>
<td>Semester 2</td>
<td>15000</td>
<td class="pending">Pending</td>
</tr>

</table>

</div>

</body>
</html>