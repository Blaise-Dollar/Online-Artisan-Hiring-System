<?php
include "db_connect.php";
include "admin_sidebar.php";

// Approve Artisan
if(isset($_GET['approve'])){

    $id = intval($_GET['approve']);

    mysqli_query($conn,"UPDATE users SET status='approved'
    WHERE id='$id'");

    header("Location: pending_artisans.php");
    exit();
}

// Reject/Delete Artisan
if(isset($_GET['reject'])){

    $id = intval($_GET['reject']);

    mysqli_query($conn,"DELETE FROM artisans
    WHERE user_id='$id'");

    mysqli_query($conn,"DELETE FROM users
    WHERE id='$id'");

    header("Location: pending_artisans.php");
    exit();
}

// Get Pending Artisans

$sql = "SELECT
users.id,
users.full_name,
users.email,
users.phone,
artisans.skill,
artisans.experience,
artisans.location,
artisans.profile_image,
artisans.description

FROM users

INNER JOIN artisans
ON users.id=artisans.user_id

WHERE users.role='artisan'
AND users.status='pending'

ORDER BY users.id DESC";

$result = mysqli_query($conn,$sql);
?>

<style>

table{

width:100%;

border-collapse:collapse;

background:white;

box-shadow:0 0 10px rgba(0,0,0,.1);

}

table th{

background:#5D4037;

color:white;

padding:15px;

}

table td{

padding:15px;

border-bottom:1px solid #ddd;

text-align:center;

}

img{

width:70px;

height:70px;

border-radius:50%;

object-fit:cover;

}

.approve{

background:green;

color:white;

padding:8px 15px;

border-radius:5px;

text-decoration:none;

}

.reject{

background:red;

color:white;

padding:8px 15px;

border-radius:5px;

text-decoration:none;

}

h2{

margin-bottom:20px;

color:#5D4037;

}

</style>

<h2>Pending Artisan Requests</h2>

<table>

<tr>

<th>Photo</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Skill</th>

<th>Experience</th>

<th>Location</th>

<th>Description</th>

<th>Action</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td>

<?php

if(!empty($row['profile_image'])){

?>

<img src="uploads/<?php echo $row['profile_image'];?>">

<?php

}else{

?>

No Image

<?php } ?>

</td>

<td><?php echo htmlspecialchars($row['full_name']);?></td>

<td><?php echo htmlspecialchars($row['email']);?></td>

<td><?php echo htmlspecialchars($row['phone']);?></td>

<td><?php echo htmlspecialchars($row['skill']);?></td>

<td><?php echo htmlspecialchars($row['experience']);?> Years</td>

<td><?php echo htmlspecialchars($row['location']);?></td>

<td><?php echo htmlspecialchars($row['description']);?></td>

<td>

<a class="approve"
href="?approve=<?php echo $row['id'];?>"
onclick="return confirm('Approve this artisan?')">

Approve

</a>

<br><br>

<a class="reject"
href="?reject=<?php echo $row['id'];?>"
onclick="return confirm('Reject this artisan?')">

Reject

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="9">

No Pending Artisan Found

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>