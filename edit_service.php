<?php include 'includes/header.php'; include 'config/db.php';

$id=$_GET['id'];

if ($_POST) {
$title=$_POST['title'];
$conn->query("UPDATE services SET title='$title' WHERE id=$id");
echo "<div class='alert alert-success'>Updated</div>";
}

$data=$conn->query("SELECT * FROM services WHERE id=$id")->fetch_assoc();
?>

<h3>Edit Service</h3>

<form method="POST">
<input class="form-control mb-3" name="title" value="<?php echo $data['title']; ?>">
<button class="btn btn-warning">Update</button>
</form>

<?php include 'includes/footer.php'; ?>