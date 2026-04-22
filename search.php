<?php include 'includes/header.php'; ?>

<h3>Search</h3>

<input type="text" id="search" class="form-control mb-3" placeholder="Search service...">
<div id="result"></div>

<script>
document.getElementById("search").addEventListener("keyup", function(){
fetch("search_data.php?keyword="+this.value)
.then(res=>res.text())
.then(data=>document.getElementById("result").innerHTML=data);
});
</script>

<?php include 'includes/footer.php'; ?>