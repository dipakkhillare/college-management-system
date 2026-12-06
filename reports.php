<!DOCTYPE html>
<html>
<head>
<title>Reports</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
margin:0;
font-family:Segoe UI;
display:flex;
background:#f4f6f9;
}

.sidebar{
width:240px;
height:100vh;
background:linear-gradient(#0f2027,#203a43,#2c5364);
color:white;
position:fixed;
padding-top:20px;
}

.sidebar h2{
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
padding:15px 25px;
text-decoration:none;
}

.sidebar a:hover{
background:#3a5561;
}

.main{
margin-left:240px;
padding:40px;
width:100%;
}

.card{
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
width:500px;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>Teacher Panel</h2>

<a href="dashboard_teacher.php">Dashboard</a>
<a href="students.php">Students</a>
<a href="attendance.php">Attendance</a>
<a href="subjects.php">Subjects</a>
<a href="assignments.php">Assignments</a>
<a href="marks.php">Enter Marks</a>
<a href="exams.php">Exams</a>
<a href="reports.php">Reports</a>
<a href="profile.php">Profile</a>
<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>Reports</h1>

<div class="card">

<h3>Student Reports</h3>

<ul>
<li>Attendance Report</li>
<li>Marks Report</li>
<li>Assignment Report</li>
</ul>

</div>

</div>

</body>
</html>