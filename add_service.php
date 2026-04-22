<?php include 'includes/header.php'; include 'config/db.php';

if ($_POST) {
$title=$_POST['title'];
$price=$_POST['price'];

$image=$_FILES['image']['name'];
move_uploaded_file($_FILES['image']['tmp_name'],"uploads/".$image);

$stmt=$conn->prepare("INSERT INTO services (user_id,title,price,image) VALUES (?,?,?,?)");
$stmt->bind_param("isds",$_SESSION['user_id'],$title,$price,$image);
$stmt->execute();

echo "<div class='alert alert-success'>Added</div>";
}
?>

<h3>Add Service</h3>

<form method="POST" enctype="multipart/form-data">
<input class="form-control mb-3" name="title" placeholder="Title">
<input class="form-control mb-3" name="price" placeholder="Price">
<input class="form-control mb-3" type="file" name="image">
<button class="btn btn-purple">Add</button>
</form>

<?php include 'includes/footer.php'; ?>