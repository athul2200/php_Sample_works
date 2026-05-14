<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maximum and Minimum</title>
</head>
<body>
    <form action="" method="post">
        Enter Numbers:
        <input type="text" name="numbers" id=""><br>
        <input type="submit" name="find" value="Find"><br>
    </form>
    <?php
    if(isset($_POST['find'])){
        $numbers=explode(",",$_POST['numbers']);
        $large=$numbers[0];
        $small=$numbers[0];
        $n=count($numbers);

        for($i=1;$i<$n;$i++){
            if($numbers[$i]>$large){
                $large=$numbers[$i];
            }
        }
        for($i=1;$i<$n;$i++){
            if($numbers[$i]<$small){
                $small=$numbers[$i];
            }
        }
        echo "Largest Number is: $large<br>";
        echo "Smallest Number is: $small";
    }
    ?>
</body>
</html>