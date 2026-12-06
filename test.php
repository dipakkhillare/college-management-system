<?php
include 'db.php';

$q = mysqli_query($conn,"SELECT * FROM users");
while($row = mysqli_fetch_assoc($q)){
    echo $row['email']." - ".$row['role']."<br>";
}
?>
