<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>College Gallery</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:linear-gradient(135deg,#1e3c72,#2a5298);
color:white;
}

/* Navbar */

.nav{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 60px;
background:rgba(255,255,255,0.08);
}

.logo{
font-size:22px;
font-weight:700;
}

.nav-links a{
color:white;
text-decoration:none;
margin-left:25px;
}

.nav-links a:hover{
color:#4CAF50;
}

/* Title */

.title{
text-align:center;
margin:40px 0;
font-size:36px;
}

/* Gallery Grid */

.gallery{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
padding:40px 60px;
}

.gallery img{
width:100%;
height:220px;
object-fit:cover;
border-radius:12px;
transition:0.3s;
cursor:pointer;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.gallery img:hover{
transform:scale(1.05);
}

/* Lightbox */

.lightbox{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.9);
justify-content:center;
align-items:center;
}

.lightbox img{
max-width:80%;
max-height:80%;
border-radius:10px;
}

.lightbox:target{
display:flex;
}

</style>
</head>

<body>

<!-- Navbar -->

<div class="nav">
<div class="logo">🎓 College Management</div>

<div class="nav-links">
<a href="index.php">Home</a>
<a href="about.php">About</a>
<a href="courses.php">Courses</a>
<a href="gallery.php">Gallery</a>
<a href="contact.php">Contact</a>
</div>
</div>

<h1 class="title">College Gallery</h1>

<div class="gallery">

<a href="#img1">
<img src="images/college1.jpg">
</a>

<a href="#img2">
<img src="images/college2.jpg">
</a>

<a href="#img3">
<img src="images/college3.jpg">
</a>

<a href="#img4">
<img src="images/college4.jpg">
</a>

<a href="#img5">
<img src="images/event1.jpg">
</a>

<a href="#img6">
<img src="images/event2.jpg">
</a>

</div>

<!-- Lightbox -->

<div id="img1" class="lightbox">
<a href="#"><img src="images/college1.jpg"></a>
</div>

<div id="img2" class="lightbox">
<a href="#"><img src="images/college.jpg"></a>
</div>

<div id="img3" class="lightbox">
<a href="#"><img src="images/logo.jpg"></a>
</div>

<div id="img4" class="lightbox">
<a href="#"><img src="images/college4.jpg"></a>
</div>

<div id="img5" class="lightbox">
<a href="#"><img src="images/event1.jpg"></a>
</div>

<div id="img6" class="lightbox">
<a href="#"><img src="images/event2.jpg"></a>
</div>

</body>
</html>