<?php 
include('config.php');
$ID = $_GET['id'];
mysqli_query($con,"DELETE FROM prodd WHERE id=$ID");
header('location:products.php')

?>