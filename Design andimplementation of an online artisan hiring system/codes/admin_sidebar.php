<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// Protect admin pages
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Panel</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f5f5f5;
}

/* Sidebar */

.sidebar{

position:fixed;

left:0;

top:0;

width:260px;

height:100vh;

background:#5D4037;

overflow:auto;

}

.sidebar h2{

color:white;

text-align:center;

padding:25px 10px;

border-bottom:1px solid rgba(255,255,255,.2);

font-size:24px;

}

.sidebar a{

display:block;

padding:16px 20px;

color:white;

text-decoration:none;

transition:.3s;

font-size:16px;

}

.sidebar a i{

width:30px;

}

.sidebar a:hover{

background:#3E2723;

padding-left:30px;

}

.sidebar .active{

background:#3E2723;

}

/* Main Content */

.main{

margin-left:260px;

padding:25px;

}

/* Topbar */

.topbar{

background:white;

padding:18px 25px;

border-radius:10px;

display:flex;

justify-content:space-between;

align-items:center;

box-shadow:0 2px 8px rgba(0,0,0,.1);

margin-bottom:25px;

}

.admin-info{

font-size:17px;

font-weight:bold;

color:#5D4037;

}

.datetime{

color:#777;

}

/* Responsive */

.menu-btn{

display:none;

}

@media(max-width:768px){

.sidebar{

left:-260px;

transition:.3s;

z-index:999;

}

.sidebar.active{

left:0;

}

.main{

margin-left:0;

}

.menu-btn{

display:block;

font-size:25px;

cursor:pointer;

color:#5D4037;

margin-bottom:15px;

}

}

</style>

</head>

<body>

<div class="sidebar" id="sidebar">

<h2>Admin Panel</h2>

<a href="admin_dashboard.php"><i class="fa fa-home"></i> Dashboard</a>

<a href="pending_artisans.php"><i class="fa fa-user-clock"></i> Pending Artisans</a>

<a href="approved_artisans.php"><i class="fa fa-user-check"></i> Approved Artisans</a>

<a href="manage_customers.php"><i class="fa fa-users"></i> Customers</a>

<a href="manage_bookings.php"><i class="fa fa-calendar-check"></i> Bookings</a>

<a href="services.php"><i class="fa fa-tools"></i> Services</a>

<a href="reports.php"><i class="fa fa-chart-line"></i> Reports</a>

<a href="settings.php"><i class="fa fa-cog"></i> Settings</a>

<a href="admin_profile.php"><i class="fa fa-user"></i> Profile</a>

<a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>

</div>

<div class="main">

<div class="menu-btn" onclick="toggleMenu()">
<i class="fa fa-bars"></i>
</div>

<div class="topbar">

<div class="admin-info">

Welcome,
<?php echo $_SESSION['admin_name']; ?>

</div>

<div class="datetime">

<?php
echo date("l, d M Y");
?>

</div>

</div>

<script>

function toggleMenu(){

document.getElementById("sidebar").classList.toggle("active");

}

</script>