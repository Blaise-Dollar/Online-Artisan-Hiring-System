<?php
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE email=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s",$email);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $admin = $result->fetch_assoc();

        if(password_verify($password,$admin['password'])){

            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_email'] = $admin['email'];

            header("Location: admin_dashboard.php");
            exit();

        }else{

            $error = "Incorrect Password.";

        }

    }else{

        $error = "Admin account not found.";

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

body{

background:#f5f5f5;

display:flex;

justify-content:center;

align-items:center;

height:100vh;

}

.login-box{

width:420px;

background:#fff;

padding:35px;

border-radius:12px;

box-shadow:0 5px 15px rgba(0,0,0,.2);

}

.login-box h2{

text-align:center;

margin-bottom:25px;

color:#5D4037;

}

input{

width:100%;

padding:13px;

margin:12px 0;

border:1px solid #ccc;

border-radius:8px;

}

button{

width:100%;

padding:13px;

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

background:#ffebee;

color:red;

padding:12px;

margin-bottom:15px;

border-radius:8px;

text-align:center;

}

.back{

text-align:center;

margin-top:20px;

}

.back a{

text-decoration:none;

color:#5D4037;

font-weight:bold;

}

</style>

</head>

<body>

<div class="login-box">

<h2>Administrator Login</h2>

<?php
if(isset($error)){
echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<input type="email" name="email" placeholder="Email Address" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

<div class="back">

<a href="index.php">← Back to Home</a>

</div>

</div>

</body>

</html>