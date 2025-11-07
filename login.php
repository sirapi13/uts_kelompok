<?php 
session_start();
require "config.php";

if($_SERVER['REQUEST_METHOD']=="POST"){
  $u = $_POST['username'];
  $p = md5($_POST['password']);

  $q = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
  if($q->num_rows > 0){
     $user = $q->fetch_assoc();
     $_SESSION['user'] = $user;

     if($user['role'] == 'admin'){
        header("Location: index.php");
     } else {
        header("Location: pembeli/dashboard-user.php");
     }
     exit;
  } else {
     $error = "Username / Password salah!";
  }
}
?>
<!doctype html>
<html>
<head>
<title>Login Sistem</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

<h3 class="mb-4">Login</h3>
<?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="post">
  <div class="mb-3">
    <label>Username</label>
    <input class="form-control" name="username">
  </div>
  <div class="mb-3">
    <label>Password</label>
    <input type="password" class="form-control" name="password">
  </div>
  <button class="btn btn-primary">Login</button>
</form>

</body>
</html>
