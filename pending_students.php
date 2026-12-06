<?php
include "db.php";

/* APPROVE STUDENT */
if(isset($_POST['approve'])){
    $id = $_POST['student_id'];
    mysqli_query($conn,"UPDATE students SET status='Approved' WHERE id='$id'");
}

/* REJECT STUDENT */
if(isset($_POST['reject'])){
    $id = $_POST['student_id'];
    mysqli_query($conn,"UPDATE students SET status='Rejected' WHERE id='$id'");
}

/* FETCH PENDING STUDENTS */
$result = mysqli_query($conn,"SELECT * FROM students WHERE status='Pending'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Pending Student Approvals</title>

<style>

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th{
background:#355C9B;
color:white;
padding:12px;
}

td{
padding:10px;
text-align:center;
}

.approve{
background:#28a745;
color:white;
border:none;
padding:6px 12px;
border-radius:5px;
cursor:pointer;
}

.reject{
background:#dc3545;
color:white;
border:none;
padding:6px 12px;
border-radius:5px;
cursor:pointer;
}

</style>
</head>

<body>

<h2>⏳ Pending Student Approvals</h2>

<table border="1">

<tr>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Year</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['year']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>

<form method="POST">

<input type="hidden" name="student_id" value="<?php echo $row['id']; ?>">

<button class="approve" name="approve">Approve</button>

<button class="reject" name="reject">Reject</button>

</form>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>