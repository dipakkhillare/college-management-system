<?php
include "db.php";

if(isset($_POST['save'])){
    $name = $_POST['course_name'];
    $duration = $_POST['duration'];

    mysqli_query($conn,"
    INSERT INTO courses (course_name, duration)
    VALUES('$name','$duration')
    ");

    header("Location: dashboard_admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Course</title>
<style>
body{font-family:Arial;background:#f4f6fb;padding:40px}
form{background:white;padding:20px;width:350px;border-radius:10px}
input{width:100%;padding:8px;margin:10px 0}
button{background:#2a5298;color:white;padding:8px;border:none;width:100%}
</style>
</head>
<body>

<h2>Add Course</h2>

<form method="post">

Course Name:
<input type="text" name="course_name" required>

Course Duration:
<input type="text" name="duration" placeholder="3 Years" required>

<button type="submit" name="save">Save Course</button>

</form>

</body>
</html>