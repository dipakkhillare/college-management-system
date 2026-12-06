<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!='student'){
header("Location: login.php");
exit;
}

$name = $_SESSION['name'] ?? "Student";
$email = $_SESSION['email'] ?? "student@email.com";
?>

<!DOCTYPE html>
<html>
<head>

<title>Student Profile</title>

<style>

body{
font-family:Segoe UI;
background:#f4f6f9;
}

.profile{
width:400px;
margin:100px auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

h2{
text-align:center;
margin-bottom:20px;
}

.row{
margin:10px 0;
}

</style>

</head>

<body>

<div class="profile">

<h2>Student Profile</h2>

<div class="row">
<b>Name:</b> <?php echo $name; ?>
</div>

<div class="row">
<b>Email:</b> <?php echo $email; ?>
</div>

<div class="row">
<b>Course:</b> BCA
</div>

</div>

</body>
</html>