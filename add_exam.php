<?php
include "db.php";

if(isset($_POST['add_exam'])){
  $course = $_POST['course'];
  $subject = $_POST['subject'];
  $date = $_POST['exam_date'];

  mysqli_query($conn,
    "INSERT INTO exams(course,subject,exam_date)
     VALUES('$course','$subject','$date')"
  );

  echo "<script>alert('Exam Added Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Exam</title>
<style>
body{
  font-family:Arial;
  background:#f4f6fb;
}

.container{
  width:400px;
  margin:60px auto;
  background:#fff;
  padding:30px;
  border-radius:12px;
  box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h2{
  text-align:center;
  margin-bottom:20px;
}

input, select{
  width:100%;
  padding:10px;
  margin:10px 0;
  border:1px solid #ccc;
  border-radius:6px;
}

button{
  width:100%;
  padding:10px;
  background:#2f6db0;
  color:white;
  border:none;
  border-radius:6px;
  font-weight:bold;
  cursor:pointer;
}

button:hover{
  background:#1e4f85;
}

.home-btn{
  display:block;
  text-align:center;
  margin-top:15px;
  text-decoration:none;
  color:#2f6db0;
}
</style>
</head>

<body>
<div class="container">
<h2>Add Exam</h2>

<form method="post">
Course:
<select name="course">
  <option>BCA</option>
  <option>BCS</option>
</select>

Subject:
<input type="text" name="subject" required>

Exam Date:
<input type="date" name="exam_date" required>

<button name="add_exam">Add Exam</button>
</form>

<a href="dashboard_admin.php" class="home-btn">⬅ Back to Dashboard</a>

</div>
</body>
</html>