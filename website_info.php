<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Website Information</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:linear-gradient(135deg,#1e3c72,#2a5298);
color:#fff;
}

.container{
max-width:1000px;
margin:60px auto;
background:white;
color:#333;
padding:40px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

h1{
text-align:center;
color:#2a5298;
margin-bottom:20px;
}

.section{
margin-top:25px;
}

.section h2{
color:#1e3c72;
margin-bottom:10px;
}

.section p{
line-height:1.7;
}

.features{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:15px;
margin-top:10px;
}

.card{
background:#f4f6ff;
padding:15px;
border-radius:10px;
}

.buttons{
text-align:center;
margin-top:30px;
}

.btn{
display:inline-block;
margin:10px;
padding:12px 25px;
border-radius:30px;
text-decoration:none;
color:white;
font-weight:600;
}

.pdf{
background:#4CAF50;
}

.synopsis{
background:#ff9800;
}
.ppt{
background:#e91e63;
}
.home{
background:#2a5298;
}

.btn:hover{
opacity:0.9;
}

</style>
</head>

<body>

<div class="container">

<h1>College Management System</h1>

<div class="section">
<h2>About the Project</h2>

<p>
The College Management System is a web-based application developed for managing
college academic and administrative activities digitally. The system helps
manage students, faculty, courses, attendance, exams and fee records efficiently.
</p>

<p>
This project is developed as a BCA Final Year Project by
<b>Dipak Balasaheb Khillare</b> and <b>Shruti Raju Parse</b>
under the guidance of <b>Prof. Dipali Mam</b>.
</p>

</div>

<div class="section">
<h2>College Information</h2>

<p>
SSB BCA & BCS College, Jintur is affiliated with
Swami Ramanand Teerth Marathwada University, Nanded.
The college provides quality education in computer applications and science programs.
</p>
</div>

<div class="section">
<h2>Project Modules</h2>

<div class="features">

<div class="card">Student Management</div>

<div class="card">Faculty Management</div>

<div class="card">Course Management</div>

<div class="card">Attendance System</div>

<div class="card">Exam & Result Management</div>

<div class="card">Fees Management</div>

</div>

</div>

<div class="section">
<h2>Key Features</h2>

<div class="features">

<div class="card">Centralized Database</div>

<div class="card">Role Based Login</div>

<div class="card">Automated Attendance</div>

<div class="card">Exam Result System</div>

<div class="card">Online Fee Records</div>

<div class="card">Secure Access</div>

</div>

</div>

<div class="buttons">

<a href="project.pdf" target="_blank" class="btn pdf">
📄 View Project Report
</a>
<a href="Shruti Project Bca Ty .pdf" target="_blank" class="btn pdf">
📄 View Project Report Shruti
</a>
<a href="Shruti Documention Bca Ty.pdf" target="_blank" class="btn pdf">
📄 View Project Report Documention Code Shruti
</a>
<a href="Dipak Project Bca Ty.pdf" target="_blank" class="btn pdf">
📄 View Project Report Dipak
</a>
<a href="Dipak Documention Bca Pro.pdf" target="_blank" class="btn pdf">
📄 View Project Report Documention Code Dipak
</a>

<a href="synopsis.pdf" target="_blank" class="btn synopsis">
📑 View Synopsis
</a>

<a href="presentation.pptx" target="_blank" class="btn ppt">
📊 View PPT
</a>

<a href="index.php" class="btn home">
⬅ Back to Home
</a>

</div>

</div>

</body>
</html>