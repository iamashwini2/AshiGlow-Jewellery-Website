<?php
session_start();
include("includes/header.php");
include("db/connection.php");

$total = 0;

if(isset($_SESSION['cart'])){
foreach($_SESSION['cart'] as $item){
$total += $item['price'];
}
}
?>

<div class="container mt-5">

<h2 class="text-center mb-4">Checkout</h2>

<div class="row">

<!-- Billing Form -->
<div class="col-md-6">

<form action="place_order.php" method="post">

<input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="text" name="phone" class="form-control mb-3" placeholder="Phone" required>

<textarea name="address" class="form-control mb-3" placeholder="Address" required></textarea>

<input type="hidden" name="total" value="<?php echo $total; ?>">

<button type="submit" class="gold-btn w-100">Place Order</button>

</form>

</div>

<!-- Order Summary -->
<div class="col-md-6">

<div class="card p-4" style="background:#0f2a50;">
<h4>Your Order</h4>
<hr>

<?php
if(isset($_SESSION['cart'])){
foreach($_SESSION['cart'] as $item){
echo "<p>{$item['name']} - ₹{$item['price']}</p>";
}
}
?>

<hr>
<h5>Total: ₹<?php echo $total; ?></h5>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>