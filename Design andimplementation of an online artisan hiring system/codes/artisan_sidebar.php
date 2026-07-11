<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

.sidebar{

    position:fixed;

    top:0;

    left:0;

    width:260px;

    height:100vh;

    background:#5D4037;

    color:white;

    overflow-y:auto;

}

.logo{

    text-align:center;

    padding:25px 10px;

    border-bottom:1px solid rgba(255,255,255,.2);

}

.logo h2{

    font-size:24px;

}

.logo p{

    font-size:14px;

    color:#ddd;

    margin-top:5px;

}

.menu{

    margin-top:20px;

}

.menu a{

    display:block;

    color:white;

    text-decoration:none;

    padding:15px 20px;

    transition:.3s;

    font-size:16px;

}

.menu a i{

    width:30px;

}

.menu a:hover{

    background:#3E2723;

    padding-left:28px;

}

.logout{

    position:absolute;

    bottom:20px;

    width:100%;

}

.logout a{

    display:block;

    padding:15px 20px;

    color:white;

    text-decoration:none;

    background:#8B0000;

}

.logout a:hover{

    background:#B22222;

}

@media(max-width:768px){

.sidebar{

width:100%;

height:auto;

position:relative;

}

.logout{

position:relative;

bottom:0;

margin-top:20px;

}

}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">

<h2>🛠 Artisan Panel</h2>

<p>Online Artisan Hiring System</p>

</div>

<div class="menu">

<a href="artisan_dashboard.php">
<i class="fas fa-home"></i>
Dashboard
</a>

<a href="artisan_bookings.php">
<i class="fas fa-calendar-check"></i>
Booking Requests
</a>

<a href="accepted_jobs.php">
<i class="fas fa-check-circle"></i>
Accepted Jobs
</a>

<a href="completed_jobs.php">
<i class="fas fa-star"></i>
Completed Jobs
</a>

<a href="artisan_profile.php">
<i class="fas fa-user"></i>
My Profile
</a>

<a href="artisan_messages.php">
<i class="fas fa-comments"></i>
Messages
</a>

</div>

<div class="logout">

<a href="logout.php">
<i class="fas fa-sign-out-alt"></i>
Logout
</a>

</div>

</div>

</body>
</html>