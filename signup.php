<?php
include 'datacon.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = trim($_POST['signup-name']);
    $email = trim($_POST['signup-email']);
    $password = trim($_POST['signup-password']);
    $confirmpassword = trim($_POST['signup-confirm-password']);
  
    if($password !== $confirmpassword){
        exit("passwords do not match");
    }

    $checkEmail = "SELECT id FROM users_system WHERE email = '$email'";
    $result = mysqli_query($conn , $checkEmail);
    if(mysqli_num_rows($result) > 0){
        exit("Email exists already");
    }

    $hashedPassword = password_hash($password , PASSWORD_DEFAULT);
    $hashedPassword = mysqli_real_escape_string($conn , $hashedPassword);
    $insertUser = "INSERT INTO  users_system (name , email , password) VALUES('$name' , '$email' ,'$hashedPassword')";
    
    if(mysqli_query($conn , $insertUser)){
        header("Location: welcome.php?username=" . urlencode($name));
        exit;
    }else{
        echo "Error :" . mysqli_error($conn);
    }
}
?>