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

<title>Download Certificates</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
font-family:Segoe UI;
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

/* Card */

.card{
background:white;
padding:35px;
width:420px;
border-radius:12px;
box-shadow:0 6px 15px rgba(0,0,0,0.15);
}

h2{
margin-bottom:20px;
}

/* Buttons */

.btn{
display:flex;
align-items:center;
gap:10px;
padding:12px;
margin:10px 0;
background:#2a5298;
color:white;
text-decoration:none;
border-radius:6px;
transition:0.3s;
}

.btn:hover{
background:#1e3c72;
transform:translateX(5px);
}

.btn i{
font-size:18px;
}

</style>

</head>

<body>

<div class="card">

<h2><i class="fa fa-download"></i> Download Certificates</h2>

<a class="btn" href="#">
<i class="fa fa-file"></i>
Download Bonafide Certificate
</a>

<a class="btn" href="#">
<i class="fa fa-file"></i>
Download Leaving Certificate
</a>

<a class="btn" href="#">
<i class="fa fa-file"></i>
Download Character Certificate
</a>

</div>

</body>
</html>