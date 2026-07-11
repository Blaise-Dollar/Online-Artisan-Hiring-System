<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "customer") {
    header("Location: login.php");
    exit();
}

include "db_connect.php";
include "customer_sidebar.php";

// Get all approved artisans
$sql = "SELECT
            users.full_name,
            users.phone,
            artisans.artisan_id,
            artisans.skill,
            artisans.experience,
            artisans.location,
            artisans.description,
            artisans.profile_image
        FROM artisans
        INNER JOIN users
        ON artisans.user_id = users.id
        WHERE users.status='approved'
        ORDER BY artisans.artisan_id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}
?>

<div class="content">

    <div class="topbar">
        <h2>Find an Artisan</h2>
        <p>Choose a skilled artisan and hire them.</p>
    </div>

    <div class="artisan-container">

        <?php
        if(mysqli_num_rows($result) > 0){

            while($row = mysqli_fetch_assoc($result)){
        ?>

        <div class="artisan-card">

            <?php
            if(!empty($row['profile_image'])){
            ?>
                <img src="uploads/<?php echo $row['profile_image']; ?>" class="profile-img">
            <?php
            }else{
            ?>
                <img src="images/default-user.png" class="profile-img">
            <?php
            }
            ?>

            <h3><?php echo htmlspecialchars($row['full_name']); ?></h3>

            <p><strong>Skill:</strong> <?php echo htmlspecialchars($row['skill']); ?></p>

            <p><strong>Experience:</strong> <?php echo htmlspecialchars($row['experience']); ?> Years</p>

            <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>

            <p><?php echo htmlspecialchars($row['description']); ?></p>

            <a href="hire_artisan.php?id=<?php echo $row['artisan_id']; ?>" class="hire-btn">
                Hire Artisan
            </a>

        </div>

        <?php
            }

        }else{

            echo "<h3>No approved artisans found.</h3>";

        }
        ?>

    </div>

</div>

<style>

.content{
    margin-left:260px;
    padding:30px;
    background:#f5f5f5;
    min-height:100vh;
}

.topbar{
    margin-bottom:25px;
}

.topbar h2{
    color:#5D4037;
}

.artisan-container{

    display:grid;

    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));

    gap:25px;

}

.artisan-card{

    background:#fff;

    border-radius:15px;

    padding:20px;

    text-align:center;

    box-shadow:0 4px 10px rgba(0,0,0,.1);

    transition:.3s;

}

.artisan-card:hover{

    transform:translateY(-5px);

}

.profile-img{

    width:120px;

    height:120px;

    border-radius:50%;

    object-fit:cover;

    margin-bottom:15px;

    border:4px solid #5D4037;

}

.artisan-card h3{

    color:#5D4037;

}

.artisan-card p{

    margin:8px 0;

    color:#555;

}

.hire-btn{

    display:inline-block;

    margin-top:15px;

    background:#5D4037;

    color:white;

    text-decoration:none;

    padding:12px 20px;

    border-radius:8px;

    transition:.3s;

}

.hire-btn:hover{

    background:#3E2723;

}

@media(max-width:768px){

.content{

margin-left:0;

padding:20px;

}

}

</style>

</body>
</html>