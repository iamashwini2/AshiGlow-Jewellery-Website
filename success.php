<?php include("includes/header.php"); ?>

<div class="container text-center" style="margin-top:100px;">

<h1 class="success-text">🎉 Order Placed Successfully!</h1>

<p class="mt-3">Your jewellery is on its way 💎</p>

<a href="index.php" class="gold-btn mt-4">Continue Shopping</a>

</div>

<style>

.success-text{
color:#f5d27a;
animation: pop 1s ease;
}

@keyframes pop{
0%{transform:scale(0.5);opacity:0;}
100%{transform:scale(1);opacity:1;}
}

</style>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<script>
confetti({
particleCount: 150,
spread: 100,
origin: { y: 0.6 }
});
</script>
<?php include("includes/footer.php"); ?>