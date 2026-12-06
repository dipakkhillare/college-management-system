<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: login.php");
    exit;
}

include "db.php";

$msg = "";

if(isset($_POST['add'])){

$name   = mysqli_real_escape_string($conn,$_POST['name']);
$email  = mysqli_real_escape_string($conn,$_POST['email']);
$role   = mysqli_real_escape_string($conn,$_POST['role']);
$course = isset($_POST['course']) ? mysqli_real_escape_string($conn,$_POST['course']) : NULL;

if($role=="Principal"){
$course=NULL;
}

$password = password_hash("Pass@123", PASSWORD_DEFAULT);

/* Check Duplicate Email */

$check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($check)>0){

$msg="Email already exists!";

}else{

/* Insert Faculty */

$insert1=mysqli_query($conn,"
INSERT INTO faculty(name,email,role,course,password)
VALUES('$name','$email','$role','$course','$password')
");

/* Insert Login User */

$insert2=mysqli_query($conn,"
INSERT INTO users(name,email,password,role)
VALUES('$name','$email','$password','$role')
");

if($insert1 && $insert2){

$msg="Faculty Added Successfully! Default Password: Pass@123";

}else{

$msg="Error : ".mysqli_error($conn);

}

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Faculty</title>

<style>

body{
font-family:'Segoe UI';
background:linear-gradient(135deg,#1e3c72,#2a5298);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
margin:0;
}

.box{
background:white;
padding:40px;
width:420px;
border-radius:15px;
box-shadow:0 15px 35px rgba(0,0,0,0.3);
}

h2{
text-align:center;
color:#2a5298;
margin-bottom:20px;
}

input,select{
width:100%;
padding:12px;
margin:10px 0;
border-radius:8px;
border:1px solid #ccc;
font-size:14px;
}

button{
width:100%;
padding:12px;
background:#2a5298;
color:white;
border:none;
border-radius:8px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#1e3c72;
}

.success{
color:green;
text-align:center;
font-weight:bold;
margin-bottom:10px;
}

.error{
color:red;
text-align:center;
font-weight:bold;
margin-bottom:10px;
}

.back{
display:block;
text-align:center;
margin-top:15px;
text-decoration:none;
color:#2a5298;
}

</style>

<script>

function toggleCourse(){

var role=document.getElementById("role").value;
var courseBox=document.getElementById("courseBox");

if(role=="Teacher"){
courseBox.style.display="block";
}else{
courseBox.style.display="none";
}

}

</script>

</head>

<body>

<div class="box">

<h2>Add Faculty</h2>

<?php
if($msg!=""){

if(strpos($msg,"Error")!==false || strpos($msg,"exists")!==false){
echo "<div class='error'>$msg</div>";
}else{
echo "<div class='success'>$msg</div>";
}

}
?>

<form method="POST">

<input type="text" name="name" placeholder="Enter Faculty Name" required>

<input type="email" name="email" placeholder="Enter Email Address" required>

<select name="role" id="role" onchange="toggleCourse()" required>

<option value="">Select Role</option>

<option value="Principal">Principal</option>

<option value="Teacher">Teacher</option>

</select>

<div id="courseBox" style="display:none">

<select name="course">

<option value="">Select Course</option>

<option>BCA</option>
<option>BCS</option>
<option>BSc</option>
<option>BA</option>
<option>BCom</option>

<option>11th Science</option>
<option>12th Science</option>
<option>11th Commerce</option>
<option>12th Commerce</option>
<option>11th Arts</option>
<option>12th Arts</option>

</select>

</div>

<button type="submit" name="add">Add Faculty</button>

</form>

<a href="dashboard_admin.php" class="back">⬅ Back to Dashboard</a>

</div>

</body>
</html>