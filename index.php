<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>College Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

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
overflow-x:hidden;
}

/* ===== NAVBAR ===== */
.nav{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 60px;
background:rgba(255,255,255,0.08);
backdrop-filter:blur(10px);
position:sticky;
top:0;
z-index:1000;
}

.logo{
font-size:22px;
font-weight:700;
letter-spacing:1px;
}

.nav-links a{
color:#fff;
text-decoration:none;
margin-left:25px;
font-weight:500;
transition:0.3s;
}

.nav-links a:hover{
color:#4CAF50;
}

/* ===== HERO SECTION ===== */
.hero{
height:85vh;
display:flex;
justify-content:center;
align-items:center;
flex-direction:column;
text-align:center;
padding:20px;
}

.hero h1{
font-size:48px;
font-weight:700;
margin-bottom:20px;
animation:fadeDown 1s ease;
}

.hero p{
font-size:18px;
max-width:650px;
margin-bottom:35px;
opacity:0.9;
}

.btn{
display:inline-block;
padding:14px 32px;
margin:10px;
border-radius:50px;
text-decoration:none;
font-weight:600;
transition:0.3s;
box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

.register{
background:linear-gradient(45deg,#4CAF50,#2ecc71);
color:#fff;
}

.register:hover{
transform:translateY(-3px);
}

.login{
background:#fff;
color:#2a5298;
}

.login:hover{
transform:translateY(-3px);
}
.info{
background:#ff9800;
color:white;
}

.info:hover{
transform:translateY(-3px);
}
/* ===== STATUS SECTION ===== */
.status-box{
background:#fff;
color:#333;
padding:60px 20px;
border-radius:40px 40px 0 0;
margin-top:-40px;
}

.status-box h2{
margin-bottom:30px;
font-weight:600;
}

.status-form{
max-width:450px;
margin:auto;
background:#f9f9f9;
padding:30px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.status-form input{
width:100%;
padding:12px;
margin:10px 0;
border-radius:8px;
border:1px solid #ddd;
outline:none;
}

.status-form input:focus{
border-color:#2a5298;
}

.status-form button{
width:100%;
padding:12px;
background:linear-gradient(45deg,#1e3c72,#2a5298);
color:#fff;
border:none;
border-radius:8px;
font-weight:600;
cursor:pointer;
transition:0.3s;
}

.status-form button:hover{
opacity:0.9;
}

.result{
margin-top:15px;
padding:15px;
border-radius:10px;
font-weight:500;
}

.success{
background:#e7f7ee;
color:#0a6b3a;
}

.error{
background:#ffe5e5;
color:red;
}

/* ===== FOOTER ===== */
.footer{
text-align:center;
padding:25px;
background:#1e3c72;
font-size:14px;
color:#ccc;
}

/* Animation */
@keyframes fadeDown{
from{opacity:0;transform:translateY(-30px);}
to{opacity:1;transform:translateY(0);}
}

@media(max-width:768px){
.hero h1{font-size:32px;}
.nav{flex-direction:column;}
.nav-links{margin-top:10px;}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="nav">
<div class="logo">🎓 College Management</div>
<div class="nav-links">
<a href="index.php">Home</a>

<a href="about.php">About</a>

<a href="courses.php">📚 Courses</a>

<a href="apply_course.php">📝 Apply Course</a>

<a href="gallery.php">📷 Gallery</a>

<a href="contact.php">Contact</a>

<a href="create_password.php">Create Password</a>

<a href="login.php">Admin Login</a>
</div>>
</div>

<!-- HERO -->
<div class="hero">
<h1>Welcome to College Management System</h1>
<p>Manage students, courses, faculty, exams and fees in one powerful digital platform designed for modern institutions.</p>

<a href="student_register.php" class="btn register">📝 Student Registration</a>

<a href="student_login.php" class="btn login">🔐 Student Login</a>

<a href="website_info.php" class="btn info">ℹ Website Information</a>

</div>

<!-- STATUS CHECK -->
<div class="status-box">
<h2>🔎 Check Status & Download</h2>

<div class="status-form">
<form method="POST">
<input type="text" name="student_id" placeholder="Enter Student ID" required>
<input type="email" name="email" placeholder="Enter Email" required>
<button name="check">Check Status</button>
</form>

<?php
if(isset($_POST['check'])){
$id = $_POST['student_id'];
$email = $_POST['email'];

$q = mysqli_query($conn,"
SELECT * FROM students 
WHERE student_id='$id' AND email='$email'
");

if(mysqli_num_rows($q)>0){
$row = mysqli_fetch_assoc($q);

echo "<div class='result success'>";
echo "Status: <b>".$row['status']."</b><br>";

if($row['status']=="Active"){
echo "<br>";
echo "<a href='id_card.php?id=".$row['id']."'>🪪 Download ID Card</a><br>";
echo "<a href='admission_slip.php?id=".$row['id']."'>📄 Download Admission Slip</a>";
}
echo "</div>";
}
else{
echo "<div class='result error'>Student Not Found</div>";
}
}
?>
</div>
</div>

<!-- FOOTER -->
<div class="footer">
© 2025–26 College Management System | Project By: Dipak Balasaheb Khillare
</div>

</body>
</html>