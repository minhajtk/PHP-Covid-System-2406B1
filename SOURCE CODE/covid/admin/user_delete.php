<?php

include('./connection.php');

$id = $_GET['id'];

$sql = "DELETE FROM `user_management` WHERE user_id = '$id'";
$query=mysqli_query($conn,$sql);

if($query){
    header("Location:http://localhost:80/covid/admin/user_display.php");
}

?>