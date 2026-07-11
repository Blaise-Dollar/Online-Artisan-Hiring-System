<?php
include "db_connect.php";
?>

<!DOCTYPE html>
<html>
<head>

<title>Artisan Hiring System</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f5f5f5;
}

/* HERO */

.hero{

background:url("uploads/images/hero.jpg") center center/cover;

height:500px;

display:flex;

justify-content:center;

align-items:center;

position:relative;

}

.hero::before{

content:"";

position:absolute;

top:0;

left:0;

right:0;

bottom:0;

background:rgba(0,0,0,.55);

}

.hero-content{

position:relative;

text-align:center;

color:white;

z-index:2;

width:90%;

max-width:900px;

}

.hero h1{

font-size:50px;

margin-bottom:10px;

}

.hero p{

font-size:20px;

margin-bottom:30px;

}

.search-box{

display:flex;

justify-content:center;

gap:10px;

flex-wrap:wrap;

}

.search-box input{

width:500px;

max-width:100%;

padding:15px;

border:none;

border-radius:8px;

font-size:17px;

}

.search-box button{

padding:15px 25px;

background:#5D4037;

color:white;

border:none;

border-radius:8px;

cursor:pointer;

font-size:16px;

}

.search-box button:hover{

background:#3E2723;

}

.btn{

display:inline-block;

margin-top:20px;

background:#5D4037;

padding:12px 25px;

color:white;

text-decoration:none;

border-radius:8px;

}

/* SERVICES */

.services{

padding:50px;

text-align:center;

}

.services h2{

color:#5D4037;

margin-bottom:30px;

}

.service-box{

display:inline-block;

width:220px;

margin:10px;

padding:20px;

background:white;

border-radius:10px;

box-shadow:0 3px 10px rgba(0,0,0,.1);

}

/* SEARCH RESULTS */

.results{

padding:40px;

}

.results h2{

color:#5D4037;

margin-bottom:20px;

}

.artisan-grid{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(280px,1fr));

gap:20px;

}

.card{

background:white;

padding:20px;

border-radius:12px;

box-shadow:0 3px 10px rgba(0,0,0,.1);

text-align:center;

}

.card img{

width:120px;

height:120px;

border-radius:50%;

object-fit:cover;

border:3px solid #5D4037;

margin-bottom:15px;

}

.card h3{

color:#5D4037;

margin-bottom:10px;

}

.card p{

margin:5px 0;

color:#555;

}

.hire{

display:inline-block;

margin-top:15px;

background:#5D4037;

color:white;

padding:10px 20px;

text-decoration:none;

border-radius:6px;

}

.hire:hover{

background:#3E2723;

}

</style>

</head>

<body>

<?php include "header.php"; ?>

<div class="hero">

<div class="hero-content">

<h1>Find Trusted Artisans Near You</h1>

<p>Hire Plumbers, Electricians, Carpenters, Tailors and many more.</p>

<form method="GET">

<div class="search-box">

<input
type="text"
name="search"
placeholder="Search by Name, Skill or Location">

<button type="submit">

Search

</button>

</div>

</form>

<a href="signup.php" class="btn">

Get Started

</a>

</div>

</div>



<section class="results">

<h2>Available Artisans</h2>

<div class="artisan-grid">

<?php

$where="";

if(isset($_GET['search']) && $_GET['search']!=""){

$search=mysqli_real_escape_string($conn,$_GET['search']);

$where="

AND(

users.full_name LIKE '%$search%'

OR artisans.skill LIKE '%$search%'

OR artisans.location LIKE '%$search%'

)

";

}

$sql="

SELECT

users.full_name,

users.phone,

artisans.*

FROM artisans

INNER JOIN users

ON artisans.user_id=users.id

WHERE users.status='approved'

$where

ORDER BY artisans.artisan_id DESC

";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<div class="card">

<?php

if($row['profile_image']!=""){

?>

<img src="uploads/<?php echo $row['profile_image']; ?>">

<?php

}else{

?>

<img src="images/default-user.png">

<?php } ?>

<h3>

<?php echo $row['full_name']; ?>

</h3>

<p>

<b>Skill:</b>

<?php echo $row['skill']; ?>

</p>

<p>

<b>Location:</b>

<?php echo $row['location']; ?>

</p>

<p>

<b>Experience:</b>

<?php echo $row['experience']; ?>

Years

</p>

<a href="login.php" class="hire">

Hire Now

</a>

</div>

<?php

}

}else{

echo "<h3>No artisan found.</h3>";

}

?>

</div>

</section>

<?php include "footer.php"; ?>

</body>
</html>