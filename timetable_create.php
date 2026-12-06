<?php
include "db.php";

if(isset($_POST['save'])){
$course = $_POST['course'];
$subject = $_POST['subject'];
$date = $_POST['exam_date'];
$time = $_POST['exam_time'];

mysqli_query($conn,"
INSERT INTO exam_timetable (course,subject,exam_date,exam_time)
VALUES ('$course','$subject','$date','$time')
");

echo "<script>alert('Time Table Created');</script>";
}
?>

<h2>Create Exam Time Table</h2>

<form method="POST">

<select name="course" required>
<option value="">Select Course</option>
<?php
$courses = mysqli_query($conn,"SELECT DISTINCT course_name FROM courses");
while($c=mysqli_fetch_assoc($courses)){
echo "<option>".$c['course_name']."</option>";
}
?>
</select>

<input type="text" name="subject" placeholder="Subject" required>
<input type="date" name="exam_date" required>
<input type="time" name="exam_time" required>

<button type="submit" name="save">Create</button>

</form>