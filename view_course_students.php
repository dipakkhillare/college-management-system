<?php
include "db.php";

$course_id = $_GET['id'];

$result = mysqli_query($conn,"
SELECT * FROM students WHERE course_id=$course_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Course Students</title>
</head>
<body style="font-family:Arial;padding:40px;">

<h2>Students in Course</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Year</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['year'] ?? '-'; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>