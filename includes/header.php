<?php 
if (session_status() === PHP_SESSION_NONE) session_start(); 

// detect current page untuk active nav
$current = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
<head>
<title>ServiceHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(to right, #f5f3ff, #fdfcff);
}

/* NAVBAR */
.navbar {
    background: linear-gradient(45deg, #c8b6ff, #b8c0ff);
    padding: 12px 0;
}

.navbar-brand {
    font-weight: bold;
    color: #4b3f72 !important;
}

/* NAV LINKS */
.nav-link {
    color: #4b3f72 !important;
    font-weight: 500;
    position: relative;
    padding: 5px 10px;
}

/* Hover underline */
.nav-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    bottom: 0;
    left: 0;
    background-color: #6c5ce7;
    transition: 0.3s;
}

.nav-link:hover::after {
    width: 100%;
}

/* ACTIVE LINK */
.active-link {
    font-weight: bold;
    border-bottom: 2px solid #6c5ce7;
}

/* BUTTON */
.btn-purple {
    background: linear-gradient(45deg, #c8b6ff, #b8c0ff);
    color: #4b3f72;
    border-radius: 10px;
    border: none;
}

/* CARD */
.card {
    border-radius: 20px;
    border: none;
    transition: 0.3s;
    box-shadow: 0 10px 25px rgba(200,182,255,0.3);
}

.card:hover {
    transform: translateY(-8px);
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand" href="dashboard.php">ServiceHub</a>

<div class="ms-auto d-flex gap-3 align-items-center">

<a class="nav-link <?php if($current=='dashboard.php') echo 'active-link'; ?>" href="dashboard.php">Dashboard</a>

<a class="nav-link <?php if($current=='add_service.php') echo 'active-link'; ?>" href="add_service.php">Add</a>

<a class="nav-link <?php if($current=='search.php') echo 'active-link'; ?>" href="search.php">Search</a>

<a class="btn btn-purple btn-sm" href="logout.php">Logout</a>

</div>

</div>
</nav>

<div class="container mt-4">