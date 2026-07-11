<?php
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check user
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {

            // Check artisan approval
            if ($user['role'] == "artisan" && $user['status'] == "pending") {

                $error = "Your artisan account is still pending approval.";

            } else {

                // Create session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['status'] = $user['status'];
                // Redirect based on role
                if ($user['role'] == "customer") {

                header("Location: customer_dashboard.php");
                exit();

                } elseif ($user['role'] == "artisan") {

                 header("Location: artisan_dashboard.php");
                 exit();
                }
            }

        } else {

            $error = "Invalid password!";
        }

    } else {

        $error = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>

body{
    font-family:Arial, sans-serif;
    background:linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)),
               url("uploads/images/hero.jpg");
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
    margin:0;
    padding:0;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:90%;
    max-width:400px;
    background:rgba(255,255,255,0.95);
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,.3);
}
h2{
    text-align:center;
    color:#5D4037;
}

input{
    width:100%;
    padding:12px;
    margin-top:15px;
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
    margin-top:20px;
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

.link{
    text-align:center;
    margin-top:15px;
}

.link a{
    color:#5D4037;
    text-decoration:none;
}
.home-btn{
    display:inline-block;
    margin-top:15px;
    background:#5D4037;
    color:white !important;
    padding:10px 25px;
    border-radius:5px;
    text-decoration:none;
    transition:.3s;
}

.home-btn:hover{
    background:#3E2723;
}

@media(max-width:768px){

    .container{
        width:95%;
        margin:40px auto;
    }
}

</style>
</head>
<body>

<div class="container">

    <h2>User Login</h2>

    <?php if(isset($error)) { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>

    </form>

    <div class="link">
        <p>Don't have an account? <a href="signup.php">Register</a></p>
    </div>
    <div class="link">
    <a href="index.php" class="home-btn">← Back to Home</a>
    </div>

</div>

</body>
</html>