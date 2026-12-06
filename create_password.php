<?php
include "db.php";

$name = "";
$showForm = false;

if(isset($_POST['check_id'])){

    $student_id = mysqli_real_escape_string($conn,$_POST['student_id']);

    $check = mysqli_query($conn,"
    SELECT id,name FROM students 
    WHERE student_id='$student_id' AND status='Approved'
    ");

    if(mysqli_num_rows($check)>0){
        $row = mysqli_fetch_assoc($check);
        $name = $row['name'];
        $showForm = true;
    } else {
        $error = "Invalid Student ID or Not Approved!";
    }
}

if(isset($_POST['create_pass'])){

    $student_id = $_POST['student_id'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if($password != $confirm){
        $error = "Passwords do not match!";
        $showForm = true;
        $name = $_POST['name'];
    } else {

        $hashed = password_hash($password,PASSWORD_DEFAULT);

        mysqli_query($conn,"
        UPDATE students 
        SET password='$hashed'
        WHERE student_id='$student_id'
        ");

        $success = "Password Created Successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Password</title>
<style>
body{font-family:Segoe UI;background:#f4f6fb}
.box{
width:400px;
margin:80px auto;
background:#fff;
padding:25px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,.1);
}
input{
width:100%;
padding:10px;
margin-top:10px;
border-radius:6px;
border:1px solid #ddd;
}
button{
width:100%;
padding:10px;
margin-top:10px;
background:#2a5298;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}
.error{color:red;}
.success{color:green;}
</style>
</head>
<body>

<div class="box">

<h3>Create Your Password</h3>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

<?php if(!$showForm && !isset($success)){ ?>

<form method="post">
<input type="text" name="student_id" placeholder="Enter Student ID" required>
<button name="check_id">Check ID</button>
</form>

<?php } ?>

<?php if($showForm){ ?>

<h4>Welcome: <?= $name ?></h4>

<form method="post">
<input type="hidden" name="student_id" value="<?= $student_id ?>">
<input type="hidden" name="name" value="<?= $name ?>">
<input type="password" name="password" placeholder="Enter Password" required>
<input type="password" name="confirm" placeholder="Confirm Password" required>
<button name="create_pass">Create Password</button>
</form>

<?php } ?>

</div>

</body>
</html>