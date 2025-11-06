<?php

include('./connection.php');

$id = $_GET['id'];

$sql = "DELETE FROM `hospital` WHERE h_id = '$id'";
$query=mysqli_query($conn,$sql);

if($query){
    header("Location:http://localhost:80/covid/admin/doctor_display.php");
}

?>