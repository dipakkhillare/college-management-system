<!DOCTYPE html>
<html>
<head>
<title>Enter Marks</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
margin:0;
font-family:Segoe UI;
display:flex;
background:#f4f6f9;
}

/* Sidebar */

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

/* Main */

.main{
margin-left:240px;
padding:40px;
width:100%;
}

/* Form Box */

.box{
background:white;
padding:30px;
border-radius:10px;
width:500px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

input{
width:100%;
padding:10px;
margin-top:10px;
margin-bottom:20px;
border:1px solid #ccc;
border-radius:6px;
}

button{
background:#2c5364;
color:white;
border:none;
padding:10px 20px;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#1e3c72;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>Teacher Panel</h2>

<a href="dashboard_teacher.php"><i class="fa fa-home"></i> Dashboard</a>
<a href="students.php"><i class="fa fa-users"></i> Students</a>
<a href="attendance.php"><i class="fa fa-calendar"></i> Attendance</a>
<a href="subjects.php"><i class="fa fa-book"></i> Subjects</a>
<a href="assignments.php"><i class="fa fa-file"></i> Assignments</a>
<a href="marks.php"><i class="fa fa-pen"></i> Enter Marks</a>
<a href="exams.php"><i class="fa fa-clipboard"></i> Exams</a>
<a href="reports.php"><i class="fa fa-chart-line"></i> Reports</a>
<a href="profile.php"><i class="fa fa-user"></i> Profile</a>
<a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a>

</div>

<div class="main">

<h1>Enter Marks</h1>

<div class="box">

<form method="post">

<label>Student Name</label>
<input type="text" name="student" required>

<label>Subject</label>
<input type="text" name="subject" required>

<label>Marks</label>
<input type="number" name="marks" required>

<button type="submit">Save Marks</button>

</form>

</div>

</div>

</body>
</html>