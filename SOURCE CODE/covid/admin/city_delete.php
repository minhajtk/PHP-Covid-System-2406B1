<?php

include('./connection.php');

$id = $_GET['id'];

$sdql = "DELETE FROM `city` WHERE city_id = '$id'";
$query=mysqli_query($conn,$sdql);

if($query){
    header("Location:http://localhost:80/covid/admin/city_display.php");
}

?>