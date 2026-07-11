<?php
session_start();
require 'db_connect.php';

// Protect page
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "artisan"){
    header("Location: login.php");
    exit();
}

$full_name = $_SESSION['full_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Artisan Dashboard</title>

<style>

body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f4f4f4;
}

.main-content{
    margin-left:270px;
    padding:20px;
}

.dashboard-cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-top:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

.card h3{
    color:#5D4037;
}

.card p{
    font-size:25px;
    font-weight:bold;
    color:#333;
}

.quick-actions{
    margin-top:40px;
}

.action-btn{

    display:inline-block;

    padding:12px 20px;

    margin:10px 10px 0 0;

    background:#5D4037;

    color:white;

    text-decoration:none;

    border-radius:6px;

    transition:.3s;

}

.action-btn:hover{

    background:#3E2723;

}

@media(max-width:768px){

.main-content{

margin-left:0;

}

}

</style>

</head>

<body>

<?php include 'artisan_sidebar.php'; ?>

<div class="main-content">

<h1>

Welcome,

<?php echo htmlspecialchars($full_name); ?> 👋

</h1>

<p>Manage your artisan services and bookings here.</p>

<div class="dashboard-cards">

<div class="card">
<h3>Total Booking Requests</h3>
<p>0</p>
</div>

<div class="card">
<h3>Pending Requests</h3>
<p>0</p>
</div>

<div class="card">
<h3>Accepted Jobs</h3>
<p>0</p>
</div>

<div class="card">
<h3>Completed Jobs</h3>
<p>0</p>
</div>

</div>
<div class="quick-actions">

<h2>Quick Actions</h2>

<a href="artisan_bookings.php" class="action-btn">
📥 View Booking Requests
</a>

<a href="accepted_jobs.php" class="action-btn">
✅ Accepted Jobs
</a>

<a href="completed_jobs.php" class="action-btn">
⭐ Completed Jobs
</a>

<a href="artisan_profile.php" class="action-btn">
👤 My Profile
</a>

<a href="logout.php" class="action-btn">
🚪 Logout
</a>

</div>

</div>

</body>
</html>