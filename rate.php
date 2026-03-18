<?php
include("db/connection.php");

$id=$_GET['id'];
$rating=$_GET['rating'];

mysqli_query($conn,"INSERT INTO ratings(product_id,rating)
VALUES('$id','$rating')");
?>