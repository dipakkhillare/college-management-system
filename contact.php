<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Contact Us</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{margin:0;font-family:Segoe UI;background:#f4f6fb}
.box{max-width:700px;margin:40px auto;background:#fff;
padding:30px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,.1)}
h1{color:#2e4a7f}
input,textarea{
width:100%;padding:10px;margin:8px 0;
border-radius:6px;border:1px solid #ccc}
button{
background:#2e4a7f;color:#fff;
border:none;padding:10px 16px;border-radius:6px}
a{color:#2e4a7f;text-decoration:none;font-weight:600}
</style>
</head>
<body>

<div class="box">
<h1>Contact Us</h1>

<form>
<input type="text" placeholder="Your Name" required>
<input type="email" placeholder="Your Email" required>
<textarea rows="4" placeholder="Your Message"></textarea>
<button type="submit">Send Message</button>
</form>

<p><br>
<b>College Management System</b><br>
BCA Final Year Project (2025–26)
</p>

<p><a href="index.php">⬅ Back to Home</a></p>
</div>

</body>
</html>
