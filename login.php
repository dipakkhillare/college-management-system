<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Professional Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(-45deg,#1e3c72,#2a5298,#0f2027,#203a43);
    background-size:400% 400%;
    animation:gradientBG 10s ease infinite;
    position:relative;
}

@keyframes gradientBG{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* Home Button */
.home-btn{
    position:absolute;
    top:20px;
    right:30px;
    padding:8px 18px;
    background:linear-gradient(45deg,#00c6ff,#0072ff);
    color:white;
    text-decoration:none;
    border-radius:20px;
    font-size:14px;
    transition:0.3s;
}

.home-btn:hover{
    transform:scale(1.1);
    box-shadow:0 0 10px rgba(0,114,255,0.6);
}

/* Login Box */
.login-box{
    width:350px;
    padding:40px;
    border-radius:15px;
    backdrop-filter:blur(15px);
    background:rgba(255,255,255,0.1);
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
    border:1px solid rgba(255,255,255,0.2);
    color:white;
}

.login-box h2{
    text-align:center;
    margin-bottom:25px;
}

.input-group{
    position:relative;
    margin-bottom:20px;
}

.input-group i{
    position:absolute;
    top:14px;
    left:12px;
    color:#ddd;
}

.input-group input,
.input-group select{
    width:100%;
    padding:12px 40px;
    border:none;
    outline:none;
    border-radius:8px;
    background:rgba(255,255,255,0.2);
    color:white;
}

.input-group input::placeholder{
    color:#eee;
}

.show-pass{
    position:absolute;
    right:12px;
    top:14px;
    cursor:pointer;
    color:#ddd;
}

.login-btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:linear-gradient(45deg,#00c6ff,#0072ff);
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.login-btn:hover{
    transform:scale(1.05);
    box-shadow:0 0 15px rgba(0,114,255,0.6);
}

.options{
    display:flex;
    justify-content:space-between;
    font-size:14px;
    margin-bottom:15px;
}

@media(max-width:500px){
    .login-box{
        width:90%;
    }
}
</style>
</head>

<body>

<!-- Home Button -->
<a href="index.php" class="home-btn">
    <i class="fa fa-home"></i> Home
</a>

<div class="login-box">
    <h2>Login</h2>

    <form action="login_process.php" method="POST">

        <div class="input-group">
            <i class="fa fa-user-tag"></i>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="admin">Admin</option>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
            </select>
        </div>

        <div class="input-group">
            <i class="fa fa-envelope"></i>
            <input type="email" name="email" placeholder="Enter Email" required>
        </div>

        <div class="input-group">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" id="password" placeholder="Enter Password" required>
            <i class="fa fa-eye show-pass" onclick="togglePassword()"></i>
        </div>

        <div class="options">
            <label><input type="checkbox"> Remember me</label>
            <a href="#" style="color:#00c6ff;">Forgot?</a>
        </div>

        <button type="submit" class="login-btn">Login</button>

    </form>
</div>

<script>
function togglePassword(){
    var pass = document.getElementById("password");
    if(pass.type === "password"){
        pass.type = "text";
    }else{
        pass.type = "password";
    }
}
</script>

</body>
</html>