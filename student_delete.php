<?php
include "db.php";

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    mysqli_query($conn, "DELETE FROM students WHERE id = $id");
}

header("Location: student_view.php");
exit();
?>