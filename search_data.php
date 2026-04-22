<?php
include 'config/db.php';

$key=$_GET['keyword'];
$result=$conn->query("SELECT * FROM services WHERE title LIKE '%$key%'");

while($row=$result->fetch_assoc()){
echo "
<div class='card p-2 mb-2 shadow-sm' style='background:#f5f3ff'>
<b>".$row['title']."</b><br>
<span style='color:#7b6aa8'>RM ".$row['price']."</span>
</div>
";
}