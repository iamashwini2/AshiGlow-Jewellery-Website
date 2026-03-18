<?php
include("db/connection.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>AshiGlow Register</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
margin:0;
font-family:'Poppins',sans-serif;
height:100vh;
background:linear-gradient(135deg,#0b1f3a,#08152b);
display:flex;
justify-content:center;
align-items:center;
overflow:hidden;
}

/* Glow background */

body::before{
content:"";
position:absolute;
width:600px;
height:600px;
background:radial-gradient(circle,#d4af37,transparent);
bottom:-100px;
right:-100px;
opacity:0.2;
animation:moveGlow 8s infinite alternate;
}

@keyframes moveGlow{
from{transform:translate(0,0);}
to{transform:translate(-100px,-100px);}
}

/* Glass box */

.register-box{
position:relative;
background:rgba(255,255,255,0.05);
backdrop-filter:blur(15px);
border-radius:20px;
padding:40px;
width:350px;
text-align:center;
box-shadow:0 0 30px rgba(212,175,55,0.3);
animation:fadeIn 1s ease;
}

/* Logo */

.logo{
width:80px;
margin-bottom:15px;
animation:float 3s ease-in-out infinite;
}

/* Animations */

@keyframes float{
0%,100%{transform:translateY(0);}
50%{transform:translateY(-10px);}
}

@keyframes fadeIn{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

/* Heading */

.register-box h2{
color:#f5d27a;
margin-bottom:20px;
}

/* Inputs */

.form-control{
background:rgba(255,255,255,0.08);
border:none;
color:white;
border-radius:30px;
padding:12px;
}

.form-control::placeholder{
color:#ccc;
}

.form-control:focus{
box-shadow:0 0 10px #d4af37;
}

/* Button */

.gold-btn{
background:#d4af37;
border:none;
color:black;
padding:12px;
border-radius:30px;
font-weight:600;
transition:0.3s;
}

.gold-btn:hover{
background:#f5d27a;
transform:scale(1.05);
}

/* Link */

.register-box a{
color:#f5d27a;
text-decoration:none;
}

</style>

</head>

<body>

<div class="register-box">

<!-- LOGO -->
<img src="assets/images/logo.png" class="logo">

<h2>Create Account</h2>

<form method="post">

<input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button type="submit" name="register" class="gold-btn w-100">Register</button>

</form>

<p class="mt-3">
Already have an account? <a href="login.php">Login</a>
</p>

</div>

</body>
</html>

<?php
if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_query($conn,"INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')");

echo "<script>
alert('Registration Successful!');
window.location='login.php';
</script>";
}
?>
