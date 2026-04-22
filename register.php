<?php include 'includes/header.php'; include 'config/db.php';

if ($_POST) {
$username = htmlspecialchars($_POST['username']);
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss",$username,$email,$password);
$stmt->execute();

echo "<div class='alert alert-success'>Register Success</div>";
}
?>

<h3 style="color:#6c5ce7;">Register</h3>

<form method="POST">
<input class="form-control mb-3" name="username" placeholder="Username" required>
<input class="form-control mb-3" name="email" placeholder="Email" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
<button class="btn btn-purple w-100">Register</button>
</form>

<?php include 'includes/footer.php'; ?>