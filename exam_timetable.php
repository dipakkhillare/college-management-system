<?php
include "db.php";
$result = mysqli_query($conn,"SELECT * FROM exams ORDER BY exam_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam Timetable</title>
<style>
body{font-family:Arial;background:#f4f6fb}
.container{
  width:80%;
  margin:40px auto;
  background:#fff;
  padding:25px;
  border-radius:12px;
  box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

h2{text-align:center}

table{
  width:100%;
  border-collapse:collapse;
  margin-top:20px;
}

th,td{
  padding:12px;
  text-align:center;
  border-bottom:1px solid #ddd;
}

th{
  background:#2f6db0;
  color:white;
}

.home-btn{
  display:inline-block;
  margin-top:15px;
  text-decoration:none;
  background:#2f6db0;
  color:white;
  padding:8px 15px;
  border-radius:6px;
}
</style>
</head>

<body>
<div class="container">
<h2>Exam Time Table</h2>

<table>
<tr>
<th>ID</th>
<th>Course</th>
<th>Subject</th>
<th>Exam Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['course'] ?></td>
<td><?= $row['subject'] ?></td>
<td><?= $row['exam_date'] ?></td>
</tr>
<?php } ?>

</table>

<a href="dashboard_admin.php" class="home-btn">⬅ Back to Dashboard</a>

</div>
</body>
</html>