<?php
session_start();
include("db/connection.php");

if(isset($_POST['product_id'])){

$id = $_POST['product_id'];

$query = "SELECT * FROM products WHERE id='$id'";
$result = mysqli_query($conn,$query);
$product = mysqli_fetch_assoc($result);

$item = array(
"name" => $product['name'],
"price" => $product['price'],
"image" => $product['image'],
"qty" => 1
);

$_SESSION['cart'][$id] = $item;

header("Location: cart.php");

}
?>