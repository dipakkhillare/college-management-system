<?php
include "db.php";
$res = mysqli_query($conn,"SELECT * FROM results");
?>

<table border="1" width="100%">
<tr>
<th>ID</th><th>Name</th><th>Course</th>
<th>Subject</th><th>Marks</th><th>Grade</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $row['student_id'] ?></td>
<td><?= $row['student_name'] ?></td>
<td><?= $row['course'] ?></td>
<td><?= $row['subject'] ?></td>
<td><?= $row['marks'] ?></td>
<td><?= $row['grade'] ?></td>
</tr>
<?php } ?>
</table>