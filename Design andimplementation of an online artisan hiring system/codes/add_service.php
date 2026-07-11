<?php
session_start();
require 'db_connect.php';

// Check if user is artisan
if(!isset($_SESSION["loggedInUser"]) || $_SESSION["loggedInUser"]["role"] != "artisan"){
    header("Location: login.php");
    exit();
}

$artisan_id = $_SESSION["loggedInUser"]["id"];

// Add service
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $service_name = trim($_POST["service_name"]);
    $description = trim($_POST["description"]);
    $price = trim($_POST["price"]);
    $location = trim($_POST["location"]);

    $image = $_FILES["image"];

    // Validation
    if(
        empty($service_name) ||
        empty($description) ||
        empty($price) ||
        empty($location)
    ){
        $error = "All fields are required.";
    }
    else{

        $target_dir = "uploads/";
        $image_name = time() . "_" . basename($image["name"]);
        $target_file = $target_dir . $image_name;

        $image_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed = ["jpg","jpeg","png","jfif"];

        if(!in_array($image_type, $allowed)){

            $error = "Only JPG, JPEG, PNG and JFIF allowed.";

        }else{

            if(move_uploaded_file($image["tmp_name"], $target_file)){

                $sql = "INSERT INTO services
                (artisan_id, service_name, description, price, location, image)
                VALUES (?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "issdss",
                    $artisan_id,
                    $service_name,
                    $description,
                    $price,
                    $location,
                    $image_name
                );

                if($stmt->execute()){

                    $success = "Service added successfully.";

                }else{

                    $error = "Database error.";

                }

            }else{

                $error = "Image upload failed.";

            }

        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Service</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f4f4f4;
}

.main-content{
    margin-left:270px;
    padding:20px;
}

.form-container{
    background:white;
    padding:25px;
    border-radius:10px;
    max-width:700px;
    box-shadow:0px 0px 10px rgba(0,0,0,0.1);
}

input, textarea{
    width:100%;
    padding:12px;
    margin-top:10px;
    margin-bottom:20px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    background:#5D4037;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#3E2723;
}

.success{
    color:green;
}

.error{
    color:red;
}

/* Responsive */

@media(max-width:768px){

    .main-content{
        margin-left:0;
        padding:15px;
    }

    .form-container{
        width:100%;
    }

}

</style>
</head>
<body>

<?php include 'artisan_sidebar.php'; ?>

<div class="main-content">

    <div class="form-container">

        <h1>Add New Service</h1>

        <?php if(isset($success)){ ?>
            <p class="success"><?php echo $success; ?></p>
        <?php } ?>

        <?php if(isset($error)){ ?>
            <p class="error"><?php echo $error; ?></p>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <label>Service Name</label>
            <input type="text" name="service_name" required>

            <label>Description</label>
            <textarea name="description" rows="5" required></textarea>

            <label>Price (XAF)</label>
            <input type="number" name="price" required>

            <label>Location</label>
            <input type="text" name="location" required>

            <label>Service Image</label>
            <input type="file" name="image" accept="image/*" required>

            <button type="submit">
                ➕ Add Service
            </button>

        </form>

    </div>

</div>

</body>
*