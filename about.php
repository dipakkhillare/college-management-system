<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>About - College Management System</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:linear-gradient(135deg,#1e3c72,#2a5298);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.container{
width:700px;
background:white;
padding:40px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

h1{
color:#1e3c72;
margin-bottom:15px;
}

p{
color:#555;
line-height:1.6;
margin-bottom:20px;
}

.objectives{
margin-top:20px;
}

.objectives h3{
color:#2a5298;
margin-bottom:10px;
}

.objectives ul{
list-style:none;
}

.objectives ul li{
padding:8px 0;
font-size:15px;
color:#444;
}

.objectives ul li i{
color:#2a5298;
margin-right:10px;
}

.project-box{
background:#f4f6ff;
padding:15px;
border-radius:8px;
margin-top:15px;
}

.back{
display:inline-block;
margin-top:20px;
text-decoration:none;
color:white;
background:#2a5298;
padding:10px 18px;
border-radius:6px;
transition:0.3s;
}

.back:hover{
background:#1e3c72;
}

</style>
</head>

<body>

<div class="container">

<h1><i class="fa-solid fa-graduation-cap"></i> About College Management System</h1>

<p>
The <b>College Management System</b> is a web-based application developed as a 
<b>BCA Final Year Project (2025-26)</b>. It helps colleges manage students, 
teachers, courses, exams, attendance and fees in a digital and efficient way.
</p>

<div class="project-box">
<b>Technology Used:</b><br>
PHP • MySQL • HTML • CSS • JavaScript
</div>

<div class="objectives">

<h3><i class="fa-solid fa-bullseye"></i> Objectives</h3>

<ul>
<li><i class="fa-solid fa-check"></i> Reduce manual paperwork</li>
<li><i class="fa-solid fa-check"></i> Improve data accuracy</li>
<li><i class="fa-solid fa-check"></i> Provide role based access (Admin, Teacher, Student)</li>
<li><i class="fa-solid fa-check"></i> Fast and secure management system</li>
<li><i class="fa-solid fa-check"></i> Easy student and fee management</li>
</ul>

</div>

<a href="index.php" class="back">
<i class="fa-solid fa-arrow-left"></i> Back to Home
</a>

</div>

</body>
</html>