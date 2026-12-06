<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<title>Exams</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#f1f5f9;
}

/* Layout */

.wrapper{
display:grid;
grid-template-columns:260px 1fr;
min-height:100vh;
}

/* Sidebar */

.sidebar{
background:linear-gradient(180deg,#0f2027,#203a43,#2c5364);
color:white;
padding:25px;
}

.sidebar h2{
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
padding:12px 15px;
margin:10px 0;
text-decoration:none;
color:white;
border-radius:8px;
transition:0.3s;
}

.sidebar a:hover{
background:rgba(255,255,255,0.15);
transform:translateX(5px);
}

/* Header */

.header{
background:white;
padding:18px 30px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

/* Main */

.main{
padding:35px;
}

/* Exam Table */

.exam-box{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 8px 20px rgba(0,0,0,0.05);
margin-top:20px;
}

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
background:#2c5364;
color:white;
}

</style>

</head>

<body>

<div class="wrapper">

<!-- Sidebar -->

<div class="sidebar">

<h2><i class="fa fa-chalkboard-teacher"></i> Teacher Panel</h2>

<a href="teacher_dashboard.php"><i class="fa fa-home"></i> Dashboard</a>

<a href="student_view.php"><i class="fa fa-users"></i> Students</a>

<a href="attendance.php"><i class="fa fa-calendar-check"></i> Attendance</a>

<a href="subjects.php"><i class="fa fa-book"></i> Subjects</a>

<a href="assignments.php"><i class="fa fa-file-alt"></i> Assignments</a>

<a href="marks.php"><i class="fa fa-pen"></i> Enter Marks</a>

<a href="exam_list.php"><i class="fa fa-clipboard"></i> Exams</a>

<a href="reports.php"><i class="fa fa-chart-bar"></i> Reports</a>

<a href="profile.php"><i class="fa fa-user"></i> Profile</a>

<a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>

</div>

<!-- Content -->

<div>

<div class="header">

<h2>Exams</h2>

</div>

<div class="main">

<div class="exam-box">

<h3>Upcoming Exams List</h3>

<table>

<tr>
<th>ID</th>
<th>Subject</th>
<th>Date</th>
</tr>

<tr>
<td>1</td>
<td>Java</td>
<td>20 March 2026</td>
</tr>

<tr>
<td>2</td>
<td>PHP</td>
<td>25 March 2026</td>
</tr>

<tr>
<td>3</td>
<td>Database</td>
<td>28 March 2026</td>
</tr>

</table>

</div>

</div>

</div>

</div>

</body>
</html>