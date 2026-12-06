<?php
session_start();
include "db.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: login.html");
    exit;
}

$data = mysqli_query($conn,"
SELECT s.*, c.course_name
FROM students s
LEFT JOIN courses c ON s.course_id=c.id
WHERE s.status='Rejected'
ORDER BY s.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Rejected Students</title>
<style>
body{font-family:Segoe UI;background:#f4f6fb}
.box{
width:95%;
margin:40px auto;
background:#fff;
padding:20px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,.1);
}
table{width:100%;border-collapse:collapse;}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:center;}
th{background:#dc3545;color:white;}
.badge{
padding:5px 10px;
border-radius:20px;
color:white;
font-size:12px;
background:#dc3545;
}
.reason{
font-size:12px;
color:#666;
}
</style>
</head>
<body>

<div class="box">
<h2>❌ Rejected Students</h2>

<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Year</th>
<th>Reason</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['course_name'] ?></td>
<td><?= $row['year'] ?></td>
<td class="reason"><?= $row['reject_reason'] ?></td>
<td><span class="badge">Rejected</span></td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>