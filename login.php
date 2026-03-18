<?php
session_start();
include("db/connection.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>AshiGlow Login</title>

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

/* Background Glow */

body::before{
content:"";
position:absolute;
width:600px;
height:600px;
background:radial-gradient(circle,#d4af37,transparent);
top:-100px;
left:-100px;
opacity:0.2;
animation:moveGlow 8s infinite alternate;
}

@keyframes moveGlow{
from{transform:translate(0,0);}
to{transform:translate(100px,100px);}
}

/* Glass Card */

.login-box{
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

@keyframes float{
0%,100%{transform:translateY(0);}
50%{transform:translateY(-10px);}
}

/* Heading */

.login-box h2{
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

/* Links */

.login-box a{
color:#f5d27a;
text-decoration:none;
}

/* Fade animation */

@keyframes fadeIn{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

</style>

</head>

<body>

<div class="login-box">

<!-- LOGO -->
<img src="assets/images/logo.png" class="logo">

<h2>Welcome Back</h2>

<form method="post">

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button type="submit" name="login" class="gold-btn w-100">Login</button>

</form>

<p class="mt-3">
New user? <a href="register.php">Create Account</a>
</p>

</div>
    

</body>
</html>

<?php
if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$query="SELECT * FROM users WHERE email='$email'";
$result=mysqli_query($conn,$query);

$user=mysqli_fetch_assoc($result);

if($user && password_verify($password,$user['password'])){
$_SESSION['user']=$user['name'];
header("Location: index.php");
}else{
echo "<script>alert('Invalid Credentials');</script>";
}
}
?>