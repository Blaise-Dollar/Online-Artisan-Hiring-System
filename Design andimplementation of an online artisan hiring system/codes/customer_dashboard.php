<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include "db_connect.php";

include "customer_sidebar.php";
?>

<div class="content">

<div class="topbar">

<h2>Welcome,
<?php echo $_SESSION['full_name']; ?>

</h2>

<p>Manage your artisan bookings from here.</p>

</div>

<div class="cards">

<div class="card">
<h3>Search Artisan</h3>
<p>Find professionals around you.</p>
</div>

<div class="card">
<h3>My Bookings</h3>
<p>View all your bookings.</p>
</div>

<div class="card">
<h3>Messages</h3>
<p>Chat with artisans.</p>
</div>

<div class="card">
<h3>Reviews</h3>
<p>Rate completed jobs.</p>
</div>

</div>

</div>

<style>

.cards{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(250px,1fr));

gap:20px;

}

.card{

background:white;

padding:25px;

border-radius:12px;

box-shadow:0 0 10px rgba(0,0,0,.1);

transition:.3s;

}

.card:hover{

transform:translateY(-5px);

}

</style>

</body>

</html>