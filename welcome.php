<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>
</head>
<body>
    <h2>Welcome Page</h2><br>
    <?php
if(isset($_SESSION['username'])){
    echo "Welcome <b>".$_SESSION['username']."</b>";
}else{
    echo "No active Session Found";
}
?>
<br>
    <a href="logout.php">Logout</a><br>
</body>
</html>