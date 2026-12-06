<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM courses WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = $_POST['course_name'];
    $duration = $_POST['duration'];

    mysqli_query($conn,"
    UPDATE courses 
    SET course_name='$name', duration='$duration'
    WHERE id=$id
    ");

    header("Location: dashboard_admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Course</title>
<style>
body{font-family:Arial;padding:40px;background:#f4f6fb}
form{background:white;padding:20px;width:350px;border-radius:10px}
input{width:100%;padding:8px;margin:10px 0}
button{background:#2a5298;color:white;padding:8px;border:none;width:100%}
</style>
</head>
<body>

<h2>Edit Course</h2>

<form method="post">
Course Name:
<input type="text" name="course_name"
value="<?php echo $row['course_name']; ?>" required>

Course Duration:
<input type="text" name="duration"
value="<?php echo $row['duration']; ?>" required>

<button name="update">Update Course</button>
</form>

</body>
</html>