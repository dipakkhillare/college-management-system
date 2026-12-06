<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: login.html");
    exit;
}

if(isset($_POST['publish'])){

    $student_id = $_POST['student_id'];

    // Student details fetch
    $student_query = mysqli_query($conn,
        "SELECT name,course FROM students WHERE student_id='$student_id'"
    );

    if(mysqli_num_rows($student_query)==0){
        die("Student not found!");
    }

    $student = mysqli_fetch_assoc($student_query);
    $name   = $student['name'];
    $course = $student['course'];

    // Loop through subjects
    foreach($_POST['subject'] as $key => $subject){

        $marks = $_POST['marks'][$key];

        if($marks >= 75)      $grade="A";
        elseif($marks >= 60)  $grade="B";
        elseif($marks >= 40)  $grade="C";
        else                  $grade="F";

        mysqli_query($conn,
            "INSERT INTO results
            (student_id,student_name,course,subject,marks,grade)
            VALUES('$student_id','$name','$course','$subject','$marks','$grade')"
        );
    }

    echo "<script>alert('✅ Result Published Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Publish Result</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
  margin:0;
  font-family:"Segoe UI",Arial;
  background:linear-gradient(135deg,#1e3c72,#2a5298);
  padding:30px;
}

.container{
  max-width:600px;
  margin:auto;
  background:#fff;
  padding:35px;
  border-radius:18px;
  box-shadow:0 20px 40px rgba(0,0,0,0.25);
}

h2{
  text-align:center;
  color:#1e3c72;
  margin-bottom:25px;
}

label{
  font-weight:600;
  display:block;
  margin-top:15px;
  margin-bottom:6px;
}

select, input{
  width:100%;
  padding:10px;
  border:1px solid #ccc;
  border-radius:8px;
  font-size:14px;
}

.subject-row{
  display:grid;
  grid-template-columns:1fr 120px;
  gap:10px;
  margin-top:10px;
}

button{
  width:100%;
  margin-top:20px;
  padding:12px;
  background:linear-gradient(90deg,#1e3c72,#2a5298);
  color:#fff;
  border:none;
  border-radius:10px;
  font-weight:700;
  cursor:pointer;
  transition:0.3s;
}

button:hover{
  transform:translateY(-2px);
  box-shadow:0 10px 20px rgba(0,0,0,0.2);
}

.add-btn{
  background:#3bb78f;
  margin-top:10px;
}

.back{
  text-align:center;
  margin-top:15px;
}

.back a{
  text-decoration:none;
  color:#2a5298;
  font-weight:600;
}
</style>
</head>

<body>

<div class="container">
<h2>📝 Publish Result</h2>

<form method="post">

<label>Student ID</label>
<select name="student_id" required>
<option value="">Select Student</option>
<?php
$students = mysqli_query($conn,"SELECT student_id,name FROM students");
while($s=mysqli_fetch_assoc($students)){
?>
<option value="<?= $s['student_id'] ?>">
<?= $s['student_id'] ?> - <?= $s['name'] ?>
</option>
<?php } ?>
</select>

<div id="subjects-container">

<label>Subjects & Marks</label>

<div class="subject-row">
<input type="text" name="subject[]" placeholder="Subject Name" required>
<input type="number" name="marks[]" placeholder="Marks" min="0" max="100" required>
</div>

</div>

<button type="button" class="add-btn" onclick="addSubject()">➕ Add More Subject</button>

<button type="submit" name="publish">🚀 Publish Result</button>

</form>

<div class="back">
<a href="dashboard_admin.php">⬅ Back to Dashboard</a>
</div>

</div>

<script>
function addSubject(){
    var container = document.getElementById("subjects-container");

    var row = document.createElement("div");
    row.className = "subject-row";

    row.innerHTML = `
        <input type="text" name="subject[]" placeholder="Subject Name" required>
        <input type="number" name="marks[]" placeholder="Marks" min="0" max="100" required>
    `;

    container.appendChild(row);
}
</script>

</body>
</html>