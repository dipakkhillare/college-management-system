<?php
session_start();
include "db.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$role = $_POST['role'];
$email = $_POST['email'];
$password = $_POST['password'];

/* ================= ADMIN LOGIN ================= */

if($role=="admin"){

$query = mysqli_query($conn,"SELECT * FROM admins WHERE email='$email'");

if(mysqli_num_rows($query)>0){

$row = mysqli_fetch_assoc($query);

if($password == $row['password']){

$_SESSION['admin_id'] = $row['id'];
$_SESSION['name'] = $row['name'];
$_SESSION['role'] = "admin";

header("Location: dashboard_admin.php");
exit;

}

}

echo "<script>alert('Invalid Admin Login');window.location='login.php';</script>";

}

/* ================= STUDENT LOGIN ================= */

elseif($role=="student"){

$query = mysqli_query($conn,"SELECT * FROM students WHERE email='$email' AND status='Approved'");

if(mysqli_num_rows($query)>0){

$row = mysqli_fetch_assoc($query);

if(password_verify($password,$row['password']) || $password==$row['password']){

$_SESSION['student_id'] = $row['id'];
$_SESSION['name'] = $row['name'];
$_SESSION['role'] = "student";

header("Location: dashboard_student.php");
exit;

}

}

echo "<script>alert('Invalid Student Login');window.location='login.php';</script>";

}

/* ================= TEACHER / PRINCIPAL LOGIN ================= */

elseif($role=="teacher"){

$query = mysqli_query($conn,"
SELECT * FROM faculty
WHERE email='$email'
AND (role='Teacher' OR role='Principal')
");

if(mysqli_num_rows($query)>0){

$row = mysqli_fetch_assoc($query);

if($password==$row['password'] || password_verify($password,$row['password'])){

$_SESSION['faculty_id']=$row['id'];
$_SESSION['name']=$row['name'];
$_SESSION['role']="teacher";

header("Location: dashboard_teacher.php");
exit;

}

}

echo "<script>alert('Invalid Faculty Login');window.location='login.php';</script>";

}

}
?>