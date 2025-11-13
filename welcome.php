<?php
session_start();
$username = $_SESSION['username'] ?? $_GET['username'] ?? '';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<section class = "wel-sec">  
<?php    
if($username){
    echo "<h1>Welcome , " . htmlspecialchars($username) ."</h1>";
    echo '<a href = "index.php" class="logout-btn">Logout<a/>';
}else{
    echo "<h1> You are not logged in </h1>";
    echo "<script>
       setTimeout(function (){
       window.location.href = 'login.php';
 },2000 ); 
    </script>";
}

?>
</section>   
</body>
</html>