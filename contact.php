<?php include("includes/header.php"); ?>
<?php include("db/connection.php"); ?>
<!DOCTYPE html>
<html>
<head>

<title>AshiGlow</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<link rel="stylesheet" href="assets/css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

</head>

<?php

if(isset($_POST['send']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$message=$_POST['message'];

$query="INSERT INTO contact(name,email,message)
VALUES('$name','$email','$message')";

mysqli_query($conn,$query);
}

?>

<section class="contact-banner">

<h2>Contact AshiGlow</h2>

</section>


<div class="container mt-5">

<div class="row">

<div class="col-md-6 slide-left">

<h4 style="color:#f5d27a;">Send Message</h4>

<form method="POST">

<input type="text" name="name" class="form-control mb-3"
placeholder="Your Name">

<input type="email" name="email" class="form-control mb-3"
placeholder="Email">

<textarea name="message" class="form-control mb-3"
placeholder="Message"></textarea>

<button class="gold-btn" name="send">
Send Message
</button>

</form>

</div>


<div class="col-md-6 slide-right">

<img src="assets/images/contact-jewel.jpg"
class="img-fluid img-hover">

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>