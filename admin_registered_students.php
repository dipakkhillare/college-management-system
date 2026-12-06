<?php
session_start();
include "db.php";

// Admin check (optional but recommended)
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: login.html");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM students ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Registered Students</title>
<style>
body{
  font-family:Segoe UI;
  background:#f4f6fb;
}
.container{
  width:95%;
  margin:40px auto;
  background:#fff;
  padding:25px;
  border-radius:14px;
  box-shadow:0 10px 25px rgba(0,0,0,.1);
}
h2{
  text-align:center;
  color:#2f6db0;
}
table{
  width:100%;
  border-collapse:collapse;
  margin-top:20px;
}
th,td{
  padding:10px;
  border-bottom:1px solid #ddd;
  text-align:center;
  font-size:14px;
}
th{
  background:#2f6db0;
  color:white;
}
.status-active{
  color:green;
  font-weight:bold;
}
.back-btn{
  display:inline-block;
  margin-top:20px;
  padding:8px 15px;
  background:#2f6db0;
  color:white;
  text-decoration:none;
  border-radius:6px;
}
</style>
</head>

<body>

<div class="container">
<h2>All Registered Students</h2>

<table>
<tr>
<th>#</th>
<th>Student ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Status</th>
<th>Registered On</th>
</tr>

<?php 
$no=1;
while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['student_id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['course'] ?></td>
<td class="status-active"><?= $row['status'] ?></td>
<td><?= $row['created_at'] ?></td>
</tr>
<?php } ?>

</table>

<a href="dashboard_admin.php" class="back-btn">⬅ Back to Dashboard</a>

</div>

</body>
</html>