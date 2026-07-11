<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

.sidebar{

    position:fixed;
    left:0;
    top:0;
    width:250px;
    height:100%;
    background:#4E342E;
    color:white;
    overflow:auto;
}

.sidebar h2{

    text-align:center;
    padding:20px;
    border-bottom:1px solid rgba(255,255,255,.2);
}

.sidebar a{

    display:block;
    color:white;
    text-decoration:none;
    padding:15px 20px;
    transition:.3s;
}

.sidebar a:hover{

    background:#6D4C41;
}

.sidebar a.active{

    background:#795548;
}

.content{

    margin-left:250px;
    padding:20px;
}

.topbar{

    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 0 8px rgba(0,0,0,.1);
    margin-bottom:20px;
}

.logout{

    color:#ffb3b3 !important;
}

@media(max-width:768px){

.sidebar{

    width:220px;

}

.content{

    margin-left:220px;

}

}

</style>

</head>

<body>

<div class="sidebar">

<h2>Customer Panel</h2>

<a href="customer_dashboard.php">🏠 Dashboard</a>

<a href="search_artisan.php">🔍 Search Artisans</a>

<a href="customer_bookings.php">📅 My Bookings</a>

<a href="messages.php">💬 Messages</a>

<a href="reviews.php">⭐ My Reviews</a>

<a href="profile.php">👤 My Profile</a>

<a href="settings.php">⚙ Settings</a>

<a href="logout.php" class="logout">🚪 Logout</a>

</div>