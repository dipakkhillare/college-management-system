<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!='teacher'){
    header("Location: login.html");
    exit;
}
include 'db.php';

$email = $_SESSION['email'];

$data = mysqli_query($conn,
"SELECT * FROM faculty WHERE email='$email' LIMIT 1");

$teacher = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
<title>Teacher Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{
  margin:0;
  font-family:Segoe UI, Arial;
  background:#f4f6fb;
}
.box{
  max-width:500px;
  margin:60px auto;
  background:#fff;
  padding:30px;
  border-radius:14px;
  box-shadow:0 10px 25px rgba(0,0,0,.1);
}
h2{text-align:center;margin-bottom:20px}
.profile-row{
  margin:10px 0;
  padding:10px;
  background:#f2f5ff;
  border-radius:8px;
}
label{
  font-weight:600;
  color:#333;
}
.back{
  display:block;
  text-align:center;
  margin-top:20px;
  text-decoration:none;
  color:#fff;
  background:#4a7bd0;
  padding:10px;
  border-radius:8px;
}
</style>
</head>

<body>

<div class="box">
  <h2>👤 Teacher Profile</h2>

  <div class="profile-row">
    <label>Name:</label><br>
    <?php echo $teacher['name'] ?? 'Not Available'; ?>
  </div>

  <div class="profile-row">
    <label>Email:</label><br>
    <?php echo $email; ?>
  </div>

  <div class="profile-row">
    <label>Department:</label><br>
    <?php echo $teacher['department'] ?? 'Not Available'; ?>
  </div>

  <div class="profile-row">
    <label>Subject:</label><br>
    <?php echo $teacher['subject'] ?? 'Not Available'; ?>
  </div>

  <div class="profile-row">
    <label>Role:</label><br>
    Teacher
  </div>

  <a class="back" href="dashboard_teacher.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>
