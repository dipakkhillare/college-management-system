<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Our Courses</title>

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
color:#fff;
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
font-weight:500;
}

.nav-links a:hover{
color:#4CAF50;
}

/* Page Title */

.title{
text-align:center;
margin:50px 0;
font-size:36px;
}

/* Courses Grid */

.courses{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
padding:40px 60px;
}

.course-card{
background:white;
color:#333;
padding:25px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
transition:0.3s;
}

.course-card:hover{
transform:translateY(-8px);
}

.course-card h3{
color:#2a5298;
margin-bottom:10px;
}

.course-card p{
font-size:14px;
margin-bottom:15px;
}

.course-card ul{
font-size:14px;
margin-bottom:15px;
}

.apply-btn{
display:inline-block;
padding:10px 18px;
background:linear-gradient(45deg,#4CAF50,#2ecc71);
color:white;
text-decoration:none;
border-radius:25px;
font-size:14px;
}

.apply-btn:hover{
opacity:0.9;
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

<h1 class="title">Our Courses</h1>

<div class="courses">

<!-- BCA -->

<div class="course-card">
<h3>BCA</h3>

<p>Bachelor of Computer Applications</p>

<ul>
<li>Duration: 3 Years</li>
<li>Eligibility: 12th Pass & MHT CET BCA Pass</li>
<li>Subjects: Programming, DBMS, Web Development</li>
<li>Career: Software Developer, IT Jobs</li>
</ul>

<a href="apply_course.php" class="apply-btn">Apply Now</a>
</div>

<!-- BCS -->

<div class="course-card">
<h3>BCS</h3>

<p>Bachelor of Computer Science</p>

<ul>
<li>Duration: 3 Years</li>
<li>Eligibility: 12th Pass With Science</li>
<li>Subjects: Marketing, Finance, HR, Php, C Language, Paython</li>
<li>Career: Business Manager, IT , Coder</li>
</ul>

<a href="apply_course.php" class="apply-btn">Apply Now</a>
</div>

<!-- BSc -->

<div class="course-card">
<h3>BSc</h3>

<p>Bachelor of Science</p>

<ul>
<li>Duration: 3 Years</li>
<li>Eligibility: 12th Science</li>
<li>Subjects: Physics, Chemistry, Mathematics</li>
<li>Career: Scientist, Research</li>
</ul>

<a href="apply_course.php" class="apply-btn">Apply Now</a>
</div>

<!-- BA -->

<div class="course-card">
<h3>BA</h3>

<p>Bachelor of Arts</p>

<ul>
<li>Duration: 3 Years</li>
<li>Eligibility: 12th Pass</li>
<li>Subjects: History, Political Science</li>
<li>Career: Government Jobs, Teaching</li>
</ul>

<a href="apply_course.php" class="apply-btn">Apply Now</a>
</div>

</div>

</body>
</html>