<?php
session_start();
include "db.php";

if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit;
}

$message = "";

/* ================= BACK BUTTON ================= */
if($_SESSION['role']=="admin"){
    $back = "dashboard_admin.php";
}
elseif($_SESSION['role']=="student"){
    $back = "dashboard_student.php";
}
elseif($_SESSION['role']=="teacher"){
    $back = "dashboard_teacher.php";
}

/* ================= ADMIN CREATE ================= */
if($_SESSION['role']=="admin" && isset($_POST['create'])){
    $course = $_POST['course'];
    $subject = $_POST['subject'];
    $date = $_POST['exam_date'];
    $time = $_POST['exam_time'];

    mysqli_query($conn,"
    INSERT INTO exam_timetable (course,subject,exam_date,exam_time)
    VALUES ('$course','$subject','$date','$time')
    ");

    $message = "Time Table Created Successfully!";
}

/* ================= ADMIN DELETE ================= */
if($_SESSION['role']=="admin" && isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM exam_timetable WHERE id='$id'");
    header("Location: exam.php");
}

/* ================= FETCH DATA ================= */

if($_SESSION['role']=="student"){

    $student_id = $_SESSION['student_id'];

    $student = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT course FROM students WHERE id='$student_id'"));

    $student_course = $student['course'];

    $timetable = mysqli_query($conn,"
    SELECT * FROM exam_timetable
    WHERE course='$student_course'
    ORDER BY exam_date ASC
    ");

}else{

    // ADMIN FILTER
    if(isset($_GET['course'])){
        $selected_course = $_GET['course'];
        $timetable = mysqli_query($conn,"
        SELECT * FROM exam_timetable
        WHERE course='$selected_course'
        ORDER BY exam_date ASC
        ");
    }else{
        $timetable = mysqli_query($conn,"
        SELECT * FROM exam_timetable
        ORDER BY exam_date ASC
        ");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam Time Table</title>
<style>
body{font-family:Segoe UI;background:#f4f6fb;margin:0}
.container{
width:95%;
margin:25px auto;
background:#fff;
padding:25px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}
h2{color:#2a5298}
input,select{
padding:8px;
margin:5px;
border-radius:5px;
border:1px solid #ccc;
}
button{
padding:8px 15px;
background:#2a5298;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}
button:hover{background:#1e3c72}
table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}
th,td{
padding:10px;
border-bottom:1px solid #ddd;
text-align:center;
}
th{background:#2a5298;color:white}
.success{color:green;margin-bottom:10px}
.delete-btn{color:red;text-decoration:none;font-weight:bold;}
.back{
float:right;
text-decoration:none;
background:#28a745;
color:white;
padding:6px 12px;
border-radius:5px;
}
</style>
</head>

<body>
<div class="container">

<a href="<?php echo $back; ?>" class="back">⬅ Back</a>

<h2>Exam Time Table</h2>

<?php if($message!=""){ echo "<div class='success'>$message</div>"; } ?>

<?php if($_SESSION['role']=="admin"){ ?>

<!-- ================= COURSE FILTER ================= -->
<form method="GET">
<select name="course" required>
<option value="">Select Course</option>
<?php
$courses = mysqli_query($conn,"SELECT DISTINCT course FROM exam_timetable");
while($c=mysqli_fetch_assoc($courses)){
echo "<option value='".$c['course']."'>".$c['course']."</option>";
}
?>
</select>
<button type="submit">Filter</button>
</form>

<hr>

<!-- ================= CREATE FORM ================= -->
<h3>Create Time Table</h3>

<form method="POST">
<input type="text" name="course" placeholder="Course (BCA/BA/BSc)" required>
<input type="text" name="subject" placeholder="Subject" required>
<input type="date" name="exam_date" required>
<input type="time" name="exam_time" required>
<button type="submit" name="create">Create</button>
</form>

<hr>

<?php } ?>

<!-- ================= TABLE ================= -->

<table>
<tr>
<th>Course</th>
<th>Subject</th>
<th>Date</th>
<th>Time</th>
<?php if($_SESSION['role']=="admin"){ ?>
<th>Action</th>
<?php } ?>
</tr>

<?php
if(mysqli_num_rows($timetable) > 0){
while($row=mysqli_fetch_assoc($timetable)){
echo "<tr>
<td>".$row['course']."</td>
<td>".$row['subject']."</td>
<td>".$row['exam_date']."</td>
<td>".$row['exam_time']."</td>";

if($_SESSION['role']=="admin"){
echo "<td><a class='delete-btn' href='exam.php?delete=".$row['id']."' onclick=\"return confirm('Delete?')\">Delete</a></td>";
}

echo "</tr>";
}
}else{
echo "<tr><td colspan='5'>No Time Table Available</td></tr>";
}
?>

</table>

</div>
</body>
</html>