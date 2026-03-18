<?php include("includes/header.php"); ?>


<?php
include("db/connection.php");

/* Check if id exists */

if(isset($_GET['id'])){

$id = $_GET['id'];

$query = "SELECT * FROM products WHERE id='$id'";
$result = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($result);

}else{

echo "<h3 style='text-align:center;margin-top:100px;'>Product not found</h3>";
exit();

}
?>
<div class="container mt-5">

<div class="row">

<!-- Product Image -->

<div class="col-md-6">

<div class="product-view">

<img src="assets/images/<?php echo $row['image']; ?>" class="img-fluid product-large">

</div>

</div>

<!-- Product Details -->

<div class="col-md-6">

<h2><?php echo $row['name']; ?></h2>

<h4 class="price mt-3">₹<?php echo $row['price']; ?></h4>

<p class="mt-4">
<?php echo $row['description']; ?>
</p>



<form action="add_to_cart.php" method="post" class="mt-4">

<input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

<div class="d-flex align-items-center gap-3">

<button type="submit" class="gold-btn">
Add to Cart
</button>

<a href="cart.php" class="btn btn-outline-light">
View Cart
</a>

</div>
<div id="stars">
<span data-rate="1">⭐</span>
<span data-rate="2">⭐</span>
<span data-rate="3">⭐</span>
<span data-rate="4">⭐</span>
<span data-rate="5">⭐</span>
</div>

</form>

</div>

</div>

</div>

<!-- Similar Products -->

<div class="container mt-5">

<h3 class="text-center mb-4">Similar Jewellery</h3>

<div class="row">

<?php

$query2="SELECT * FROM products LIMIT 3";
$result2=mysqli_query($conn,$query2);

while($sim=mysqli_fetch_assoc($result2)){

?>

<div class="col-md-4">

<div class="card product-card">

<div class="product-img">

<img src="assets/images/<?php echo $sim['image']; ?>">

</div>

<div class="card-body text-center">

<h6><?php echo $sim['name']; ?></h6>

<p class="price">₹<?php echo $sim['price']; ?></p>

<a href="product_details.php?id=<?php echo $sim['id']; ?>" class="gold-btn">
View
</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include("includes/footer.php"); ?>

<script>
document.querySelectorAll("#stars span").forEach(star => {

star.addEventListener("click", function(){

let rating = this.getAttribute("data-rate");
let product_id = <?php echo $row['id']; ?>;

fetch("rate.php?rating="+rating+"&id="+product_id)
.then(()=>alert("Thanks for rating!"));

});

});
</script>