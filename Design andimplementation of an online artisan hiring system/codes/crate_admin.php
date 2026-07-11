<?php
require 'db_connect.php';

$name = "System Administrator";
$email = "admin@gmail.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$sql = "INSERT INTO admin(full_name,email,password)
VALUES(?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss",$name,$email,$password);

if($stmt->execute()){
    echo "Admin account created successfully.";
}else{
    echo "Error: ".$conn->error;
}
?>