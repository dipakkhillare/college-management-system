<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: login.php");
    exit;
}

include "db.php";

$data = mysqli_query($conn,"SELECT * FROM faculty ORDER BY id DESC");

if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    mysqli_query($conn,"DELETE FROM faculty WHERE id='$id'");
    header("Location: faculty_view.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Faculty List</title>
<style>
body{font-family:Segoe UI;background:#f4f6fb;margin:0}
.container{
width:95%;
margin:30px auto;
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,.1);
}

h2{color:#2a5298}

.add-btn{
background:#2a5298;
color:white;
padding:8px 15px;
border-radius:6px;
text-decoration:none;
}

table{
width:100%;
margin-top:20px;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid #eee;
text-align:center;
}

th{
background:#2a5298;
color:white;
}

.delete{
background:#ff4d4d;
color:white;
padding:5px 10px;
border-radius:5px;
text-decoration:none;
}

.delete:hover{background:#cc0000}

.back{
display:inline-block;
margin-top:15px;
color:#2a5298;
text-decoration:none;
}
</style>
</head>
<body>

<div class="container">

<h2>Faculty List</h2>

<a href="faculty_add.php" class="add-btn">➕ Add Faculty</a>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Department</th>
<th>Course</th>
<th>Action</th>
</tr>

<?php if(mysqli_num_rows($data)>0){
while($row=mysqli_fetch_assoc($data)){ ?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['role'] ?></td>
<td><?= $row['course'] ?></td>
<td>
<a class="delete"
href="faculty_view.php?delete=<?= $row['id'] ?>"
onclick="return confirm('Delete Faculty?')">
Delete
</a>
</td>
</tr>

<?php }}else{ ?>
<tr><td colspan="6">No Faculty Found</td></tr>
<?php } ?>

</table>

<a href="dashboard_admin.php" class="back">⬅ Back to Dashboard</a>

</div>
</body>
</html>