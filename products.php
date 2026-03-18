<?php include("includes/header.php"); ?>

<section class="hero" style="height:50vh;">

<div class="hero-content">

<h1>Jewellery Collection</h1>

<p>Find the perfect shine for your celebration</p>

</div>

</section>
<div class="row mb-4">

<div class="col-md-6 mx-auto">

<form method="GET" action="products.php">

<div class="input-group">

<input type="text" name="search" class="form-control" placeholder="Search jewellery...">

<div class="input-group-append">

<button class="gold-btn">Search</button>

</div>

</div>

</form>

</div>

</div>

<div class="container mt-5">

<h2 class="text-center mb-5">Our Jewellery Collection</h2>

<div class="row">
    

<?php

include("db/connection.php");

if(isset($_GET['search'])){

$search = $_GET['search'];

$query = "SELECT * FROM products WHERE name LIKE '%$search%'";

}else{

$query = "SELECT * FROM products";

}
$result=mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result)){

?>

<div class="col-md-4 mb-4">

<div class="card product-card">

<div class="product-img">
<img src="assets/images/<?php echo $row['image']; ?>">
</div>

<div class="card-body text-center">

<h5><?php echo $row['name']; ?></h5>

<p class="price">₹<?php echo $row['price']; ?></p>

<a href="product_details.php?id=<?php echo $row['id']; ?>" class="gold-btn">View Details</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include("includes/footer.php"); ?>