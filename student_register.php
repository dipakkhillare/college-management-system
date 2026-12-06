<?php
include "db.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$success_msg = "";
$error_msg = "";

if(isset($_POST['register'])){

    $name   = mysqli_real_escape_string($conn,$_POST['name']);
    $email  = mysqli_real_escape_string($conn,$_POST['email']);
    $phone  = mysqli_real_escape_string($conn,$_POST['phone']);
    $gender = $_POST['gender'];
    $caste  = $_POST['caste_category'];
    $course_id = $_POST['course_id'];
    $year   = $_POST['year'];
    $address= mysqli_real_escape_string($conn,$_POST['address']);

    // Check duplicate email
    $check = mysqli_query($conn,"SELECT id FROM students WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $error_msg = "Email already registered!";
    } else {

        // Generate Unique 10 digit Student ID
        do {
            $student_id = rand(1000000000,9999999999);
            $check_id = mysqli_query($conn,"SELECT id FROM students WHERE student_id='$student_id'");
        } while(mysqli_num_rows($check_id) > 0);

        // Insert Student
        mysqli_query($conn,"
        INSERT INTO students
        (student_id,name,email,phone,gender,caste_category,course_id,year,address,status,created_at)
        VALUES
        ('$student_id','$name','$email','$phone','$gender','$caste','$course_id','$year','$address','Pending',NOW())
        ");

        // Send Email
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'yourgmail@gmail.com';
            $mail->Password   = 'your_app_password';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('yourgmail@gmail.com', 'College Management');
            $mail->addAddress($email, $name);

            $mail->isHTML(true);
            $mail->Subject = 'Student Registration Successful';
            $mail->Body    = "
                Hello $name,<br><br>
                Your Student ID is: <b>$student_id</b><br>
                Status: Pending Admin Approval<br><br>
                Thank you.
            ";

            $mail->send();
            $success_msg = "Registration Successful! Student ID sent to email.";
        } catch (Exception $e) {
            $success_msg = "Registration Successful! Student ID: $student_id (Email failed)";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Registration</title>

<style>
body{
font-family:Segoe UI;
background:linear-gradient(135deg,#1e3c72,#2a5298);
margin:0;
}

.box{
width:450px;
margin:50px auto;
background:#fff;
padding:25px;
border-radius:12px;
box-shadow:0 15px 30px rgba(0,0,0,.2);
position:relative;
}

h2{
text-align:center;
color:#2a5298;
margin-bottom:20px;
}

.home-btn{
position:absolute;
top:20px;
right:20px;
background:#28a745;
color:white;
padding:6px 14px;
border-radius:5px;
text-decoration:none;
font-size:14px;
font-weight:bold;
}

.home-btn:hover{
background:#218838;
}

input,select,textarea{
width:100%;
padding:9px;
margin:8px 0;
border:1px solid #ccc;
border-radius:6px;
}

textarea{
resize:none;
height:60px;
}

button{
background:#2a5298;
color:#fff;
padding:10px;
border:none;
width:100%;
border-radius:6px;
font-weight:bold;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#1e3c72;
}

.success{
color:green;
text-align:center;
margin-bottom:10px;
}

.error{
color:red;
text-align:center;
margin-bottom:10px;
}
</style>

</head>
<body>

<div class="box">

<a href="index.php" class="home-btn">🏠 Home</a>

<h2>Student Registration</h2>

<?php if($success_msg!=""){ echo "<div class='success'>$success_msg</div>"; } ?>
<?php if($error_msg!=""){ echo "<div class='error'>$error_msg</div>"; } ?>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="phone" placeholder="Mobile Number" required>

<select name="gender" required>
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
</select>

<select name="caste_category" required>
<option value="">Select Category</option>
<option>General</option>
<option>OBC</option>
<option>SC</option>
<option>ST</option>
</select>

<select name="course_id" required>
<option value="">Select Course</option>
<?php
$courses = mysqli_query($conn,"SELECT * FROM courses");
while($c=mysqli_fetch_assoc($courses)){
echo "<option value='".$c['id']."'>".$c['course_name']."</option>";
}
?>
</select>

<select name="year" required>
<option value="">Select Year</option>
<option>FY</option>
<option>SY</option>
<option>TY</option>
</select>

<textarea name="address" placeholder="Address"></textarea>

<button type="submit" name="register">Register</button>

</form>

</div>

</body>
</html>