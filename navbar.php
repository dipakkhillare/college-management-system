<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<style>
/* NAVBAR */
.nav{
  display:flex;
  justify-content:space-between;
  align-items:center;
  background:linear-gradient(90deg,#2e4a7f,#2f6db0);
  padding:14px 20px;
  border-radius:10px;
}

/* Brand */
.brand{
  color:#fff;
  font-weight:700;
  font-size:18px;
}

/* Links */
.nav-links a{
  color:#eaf2ff;
  text-decoration:none;
  margin-left:18px;
  font-weight:600;
  padding:6px 10px;
  border-radius:6px;
  position:relative;
  z-index:10;
}

.nav-links a:hover{
  background:rgba(255,255,255,0.15);
}

/* Login Button */
.login-btn{
  background:#4fb3a2;
  padding:8px 14px;
  border-radius:6px;
  color:#fff !important;
}
.login-btn:hover{
  background:#3aa292;
}
</style>

<!-- NAVBAR HTML -->
<div class="nav">
  <div class="brand">College Management</div>

  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="features.php">Features</a>
    <a href="contact.php">Contact</a>

    <?php if(isset($_SESSION['role'])){ ?>
        <a href="logout.php" class="login-btn">Logout</a>
    <?php } else { ?>
        <a href="login.html" class="login-btn">Login</a>
    <?php } ?>
  </div>
</div>
