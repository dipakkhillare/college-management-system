<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

include "db.php";

/* ================= DASHBOARD DATA ================= */

// Total Students
$total_students = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(id) as total FROM students")
)['total'] ?? 0;

// Total Faculty
$total_faculty = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(id) as total FROM faculty")
)['total'] ?? 0;

// Total Exams
$total_exams = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(id) as total FROM exams")
)['total'] ?? 0;

// Total Fees
$total_fees = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT IFNULL(SUM(amount),0) as total FROM fees")
)['total'] ?? 0;

/* ================= COURSES DATA ================= */

$courses = mysqli_query($conn, "
SELECT c.id, c.course_name, c.duration,
COUNT(s.id) as student_count
FROM courses c
LEFT JOIN students s ON s.course_id = c.id
GROUP BY c.id
ORDER BY c.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{box-sizing:border-box}
body{margin:0;font-family:Segoe UI;background:#f4f6fb}
.wrapper{display:grid;grid-template-columns:250px 1fr;min-height:100vh}

/* SIDEBAR */
.sidebar{
background:linear-gradient(180deg,#1e3c72,#2a5298);
color:#fff;
padding:20px;
}
.sidebar h2{margin:0 0 20px}
.sidebar a{
display:block;
padding:12px;
margin:6px 0;
color:#eaf2ff;
text-decoration:none;
border-radius:8px;
font-weight:600;
transition:0.3s;
}
.sidebar a:hover{
background:rgba(255,255,255,.15);
}

/* DROPDOWN */
.submenu{
display:none;
padding-left:15px;
}
.submenu a{
font-size:14px;
color:#cfd8ff;
}

/* HEADER */
.header{
background:#fff;
padding:15px 25px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 2px 10px rgba(0,0,0,.08);
}

/* MAIN */
.main{padding:25px}

/* CARDS */
.cards{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:18px;
margin-bottom:25px;
}
.card{
color:#fff;
padding:20px;
border-radius:14px;
box-shadow:0 8px 20px rgba(0,0,0,.15);
}
.card h1{margin:0;font-size:30px}
.c1{background:#3bb78f}
.c2{background:#4a7bd0}
.c3{background:#f6b93b}
.c4{background:#ff6b6b}

/* BOX */
.box{
background:#fff;
padding:20px;
border-radius:14px;
box-shadow:0 8px 20px rgba(0,0,0,.08);
}

table{
width:100%;
border-collapse:collapse;
}
th,td{
padding:12px;
border-bottom:1px solid #eee;
}
th{
background:#f2f5ff;
text-align:left;
}

.btn{
padding:5px 10px;
border-radius:4px;
font-size:12px;
color:#fff;
text-decoration:none;
}
.view{background:#4a7bd0}
.edit{background:#3bb78f}

/* RESPONSIVE */
@media(max-width:900px){
.wrapper{grid-template-columns:1fr}
.cards{grid-template-columns:1fr 1fr}
}
@media(max-width:500px){
.cards{grid-template-columns:1fr}
}
</style>
</head>

<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
<h2>College Management</h2>

<a href="#">🏠 Dashboard</a>
<a href="pending_students.php">⏳ Pending Students</a>
<a href="approved_students.php">✅ Approved Students</a>
<a href="rejected_students.php">❌ Rejected Students</a>
<a href="student_view.php">👨‍🎓 Students</a>

<!-- Faculty Dropdown -->
<a href="javascript:void(0);" onclick="toggleMenu()">👩‍🏫 Faculty ▼</a>

<div class="submenu" id="facultyMenu">
<a href="faculty_add.php">➕ Add Faculty</a>
<a href="faculty_view.php">👁 View Faculty</a>
</div>

<a href="exam.php">📄 Exams</a>
<a href="fees_report.php">💰 Fees</a>
<a href="logout.php">🚪 Logout</a>

</div>

<div>

<!-- HEADER -->
<div class="header">
<h2>Admin Dashboard</h2>
<div>
Welcome <?= $_SESSION['admin_name'] ?? 'Admin'; ?>
</div>
</div>

<div class="main">

<!-- SUMMARY CARDS -->
<div class="cards">

<div class="card c1">
<h1><?= $total_students ?></h1>
<p>Total Students</p>
</div>

<div class="card c2">
<h1><?= $total_faculty ?></h1>
<p>Total Faculty</p>
</div>

<div class="card c3">
<h1><?= $total_exams ?></h1>
<p>Total Exams</p>
</div>

<div class="card c4">
<h1>₹ <?= number_format($total_fees) ?></h1>
<p>Fees Collected</p>
</div>

</div>

<!-- COURSES TABLE -->
<div class="box">

<a href="add_course.php"
style="background:#2a5298;color:white;padding:8px 15px;
text-decoration:none;border-radius:5px;margin-bottom:10px;display:inline-block;">
➕ Add Course
</a>

<h3>College Courses</h3>

<table>
<tr>
<th>ID</th>
<th>Course</th>
<th>No. of Students</th>
<th>Duration</th>
<th>Action</th>
</tr>

<?php if($courses && mysqli_num_rows($courses) > 0): ?>
<?php while($row = mysqli_fetch_assoc($courses)): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['course_name'] ?></td>
<td><?= $row['student_count'] ?></td>
<td><?= $row['duration'] ?> Years</td>
<td>
<a href="view_course_students.php?id=<?= $row['id'] ?>" class="btn view">View</a>
<a href="edit_course.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="5" style="text-align:center;">No Courses Found</td>
</tr>
<?php endif; ?>

</table>
</div>

</div>
</div>

</div>

<!-- JS -->
<script>
function toggleMenu() {
    var menu = document.getElementById("facultyMenu");

    if(menu.style.display === "block"){
        menu.style.display = "none";
    } else {
        menu.style.display = "block";
    }
}
</script>

</body>
</html>