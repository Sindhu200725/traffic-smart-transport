<?php
require_once "config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$email = $_POST['email'];
$password = $_POST['password'];

$user = getUserByEmail($email);

if($user){

if($password == $user['password']){

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['fullname'];

header("Location: dashboard/user-dashboard.php");
exit();

}else{
$error = "Invalid email or password!";
}

}else{
$error = "Invalid email or password!";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login | TrafficSmart</title>

<style>

body{
font-family: Arial;
background:#f3f4f6;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.card{
background:white;
padding:30px;
width:350px;
border-radius:8px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

input{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:10px;
background:#7c3aed;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

.error{
background:#fee2e2;
color:#dc2626;
padding:10px;
border-radius:5px;
margin-bottom:10px;
text-align:center;
}

</style>

</head>

<body>

<div class="card">

<h2>Welcome Back</h2>
<p>Sign in to access your dashboard</p>

<?php if($error!=""){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="Email Address" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

<p>Don't have an account? <a href="signup.php">Sign up</a></p>

</div>

</body>
</html>