<?php

include('./connection.php');

$id = $_GET['id'];

$sql = "UPDATE `appointment` SET `status`='vaccinated' WHERE appointment_id= '$id'";
$query=mysqli_query($conn,$sql);

if($query){
    header("Location:http://localhost:80/covid/admin/appointment_display.php");
}

?>