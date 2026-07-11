<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

include "db_connect.php";
include "admin_sidebar.php";

// Update Booking Status
if(isset($_POST['update_status'])){

    $booking_id = intval($_POST['booking_id']);
    $status = $_POST['status'];

    mysqli_query($conn,"
        UPDATE bookings
        SET status='$status'
        WHERE id='$booking_id'
    ");

    header("Location: manage_bookings.php");
    exit();
}

// Delete Booking
if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    mysqli_query($conn,"
        DELETE FROM bookings
        WHERE id='$id'
    ");

    header("Location: manage_bookings.php");
    exit();
}

// Search
$where = "";

if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $where = "WHERE
    customer.full_name LIKE '%$search%'
    OR artisan.full_name LIKE '%$search%'
    OR bookings.status LIKE '%$search%'";
}

$sql = "

SELECT

bookings.*,

customer.full_name AS customer_name,

artisan.full_name AS artisan_name,

artisans.skill

FROM bookings

INNER JOIN users customer
ON bookings.customer_id = customer.id

INNER JOIN artisans
ON bookings.artisan_id = artisans.user_id

INNER JOIN users artisan
ON artisans.user_id = artisan.id

$where

ORDER BY bookings.id DESC

";

$result = mysqli_query($conn,$sql);
if(!$result){
    die("SQL Error: " . mysqli_error($conn));
}
?>

<div class="content">

<h2>Manage Bookings</h2>

<form method="GET" class="search">

<input
type="text"
name="search"
placeholder="Search booking...">

<button>Search</button>

</form>

<table>

<tr>

<th>ID</th>

<th>Customer</th>

<th>Artisan</th>

<th>Skill</th>

<th>Date</th>

<th>Time</th>

<th>Address</th>

<th>Status</th>

<th>Action</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td><?php echo $row['artisan_name']; ?></td>

<td><?php echo $row['skill']; ?></td>

<td><?php echo $row['service_date']; ?></td>

<td><?php echo $row['service_time']; ?></td>

<td><?php echo $row['customer_address']; ?></td>

<td>

<form method="POST">

<input
type="hidden"
name="booking_id"
value="<?php echo $row['id']; ?>">

<select name="status">

<option
<?php if($row['status']=="Pending") echo "selected"; ?>>
Pending
</option>

<option
<?php if($row['status']=="Accepted") echo "selected"; ?>>
Accepted
</option>

<option
<?php if($row['status']=="Completed") echo "selected"; ?>>
Completed
</option>

<option
<?php if($row['status']=="Cancelled") echo "selected"; ?>>
Cancelled
</option>

</select>

<button
name="update_status">

Update

</button>

</form>

</td>

<td>

<a
class="delete"

href="?delete=<?php echo $row['id']; ?>"

onclick="return confirm('Delete booking?')">

Delete

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="9">

No Bookings Found

</td>

</tr>

<?php } ?>

</table>

</div>

<style>

.content{

margin-left:260px;

padding:30px;

}

.search{

margin:20px 0;

}

.search input{

padding:10px;

width:300px;

}

.search button{

padding:10px 20px;

background:#5D4037;

color:white;

border:none;

}

table{

width:100%;

border-collapse:collapse;

background:white;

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

padding:8px 12px;

background:green;

color:white;

border:none;

cursor:pointer;

}

.delete{

background:red;

color:white;

padding:8px 15px;

text-decoration:none;

border-radius:5px;

}

</style>

</body>
</html>