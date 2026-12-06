<?php
include "db.php";

$id = $_GET['id'];

// Record fetch
$result = mysqli_query($conn, "SELECT * FROM fees WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $amount = $_POST['amount'];
    $date = $_POST['payment_date'];

    mysqli_query($conn, "
        UPDATE fees 
        SET amount='$amount', payment_date='$date'
        WHERE id=$id
    ");

    header("Location: fees_report.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Fee</title>
<style>
body{font-family:Arial;background:#f4f6fb;padding:40px}
form{background:white;padding:20px;width:300px;border-radius:10px}
input{width:100%;padding:8px;margin:10px 0}
button{background:#2a5298;color:white;padding:8px;border:none;width:100%}
</style>
</head>
<body>

<h2>Edit Fee</h2>

<form method="post">
<label>Amount</label>
<input type="number" name="amount" value="<?php echo $row['amount']; ?>" required>

<label>Payment Date</label>
<input type="date" name="payment_date" value="<?php echo $row['payment_date']; ?>" required>

<button type="submit" name="update">Update</button>
</form>

</body>
</html>