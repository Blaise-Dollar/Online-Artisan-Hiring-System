<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

include "db_connect.php";
include "admin_sidebar.php";

// Delete customer
if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    mysqli_query($conn,"DELETE FROM users
    WHERE id='$id' AND role='customer'");

    header("Location: manage_customers.php");
    exit();
}

// Search
$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $sql = "SELECT * FROM users
            WHERE role='customer'
            AND (full_name LIKE '%$search%'
            OR email LIKE '%$search%'
            OR phone LIKE '%$search%')
            ORDER BY id DESC";
}else{

    $sql = "SELECT * FROM users
            WHERE role='customer'
            ORDER BY id DESC";
}

$result = mysqli_query($conn,$sql);
?>

<div class="content">

<div class="topbar">

<h2>Manage Customers</h2>

<p>View all registered customers.</p>

</div>

<form method="GET" class="search-box">

<input
type="text"
name="search"
placeholder="Search customer..."
value="<?php echo $search; ?>">

<button type="submit">Search</button>

</form>

<table>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Status</th>

<th>Action</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td>

<span class="approved">

<?php echo ucfirst($row['status']); ?>

</span>

</td>

<td>

<a class="delete"

onclick="return confirm('Delete this customer?')"

href="manage_customers.php?delete=<?php echo $row['id']; ?>">

Delete

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6">No customers found.</td>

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

.topbar h2{

color:#5D4037;

}

.search-box{

margin:20px 0;

display:flex;

gap:10px;

}

.search-box input{

width:300px;

padding:10px;

border:1px solid #ccc;

border-radius:5px;

}

.search-box button{

background:#5D4037;

color:white;

border:none;

padding:10px 20px;

cursor:pointer;

border-radius:5px;

}

table{

width:100%;

background:white;

border-collapse:collapse;

box-shadow:0 0 10px rgba(0,0,0,.1);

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

.approved{

background:#28a745;

color:white;

padding:5px 12px;

border-radius:20px;

font-size:13px;

}

.delete{

background:#dc3545;

color:white;

padding:8px 15px;

border-radius:5px;

text-decoration:none;

}

.delete:hover{

background:#b52a37;

}

@media(max-width:768px){

.content{

margin-left:0;

padding:15px;

}

.search-box{

flex-direction:column;

}

.search-box input{

width:100%;

}

table{

font-size:13px;

display:block;

overflow-x:auto;

}

}

</style>