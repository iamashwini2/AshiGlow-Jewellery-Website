<?php
session_start();
include("includes/header.php");

$total = 0;
?>

<div class="container mt-5">

<h2 class="text-center mb-4">Your Cart</h2>

<table class="table table-dark">

<tr>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>
</tr>

<?php

if(isset($_SESSION['cart'])){

foreach($_SESSION['cart'] as $id => $item){

$item_total = $item['price'] * $item['qty'];
$total += $item_total;

?>

<tr>

<td>
<img src="assets/images/<?php echo $item['image']; ?>" width="80">
</td>

<td><?php echo $item['name']; ?></td>

<td>₹<?php echo $item['price']; ?></td>

<td>

<a href="update_cart.php?id=<?php echo $id; ?>&action=decrease" class="btn btn-sm btn-warning">-</a>

<?php echo $item['qty']; ?>

<a href="update_cart.php?id=<?php echo $id; ?>&action=increase" class="btn btn-sm btn-success">+</a>

</td>

<td>₹<?php echo $item_total; ?></td>

<td>
<a href="remove_from_cart.php?id=<?php echo $id; ?>" class="btn btn-danger btn-sm">
Remove
</a>
</td>

<td><a href="checkout.php" class="gold-btn">Proceed to Checkout</a></td>

</tr>

<?php
}
}
?>


</table>

<h4 class="text-right">Total: ₹<?php echo $total; ?></h4>

</div>


<?php include("includes/footer.php"); ?>