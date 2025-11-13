<?php
session_start();
include("datacon.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['login-email'];
    $password = $_POST['login-password'];

    $query = "SELECT * FROM users_system WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            header("Location: welcome.php");
            exit;
        } else {
            echo "Incorrect Password.";
        }
    } else {
        echo "No user found with this email.";
    }

    mysqli_close($conn);
}
?>
