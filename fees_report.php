<?php
include "db.php";

$result = mysqli_query($conn, "
    SELECT f.id, s.name, f.amount, f.payment_date
    FROM fees f
    LEFT JOIN students s ON f.student_id = s.id
    ORDER BY f.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Fees Report</title>
<style>
body{font-family:Arial;background:#f4f6fb;padding:20px}
table{width:100%;border-collapse:collapse;background:#fff}
th,td{padding:10px;border:1px solid #ddd;text-align:center}
th{background:#2a5298;color:#fff}
.btn{
    padding:5px 10px;
    color:white;
    text-decoration:none;
    border-radius:4px;
    font-size:12px;
}
.edit{background:#f6b93b}
.delete{background:#ff6b6b}
</style>
</head>
<body>
<a href="dashboard_admin.php" 
style="
display:inline-block;
margin-bottom:15px;
background:#2a5298;
color:white;
padding:8px 15px;
text-decoration:none;
border-radius:5px;
font-weight:bold;">
🏠 Home
</a>

<h2>Fees Report</h2>

<table>
<tr>
<th>ID</th>
<th>Student Name</th>
<th>Amount</th>
<th>Payment Date</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name'] ?? '-'; ?></td>
<td>₹ <?php echo number_format($row['amount']); ?></td>
<td><?php echo $row['payment_date']; ?></td>
<td>
<a class="btn edit" href="edit_fee.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="btn delete" href="delete_fee.php?id=<?php echo $row['id']; ?>" 
onclick="return confirm('Are you sure you want to delete this record?')">
Delete
</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>