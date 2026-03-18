<?php include("includes/header.php"); ?>
<?php include("db/connection.php"); ?>

<!-- GOLD PARTICLE BACKGROUND -->
<div id="particles-js"></div>

<!DOCTYPE html>
<html>
<head>

<title>AshiGlow</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<link rel="stylesheet" href="assets/css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

</head>


<!-- HERO SECTION -->

<section class="hero">

<video autoplay muted loop class="hero-video">
<source src="assets/videos/jewelry.mp4" type="video/mp4">
</video>

<div class="hero-content">

<h1>AshiGlow</h1>
<p>Glow for every celebration</p>

<a href="products.php" class="gold-btn">Explore Jewellery</a>

</div>

</section>

<!-- FLOATING SPARKLES -->

<div class="sparkle s1"></div>
<div class="sparkle s2"></div>
<div class="sparkle s3"></div>

<!-- TRENDING PRODUCTS -->

<div class="container mt-5">

<h2 class="text-center mb-5" style="color:#f5d27a;">
Trending Jewellery
</h2>

<div id="productCarousel" class="carousel slide" data-ride="carousel">

<div class="carousel-inner">

<?php
$i=0;
$query="SELECT * FROM products LIMIT 6";
$result=mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result)){

$active = ($i==0) ? "active" : "";
?>

<div class="carousel-item <?php echo $active; ?>">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card product-card text-center">

<div class="product-img">

<img src="assets/images/<?php echo $row['image']; ?>">

</div>

<div class="card-body">

<h5><?php echo $row['name']; ?></h5>

<p class="price">₹<?php echo $row['price']; ?></p>

<button class="gold-btn addCart">Add to Cart</button>

</div>

</div>

</div>

</div>

</div>

<?php $i++; } ?>

</div>

<a class="carousel-control-prev" href="#productCarousel" role="button" data-slide="prev">
<span class="carousel-control-prev-icon"></span>
</a>

<a class="carousel-control-next" href="#productCarousel" role="button" data-slide="next">
<span class="carousel-control-next-icon"></span>
</a>

</div>

</div>

<!-- SCRIPTS -->

<script src="https://cdn.jsdelivr.net/npm/tsparticles@2/tsparticles.bundle.min.js"></script>

<script>

tsParticles.load("particles-js",{
particles:{
number:{value:40},
color:{value:"#d4af37"},
shape:{type:"circle"},
opacity:{value:0.6},
size:{value:3},
move:{enable:true,speed:1}
}
});

document.querySelectorAll(".addCart").forEach(button=>{
button.addEventListener("click",function(){

this.innerHTML="Added ✓";
this.style.background="#4CAF50";

});
});

</script>

<?php include("includes/footer.php"); ?>