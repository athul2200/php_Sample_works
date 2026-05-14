<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Second Largest</title>
</head>
<body>
    <form action="" method="post">
        Enter Numbers:
        <input type="text" name="numbers" id=""><br>
        <input type="submit" name="find" value="Find" id=""><br>
    </form>
    <?php
    if(isset($_POST['find'])){
        $numbers=explode(",",$_POST['numbers']);
        sort($numbers);
        $n=count($numbers);

        echo "Second Largest Number is: ".$numbers[$n-2];
    }
    ?>
</body>
</html>