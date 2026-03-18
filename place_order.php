<?php
session_start();
include("db/connection.php");

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$total = $_POST['total'];

$query = "INSERT INTO orders (customer_name,email,phone,address,total_amount)
VALUES ('$name','$email','$phone','$address','$total')";

$order_id = mysqli_insert_id($conn);

if(isset($_SESSION['cart'])){
foreach($_SESSION['cart'] as $item){

$name = $item['name'];
$price = $item['price'];

mysqli_query($conn,"INSERT INTO order_items(order_id,product_name,price)
VALUES('$order_id','$name','$price')");

}
}

if(mysqli_query($conn,$query)){

// clear cart
unset($_SESSION['cart']);

echo "<script>
alert('Order Placed Successfully!');
window.location='success.php';
</script>";

}else{
echo "Error: " . mysqli_error($conn);
}
?>