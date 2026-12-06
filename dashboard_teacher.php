<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors',1);

if(!isset($_SESSION['role']) || $_SESSION['role']!='teacher'){
    header("Location: login.php");
    exit;
}

include "db.php";

$email = $_SESSION['email'] ?? 'Teacher';

/* ===== DASHBOARD DATA ===== */

// total students
$students = mysqli_query($conn,"SELECT COUNT(id) as total FROM students");
$row_students = mysqli_fetch_assoc($students);
$total_students = $row_students['total'] ?? 0;

// total courses
$courses = mysqli_query($conn,"SELECT COUNT(id) as total FROM courses");
$row_courses = mysqli_fetch_assoc($courses);
$total_courses = $row_courses['total'] ?? 0;

// total exams
$exams = mysqli_query($conn,"SELECT COUNT(id) as total FROM exams");
$row_exams = mysqli_fetch_assoc($exams);
$total_exams = $row_exams['total'] ?? 0;

// attendance %
$attendance = mysqli_query($conn,"SELECT AVG(status='Present')*100 as rate FROM attendance");
$row_att = mysqli_fetch_assoc($attendance);
$attendance_rate = round($row_att['rate'] ?? 0);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Teacher Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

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

.user-badge{
background:#2c5364;
color:white;
padding:8px 15px;
border-radius:20px;
}

/* Main */

.main{
padding:35px;
}

/* Cards */

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:25px;
}

.card{
padding:25px;
border-radius:18px;
color:white;
font-size:18px;
font-weight:bold;
box-shadow:0 8px 20px rgba(0,0,0,0.08);
transition:0.3s;
text-align:center;
}

.card:hover{
transform:translateY(-8px);
}

.card i{
font-size:28px;
margin-bottom:10px;
}

.c1{background:linear-gradient(45deg,#43cea2,#185a9d);}
.c2{background:linear-gradient(45deg,#ff9966,#ff5e62);}
.c3{background:linear-gradient(45deg,#36d1dc,#5b86e5);}
.c4{background:linear-gradient(45deg,#f7971e,#ffd200);}

/* Welcome */

.welcome-box{
margin-top:30px;
background:white;
padding:25px;
border-radius:18px;
box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

/* Quick Buttons */

.quick-container{
display:flex;
flex-wrap:wrap;
gap:15px;
margin-top:20px;
}

.quick-btn{

display:block;
width:160px;
padding:20px;
background:#2c5364;
color:white;
text-align:center;
text-decoration:none;
border-radius:12px;
transition:0.3s;

}

.quick-btn:hover{

background:#1e3c72;
transform:translateY(-5px);

}

.quick-btn i{

font-size:22px;
margin-bottom:8px;

}

/* Mobile */

@media(max-width:900px){

.wrapper{
grid-template-columns:1fr;
}

.sidebar{
display:none;
}

}

</style>
</head>

<body>

<div class="wrapper">

<!-- Sidebar -->

<div class="sidebar">

<h2><i class="fa fa-chalkboard-teacher"></i> Teacher Panel</h2>

<a href="teacher_dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
<a href="students.php"><i class="fa fa-users"></i> Students</a>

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

<h2>Teacher Dashboard</h2>

<div class="user-badge">

<i class="fa fa-user-circle"></i>
<?php echo htmlspecialchars($email); ?>

</div>

</div>

<div class="main">

<div class="cards">

<div class="card c1">
<i class="fa fa-book"></i>
<br>
<?php echo $total_courses ?>
<br>
Total Courses
</div>

<div class="card c2">
<i class="fa fa-users"></i>
<br>
<?php echo $total_students ?>
<br>
Total Students
</div>

<div class="card c3">
<i class="fa fa-calendar"></i>
<br>
<?php echo $total_exams ?>
<br>
Upcoming Exams
</div>

<div class="card c4">
<i class="fa fa-chart-line"></i>
<br>
<?php echo $attendance_rate ?>%
<br>
Attendance Rate
</div>

</div>

<div class="welcome-box">

<h3>Quick Actions</h3>

<div class="quick-container">

<a href="attendance.php" class="quick-btn">
<i class="fa fa-calendar-check"></i><br>
Mark Attendance
</a>

<a href="students.php" class="quick-btn">
<i class="fa fa-users"></i><br>
View Students
</a>

<a href="subjects.php" class="quick-btn">
<i class="fa fa-book"></i><br>
Subjects
</a>

<a href="assignments.php" class="quick-btn">
<i class="fa fa-file"></i><br>
Assignments
</a>

<a href="marks.php" class="quick-btn">
<i class="fa fa-pen"></i><br>
Enter Marks
</a>

<a href="reports.php" class="quick-btn">
<i class="fa fa-chart-line"></i><br>
Reports
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>