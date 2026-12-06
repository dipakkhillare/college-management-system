<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";

$error = "";

if(isset($_POST['login'])){

    $student_id = mysqli_real_escape_string($conn,$_POST['student_id']);
    $password   = $_POST['password'];

    // Only Approved students allowed
    $query = mysqli_query($conn,"
        SELECT * FROM students 
        WHERE student_id='$student_id'
        AND status='Approved'
    ");

    if(mysqli_num_rows($query) > 0){

        $row = mysqli_fetch_assoc($query);

        // Check password (hashed password support)
        if(!empty($row['password']) && password_verify($password,$row['password'])){

            $_SESSION['student_id'] = $row['id'];
            $_SESSION['student_name'] = $row['name'];
            $_SESSION['role']         = "student";

            header("Location: dashboard_student.php");
            exit;

        } else {
            $error = "Wrong Password!";
        }

    } else {
        $error = "Student Not Found or Not Approved!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#4a7bd0,#3bb78f);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.login-box{
    background:white;
    padding:40px;
    width:360px;
    border-radius:15px;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
    text-align:center;
}
.login-box h2{
    margin-bottom:25px;
    color:#2f6db0;
}
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:8px;
}
button{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}
.login-btn{
    background:#2f6db0;
    color:white;
}
.login-btn:hover{
    background:#1d4e89;
}
.home-btn{
    background:#3bb78f;
    color:white;
}
.home-btn:hover{
    background:#2f8f6b;
}
.error{
    color:red;
    margin-bottom:10px;
}
</style>
</head>
<body>

<div class="login-box">

<h2>🎓 Student Login</h2>

<?php if($error!=""){ ?>
<p class="error"><?= $error ?></p>
<?php } ?>

<form method="POST">
<input type="text" name="student_id" placeholder="Enter Student ID" required>
<input type="password" name="password" placeholder="Enter Password" required>
<button type="submit" name="login" class="login-btn">Login</button>
</form>

<br>

<a href="index.php">
<button class="home-btn">🏠 Go to Home Page</button>
</a>

</div>

</body>
</html>