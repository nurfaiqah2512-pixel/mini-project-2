<?php include 'includes/header.php'; include 'config/db.php';

if ($_POST) {
$email=$_POST['email'];
$password=$_POST['password'];

$stmt=$conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$user=$stmt->get_result()->fetch_assoc();

if ($user && password_verify($password,$user['password'])) {
$_SESSION['user_id']=$user['id'];
header("Location: dashboard.php");
} else echo "<div class='alert alert-danger'>Login Failed</div>";
}
?>

<h3 style="color:#6c5ce7;">Login</h3>

<form method="POST">
<input class="form-control mb-3" name="email" placeholder="Email">
<input class="form-control mb-3" type="password" name="password" placeholder="Password">
<button class="btn btn-purple w-100">Login</button>
</form>

<?php include 'includes/footer.php'; ?>