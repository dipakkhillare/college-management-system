<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Apply Course</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
.home-btn{
display:inline-block;
margin-bottom:20px;
padding:10px 20px;
background:#2a5298;
color:white;
text-decoration:none;
border-radius:6px;
font-weight:500;
transition:0.3s;
}

.home-btn:hover{
background:#1e3c72;
}

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:linear-gradient(135deg,#1e3c72,#2a5298);
}

.container{
width:900px;
margin:40px auto;
background:#fff;
padding:40px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

h1{
text-align:center;
margin-bottom:30px;
color:#2a5298;
}

.section{
margin-bottom:30px;
}

.section h3{
margin-bottom:15px;
color:#1e3c72;
border-bottom:2px solid #eee;
padding-bottom:5px;
}

.form-row{
display:flex;
gap:20px;
margin-bottom:15px;
}

.form-row input,
.form-row select{
flex:1;
padding:12px;
border-radius:8px;
border:1px solid #ccc;
outline:none;
}

input:focus, select:focus{
border-color:#2a5298;
}

button{
width:100%;
padding:14px;
background:linear-gradient(45deg,#4CAF50,#2ecc71);
border:none;
color:#fff;
font-size:16px;
border-radius:8px;
cursor:pointer;
}

button:hover{
opacity:0.9;
}

</style>
</head>

<body>

<div class="container">
<a href="index.php" class="home-btn">⬅ Back to Home</a>

<h1>College Admission Form</h1>

<form method="POST" enctype="multipart/form-data">

<!-- Personal Details -->

<div class="section">
<h3>👤 Personal Details</h3>

<div class="form-row">
<input type="text" name="name" placeholder="Full Name" required>
<input type="date" name="dob" required>
</div>

<div class="form-row">
<select name="gender">
<option>Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>

<input type="text" name="aadhar" placeholder="Aadhar Number">
</div>

</div>

<!-- Contact Details -->

<div class="section">
<h3>📞 Contact Details</h3>

<div class="form-row">
<input type="email" name="email" placeholder="Email">
<input type="text" name="mobile" placeholder="Mobile Number">
</div>

<div class="form-row">
<input type="text" name="address" placeholder="Address">
</div>

</div>

<!-- Education Details -->

<div class="section">
<h3>🎓 Education Details</h3>

<div class="form-row">
<input type="text" name="school" placeholder="12th School/College Name">
<input type="number" name="marks" placeholder="12th Percentage">
</div>

</div>

<!-- Course Selection -->

<div class="section">
<h3>📚 Select Course</h3>

<div class="form-row">
<select name="course">

<option>Select Course</option>

<option>BCA - Bachelor of Computer Application</option>

<option>BCS - Bachelor of Computer Science</option>

<option>BSc - Bachelor of Science</option>

<option>BA - Bachelor of Arts</option>

</select>
</div>

</div>

<!-- Upload Documents -->

<div class="section">
<h3>📄 Upload Documents</h3>

<div class="form-row">
<input type="file" name="photo">
<input type="file" name="marksheet">
</div>

</div>

<button name="apply">Submit Application</button>

</form>

</div>

</body>
</html>