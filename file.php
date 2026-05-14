<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File</title>
</head>
<body>
    <form action="" method="post">
        Enter Message: <br>
        <textarea name="message" id=""></textarea><br>
        <input type="submit" value="Save to File" name="save"><br>
    </form>
    <?php
    if(isset($_POST['save'])){
        $msg=$_POST['message'];
        $file=fopen("message.txt","w");
        fwrite($file,$msg);
        fclose($file);
    }
    ?>
</body>
</html>