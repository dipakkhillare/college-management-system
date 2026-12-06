<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: login.html");
    exit;
}
include 'db.php';

$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM faculty WHERE id='$id'");
header("Location: faculty_view.php");
?>
