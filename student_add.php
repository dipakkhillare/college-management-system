<?php
session_start();
include "db.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: login.html");
    exit();
}

$courses = mysqli_query($conn,"SELECT * FROM courses");

if(isset($_POST['save'])){
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $caste = $_POST['caste_category'];
    $year = $_POST['year'];
    $course_id = $_POST['course_id'];
    $address = $_POST['address'];

    mysqli_query($conn,"
    INSERT INTO students 
    (student_id,name,email,phone,gender,caste_category,year,course_id,address,status,created_at)
    VALUES
    ('$student_id','$name','$email','$phone','$gender','$caste','$year','$course_id','$address','Active',NOW())
    ");

    header("Location: student_view.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<style>
body{font-family:Segoe UI;background:#f4f6fb}
.container{
width:60%;
margin:40px auto;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,.1);
}
h2{text-align:center;color:#2f6db0}
.form-group{margin-bottom:15px}
label{font-weight:600}
input,select,textarea{
width:100%;
padding:8px;
margin-top:5px;
border:1px solid #ccc;
border-radius:6px;
}
button{
background:#2f6db0;
color:white;
padding:10px;
border:none;
width:100%;
border-radius:6px;
font-size:16px;
}
</style>
</head>

<body>

<div class="container">
<h2>Add New Student</h2>

<form method="post">

<div class="form-group">
<label>Student ID</label>
<input type="text" name="student_id" required>
</div>

<div class="form-group">
<label>Full Name</label>
<input type="text" name="name" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="form-group">
<label>Phone Number</label>
<input type="text" name="phone" required>
</div>

<div class="form-group">
<label>Gender</label>
<select name="gender" required>
<option value="">Select</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>

<div class="form-group">
<label>Caste Category</label>
<select name="caste_category" required>
<option value="">Select</option>
<option>OPEN</option>
<option>OBC</option>
<option>SC</option>
<option>ST</option>
<option>VJ</option>
<option>NT</option>
</select>
</div>

<div class="form-group">
<label>Year</label>
<select name="year" required>
<option value="">Select</option>
<option>FY</option>
<option>SY</option>
<option>TY</option>
</select>
</div>

<div class="form-group">
<label>Course</label>
<select name="course_id" required>
<option value="">Select Course</option>
<?php while($c=mysqli_fetch_assoc($courses)){ ?>
<option value="<?= $c['id'] ?>">
<?= $c['course_name'] ?>
</option>
<?php } ?>
</select>
</div>

<div class="form-group">
<label>Address</label>
<textarea name="address" rows="3"></textarea>
</div>

<button type="submit" name="save">Register Student</button>

</form>
</div>

</body>
</html>