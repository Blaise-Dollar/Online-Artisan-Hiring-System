<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "artisan"){
    header("Location: login.php");
    exit();
}

include 'artisan_sidebar.php';

$user_id = $_SESSION['user_id'];

$getArtisan = mysqli_query($conn,
"SELECT artisan_id
FROM artisans
WHERE user_id='$user_id'");

$artisan = mysqli_fetch_assoc($getArtisan);

$artisan_id = $artisan['artisan_id'];

// Update booking status
if(isset($_POST['update'])){

    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    mysqli_query($conn,"
        UPDATE bookings
        SET status='$status'
        WHERE id='$booking_id'
    ");

    header("Location: artisan_bookings.php");
    exit();
}

// Fetch bookings

$sql = "

SELECT
bookings.*,
users.full_name,
users.phone,
users.email

FROM bookings

INNER JOIN users
ON bookings.customer_id = users.id

WHERE bookings.artisan_id='$artisan_id'

ORDER BY bookings.id DESC

";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>
<head>

<title>My Bookings</title>

<style>

body{
margin:0;
font-family:Arial;
background:#f4f4f4;
}

.content{
margin-left:260px;
padding:30px;
}

h2{
color:#5D4037;
}

table{

width:100%;
background:white;
border-collapse:collapse;
margin-top:20px;

}

table th{

background:#5D4037;
color:white;
padding:15px;

}

table td{

padding:12px;
text-align:center;
border-bottom:1px solid #ddd;

}

select{

padding:8px;

}

button{

padding:8px 15px;
background:#5D4037;
color:white;
border:none;
cursor:pointer;
border-radius:5px;

}

.status{

font-weight:bold;

}

.Pending{

color:orange;

}

.Accepted{

color:green;

}

.Completed{

color:blue;

}

.Cancelled{

color:red;

}

</style>

</head>

<body>

<div class="content">

<h2>Customer Bookings</h2>

<table>

<tr>

<th>ID</th>

<th>Customer</th>

<th>Phone</th>

<th>Email</th>

<th>Service Date</th>

<th>Time</th>

<th>Address</th>

<th>Status</th>

<th>Update</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['service_date']; ?></td>

<td><?php echo $row['service_time']; ?></td>

<td><?php echo $row['customer_address']; ?></td>

<td class="<?php echo $row['status']; ?> status">

<?php echo $row['status']; ?>

</td>

<td>

<form method="POST">

<input
type="hidden"
name="booking_id"
value="<?php echo $row['id']; ?>">

<select name="status">

<option value="Pending"
<?php if($row['status']=="Pending") echo "selected"; ?>>

Pending

</option>

<option value="Accepted"
<?php if($row['status']=="Accepted") echo "selected"; ?>>

Accepted

</option>

<option value="Completed"
<?php if($row['status']=="Completed") echo "selected"; ?>>

Completed

</option>

<option value="Cancelled"
<?php if($row['status']=="Cancelled") echo "selected"; ?>>

Cancelled

</option>

</select>

<button
name="update">

Save

</button>

</form>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="9">

No bookings available.

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>