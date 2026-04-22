<?php include 'includes/header.php'; include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
header("Location: login.php"); exit();
}

$result=$conn->query("SELECT * FROM services ORDER BY id DESC");
?>

<h3>Dashboard</h3>

<h5 style="color:#6c5ce7;">Welcome User</h5>

<div class="row justify-content-center">
<?php while($row=$result->fetch_assoc()): ?>
<div class="col-md-4">
<div class="card p-3 mb-4 shadow-sm">

<h5><?php echo htmlspecialchars($row['title']); ?></h5>

<p style="color:#7b6aa8;">
RM <?php echo number_format($row['price'],2); ?>
</p>

<p class="text-muted small">
<?php echo substr($row['description'],0,50); ?>
</p>

<?php if ($row['image']): ?>
<img src="uploads/<?php echo $row['image']; ?>" class="img-fluid mb-2" style="height:200px;object-fit:cover;">
<?php endif; ?>

<a href="edit_service.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>

</div>
</div>
<?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>