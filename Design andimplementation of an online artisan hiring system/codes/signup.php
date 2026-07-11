<?php
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    // Check if passwords match
    if ($password != $confirm_password) {
        $error = "Passwords do not match!";
    } else {

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Default status
        $status = ($role == "artisan") ? "pending" : "approved";

        // Check if email already exists
        $check_email = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($check_email);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $error = "Email already exists!";

        } else {

            // Insert into users table
            $sql = "INSERT INTO users(full_name, email, phone, password, role, status)
                    VALUES(?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssss",
                $full_name,
                $email,
                $phone,
                $hashed_password,
                $role,
                $status
            );

            if ($stmt->execute()) {

                $user_id = $stmt->insert_id;

                // If artisan, insert artisan details
                if ($role == "artisan") {

                    $skill = trim($_POST['skill']);
                    $experience = trim($_POST['experience']);
                    $location = trim($_POST['location']);
                    $description = trim($_POST['description']);

                    // Image upload
                    $profile_image = "";

                    if (!empty($_FILES['profile_image']['name'])) {

                        $target_dir = "uploads/";
                        $profile_image = time() . "_" . basename($_FILES["profile_image"]["name"]);
                        $target_file = $target_dir . $profile_image;

                        move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file);
                    }

                    // Insert into artisans table
                    $artisan_sql = "INSERT INTO artisans
                    (user_id, skill, experience, location, profile_image, description)
                    VALUES (?, ?, ?, ?, ?, ?)";

                    $artisan_stmt = $conn->prepare($artisan_sql);

                    $artisan_stmt->bind_param("isssss",
                        $user_id,
                        $skill,
                        $experience,
                        $location,
                        $profile_image,
                        $description
                    );

                    $artisan_stmt->execute();
                }

                $success = "Registration successful! Redirecting to login page...";

                header("refresh:2;url=login.php");

            } else {
                $error = "Registration failed!";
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
<title>Signup</title>

<style>

body{
    font-family: Arial, sans-serif;
    background: linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)),
                url("uploads/images/hero.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    margin:0;
    padding:20px;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:90%;
    max-width:550px;
    background:rgba(255,255,255,0.95);
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,.3);
}
h2{
    text-align:center;
    color:#5D4037;
}

input, select, textarea{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    background:#5D4037;
    color:white;
    border:none;
    border-radius:5px;
    margin-top:15px;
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

.success{
    color:green;
    text-align:center;
}

#artisan-fields{
    display:none;
}

/* Responsive */
@media(max-width:768px){

    body{
        padding:15px;
    }

    .container{
        width:100%;
    }

    input,
    select,
    textarea{
        font-size:16px;
    }
}
</style>
</head>
<body>

<div class="container">

    <h2>Create Account</h2>

    <?php if(isset($error)) { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <?php if(isset($success)) { ?>
        <p class="success"><?php echo $success; ?></p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="full_name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="text" name="phone" placeholder="Phone Number" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="password" name="confirm_password" placeholder="Confirm Password" required>

        <select name="role" id="role" required onchange="toggleFields()">
            <option value="">Select Role</option>
            <option value="customer">Customer</option>
            <option value="artisan">Artisan</option>
        </select>

        <!-- Artisan Fields -->
        <div id="artisan-fields">

        <select name="skill">
             <option value="">Select Your Skill</option>
             <option value="Electrician">Electrician</option>
             <option value="Plumber">Plumber</option>
             <option value="Carpenter">Carpenter</option>
             <option value="Mason">Mason</option>
             <option value="Welder">Welder</option>
             <option value="Painter">Painter</option>
             <option value="Tailor">Tailor</option>
             <option value="Mechanic">Mechanic</option>
             <option value="Hairdresser">Hairdresser</option>
             <option value="Barber">Barber</option>
             <option value="Tile Installer">Tile Installer</option>
             <option value="POP Ceiling Installer">POP Ceiling Installer</option>
             <option value="Air Conditioner Technician">Air Conditioner Technician</option>
             <option value="Refrigerator Technician">Refrigerator Technician</option>
             <option value="CCTV Installer">CCTV Installer</option>
             <option value="Solar Panel Installer">Solar Panel Installer</option>
             <option value="Computer Technician">Computer Technician</option>
             <option value="Furniture Maker">Furniture Maker</option>
             <option value="Interior Decorator">Interior Decorator</option>
        </select>
            <input type="text" name="experience" placeholder="Years of Experience">

            <input type="text" name="location" placeholder="Location">

            <textarea name="description" placeholder="Describe Yourself"></textarea>

            <input type="file" name="profile_image">

        </div>

        <button type="submit">Register</button>
        
<div style="display:flex; gap:10px; margin-top:15px;">

    <a href="index.php" style="
        flex:1;
        text-align:center;
        text-decoration:none;
        background:#6c757d;
        color:white;
        padding:12px;
        border-radius:5px;
    ">
        Home
    </a>

    <a href="login.php" style="
        flex:1;
        text-align:center;
        text-decoration:none;
        background:#28a745;
        color:white;
        padding:12px;
        border-radius:5px;
    ">
        Login
    </a>

</div>

    </form>

</div>

<script>

function toggleFields(){

    let role = document.getElementById("role").value;
    let artisanFields = document.getElementById("artisan-fields");

    if(role === "artisan"){
        artisanFields.style.display = "block";
    }else{
        artisanFields.style.display = "none";
    }
}

</script>

</body>
</html>