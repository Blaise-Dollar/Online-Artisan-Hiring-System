<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "customer"){
    header("Location: login.php");
    exit();
}

include "db_connect.php";
include "customer_sidebar.php";

$customer_id = $_SESSION['user_id'];

// Cancel booking
if(isset($_GET['cancel'])){

    $booking_id = intval($_GET['cancel']);

    mysqli_query($conn,"
    UPDATE bookings
    SET status='Cancelled'
    WHERE id='$booking_id'
    AND customer_id='$customer_id'
    AND status='Pending'
    ");

    header("Location: customer_bookings.php");
    exit();
}

// Load bookings
$sql = "

SELECT
bookings.*,
users.full_name,
artisans.skill

FROM bookings

INNER JOIN artisans
ON bookings.artisan_id = artisans.artisan_id

INNER JOIN users
ON artisans.user_id = users.id

WHERE bookings.customer_id = '$customer_id'

ORDER BY bookings.id DESC

";

$result = mysqli_query($conn,$sql);

?>

<div class="content">

<h2>My Bookings</h2>

<table>

<tr>

<th>#</th>

<th>Artisan</th>

<th>Skill</th>

<th>Date</th>

<th>Time</th>

<th>Address</th>

<th>Status</th>

<th>Booked On</th>

<th>Action</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['full_name']); ?></td>

<td><?php echo htmlspecialchars($row['skill']); ?></td>

<td><?php echo $row['service_date']; ?></td>

<td><?php echo date("h:i A",strtotime($row['service_time'])); ?></td>

<td><?php echo htmlspecialchars($row['customer_address']); ?></td>

<td>

<?php

$status = $row['status'];

if($status=="Pending"){

echo "<span class='pending'>Pending</span>";

}elseif($status=="Accepted"){

echo "<span class='accepted'>Accepted</span>";

}elseif($status=="Completed"){

echo "<span class='completed'>Completed</span>";

}else{

echo "<span class='cancelled'>Cancelled</span>";

}

?>

</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<?php

if($row['status']=="Pending"){

?>

<a class="cancel"
href="?cancel=<?php echo $row['id']; ?>"
onclick="return confirm('Cancel this booking?')">

Cancel

</a>

<?php

}else{

echo "-";

}

?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="9">

No bookings yet.

</td>

</tr>

<?php } ?>

</table>

</div>

<style>

.content{

margin-left:260px;

padding:30px;

background:#f5f5f5;

min-height:100vh;

}

h2{

color:#5D4037;

margin-bottom:20px;

}

table{

width:100%;

border-collapse:collapse;

background:white;

box-shadow:0 3px 10px rgba(0,0,0,.1);

}

table th{

background:#5D4037;

color:white;

padding:15px;

}

table td{

padding:12px;

border-bottom:1px solid #ddd;

text-align:center;

}

.pending{

background:orange;

color:white;

padding:5px 12px;

border-radius:20px;

}

.accepted{

background:green;

color:white;

padding:5px 12px;

border-radius:20px;

}

.completed{

background:blue;

color:white;

padding:5px 12px;

border-radius:20px;

}

.cancelled{

background:red;

color:white;

padding:5px 12px;

border-radius:20px;

}

.cancel{

background:red;

padding:8px 15px;

color:white;

text-decoration:none;

border-radius:5px;

}

.cancel:hover{

background:darkred;

}

@media(max-width:768px){

.content{

margin-left:0;

padding:15px;

overflow-x:auto;

}

table{

font-size:14px;

}

}

</style>

</body>
</html>