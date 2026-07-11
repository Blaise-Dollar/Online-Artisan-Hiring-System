<?php
include "db_connect.php";
include "admin_sidebar.php";

// Suspend Artisan
if(isset($_GET['suspend'])){

    $id = intval($_GET['suspend']);

    mysqli_query($conn,"UPDATE users
    SET status='pending'
    WHERE id='$id'");

    header("Location: approved_artisans.php");
    exit();
}

// Delete Artisan
if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    mysqli_query($conn,"DELETE FROM artisans
    WHERE user_id='$id'");

    mysqli_query($conn,"DELETE FROM users
    WHERE id='$id'");

    header("Location: approved_artisans.php");
    exit();
}

// Search

$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);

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
    ON users.id = artisans.user_id

    WHERE users.status='approved'
    AND users.role='artisan'
    AND (
    users.full_name LIKE '%$search%'
    OR artisans.skill LIKE '%$search%'
    OR artisans.location LIKE '%$search%'
    )

    ORDER BY users.id DESC";

}else{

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
ON users.id = artisans.user_id

WHERE users.status='approved'
AND users.role='artisan'

ORDER BY users.id DESC";

}

$result=mysqli_query($conn,$sql);
?>

<style>

.search-box{

margin-bottom:20px;

display:flex;

gap:10px;

}

.search-box input{

width:300px;

padding:10px;

border:1px solid #ccc;

border-radius:6px;

}

.search-box button{

background:#5D4037;

color:white;

padding:10px 18px;

border:none;

border-radius:6px;

cursor:pointer;

}

.search-box button:hover{

background:#3E2723;

}

table{

width:100%;

border-collapse:collapse;

background:white;

box-shadow:0 0 10px rgba(0,0,0,.1);

}

th{

background:#5D4037;

color:white;

padding:15px;

}

td{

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

.suspend{

background:orange;

padding:8px 15px;

color:white;

text-decoration:none;

border-radius:5px;

}

.delete{

background:red;

padding:8px 15px;

color:white;

text-decoration:none;

border-radius:5px;

}

h2{

margin-bottom:20px;

color:#5D4037;

}

</style>

<h2>Approved Artisans</h2>

<form method="GET" class="search-box">

<input
type="text"
name="search"
placeholder="Search by name, skill or location"
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit">

Search

</button>

</form>

<table>

<tr>

<th>Photo</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Skill</th>

<th>Experience</th>

<th>Location</th>

<th>Action</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td>

<?php

if($row['profile_image']!=""){

?>

<img src="uploads/<?php echo $row['profile_image'];?>">

<?php

}else{

echo "No Image";

}

?>

</td>

<td><?php echo htmlspecialchars($row['full_name']);?></td>

<td><?php echo htmlspecialchars($row['email']);?></td>

<td><?php echo htmlspecialchars($row['phone']);?></td>

<td><?php echo htmlspecialchars($row['skill']);?></td>

<td><?php echo htmlspecialchars($row['experience']);?> Years</td>

<td><?php echo htmlspecialchars($row['location']);?></td>

<td>

<a class="suspend"

href="?suspend=<?php echo $row['id'];?>"

onclick="return confirm('Suspend this artisan?')">

Suspend

</a>

<br><br>

<a class="delete"

href="?delete=<?php echo $row['id'];?>"

onclick="return confirm('Delete this artisan?')">

Delete

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="8">

No Approved Artisan Found

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>