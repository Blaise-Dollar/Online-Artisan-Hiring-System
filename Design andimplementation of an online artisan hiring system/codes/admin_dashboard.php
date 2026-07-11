<?php

include "db_connect.php";
include "admin_sidebar.php";

// Total Customers
$customers = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM users WHERE role='customer'"))['total'];

// Pending Artisans
$pending = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM users WHERE role='artisan' AND status='pending'"))['total'];

// Approved Artisans
$approved = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM users WHERE role='artisan' AND status='approved'"))['total'];

// Bookings
$bookings = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM bookings"))['total'];

?>

<style>

.cards{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(240px,1fr));

gap:20px;

}

.card{

background:white;

padding:30px;

border-radius:12px;

text-align:center;

box-shadow:0 3px 10px rgba(0,0,0,.1);

transition:.3s;

}

.card:hover{

transform:translateY(-5px);

}

.card h2{

font-size:40px;

color:#5D4037;

margin-bottom:10px;

}

.card p{

font-size:18px;

color:#666;

}

</style>

<h2 style="margin-bottom:20px;color:#5D4037;">
Dashboard Overview
</h2>

<div class="cards">

<div class="card">
<h2><?php echo $customers; ?></h2>
<p>Total Customers</p>
</div>

<div class="card">
<h2><?php echo $pending; ?></h2>
<p>Pending Artisans</p>
</div>

<div class="card">
<h2><?php echo $approved; ?></h2>
<p>Approved Artisans</p>
</div>

<div class="card">
<h2><?php echo $bookings; ?></h2>
<p>Total Bookings</p>
</div>

</div>

</div>

</body>
</html>