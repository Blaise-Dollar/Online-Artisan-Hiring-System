<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "customer") {
    header("Location: login.php");
    exit();
}

include "db_connect.php";
include "customer_sidebar.php";

// Check if artisan id exists
if (!isset($_GET['id'])) {
    header("Location: search_artisan.php");
    exit();
}

$artisan_id = intval($_GET['id']);

// Get artisan details
$sql = "SELECT
            artisans.artisan_id,
            artisans.skill,
            artisans.experience,
            artisans.location,
            artisans.description,
            artisans.profile_image,
            users.full_name,
            users.phone,
            users.email
        FROM artisans
        INNER JOIN users
        ON artisans.user_id = users.id
        WHERE artisans.artisan_id=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $artisan_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Artisan not found.");
}

$artisan = $result->fetch_assoc();


// Booking
if(isset($_POST['hire'])){

    $customer_id = $_SESSION['user_id'];

    $service_date = $_POST['service_date'];
    $service_time = $_POST['service_time'];
    $customer_address = trim($_POST['customer_address']);
    $description = trim($_POST['description']);

    $insert = "INSERT INTO bookings
    (customer_id, artisan_id, service_date, service_time, customer_address, description)
    VALUES (?,?,?,?,?,?)";

    $stmt = $conn->prepare($insert);

    $stmt->bind_param(
        "iissss",
        $customer_id,
        $artisan_id,
        $service_date,
        $service_time,
        $customer_address,
        $description
    );

    if($stmt->execute()){

        echo "<script>
        alert('Booking submitted successfully!');
        window.location='customer_bookings.php';
        </script>";

        exit();

    }else{

        $error="Failed to submit booking.";

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Hire Artisan</title>

<style>

.content{

margin-left:260px;
padding:30px;
background:#f5f5f5;
min-height:100vh;

}

.container{

display:grid;
grid-template-columns:1fr 1fr;
gap:30px;

}

.card{

background:#fff;
padding:25px;
border-radius:12px;
box-shadow:0 0 10px rgba(0,0,0,.1);

}

.profile{

width:150px;
height:150px;
border-radius:50%;
object-fit:cover;
border:5px solid #5D4037;
display:block;
margin:auto;

}

h2{

text-align:center;
color:#5D4037;

}

.info{

margin-top:20px;

}

.info p{

margin:10px 0;

}

input,
textarea{

width:100%;
padding:12px;
margin-top:10px;
border:1px solid #ccc;
border-radius:6px;
box-sizing:border-box;

}

textarea{

height:120px;
resize:none;

}

button{

width:100%;
padding:14px;
margin-top:20px;
background:#5D4037;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
font-size:16px;

}

button:hover{

background:#3E2723;

}

.error{

color:red;
text-align:center;

}

@media(max-width:768px){

.content{

margin-left:0;

}

.container{

grid-template-columns:1fr;

}

}

</style>

</head>

<body>

<div class="content">

<h2>Hire Artisan</h2>

<div class="container">

<!-- Artisan Card -->

<div class="card">

<?php

if(!empty($artisan['profile_image'])){

echo "<img src='uploads/".$artisan['profile_image']."' class='profile'>";

}else{

echo "<img src='images/default-user.png' class='profile'>";

}

?>

<div class="info">

<p><strong>Name:</strong> <?php echo htmlspecialchars($artisan['full_name']); ?></p>

<p><strong>Skill:</strong> <?php echo htmlspecialchars($artisan['skill']); ?></p>

<p><strong>Experience:</strong> <?php echo htmlspecialchars($artisan['experience']); ?> Years</p>

<p><strong>Location:</strong> <?php echo htmlspecialchars($artisan['location']); ?></p>

<p><strong>Phone:</strong> <?php echo htmlspecialchars($artisan['phone']); ?></p>

<p><strong>Description:</strong><br>
<?php echo htmlspecialchars($artisan['description']); ?>
</p>

</div>

</div>


<!-- Booking Form -->

<div class="card">

<h2>Booking Form</h2>

<?php

if(isset($error)){

echo "<p class='error'>$error</p>";

}

?>

<form method="POST">

<label>Service Date</label>

<input
type="date"
name="service_date"
min="<?php echo date('Y-m-d');?>"
required>

<label>Service Time</label>

<input
type="time"
name="service_time"
required>

<label>Your Address</label>

<input
type="text"
name="customer_address"
placeholder="Enter service address"
required>

<label>Describe the Work</label>

<textarea
name="description"
placeholder="Describe the work you want the artisan to do..."
required></textarea>

<button
type="submit"
name="hire">

Hire Artisan

</button>

</form>

</div>

</div>

</div>

</body>
</html>