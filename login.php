<?php
session_start();
if(isset($_POST['username'])){
    $_SESSION['username']=$_POST['username'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Created</title>
</head>
<body>
    <h2>Session Created</h2><br>
    <a href="welcome.php">Go to Welcome Page</a>
</body>
</html>