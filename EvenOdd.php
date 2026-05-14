<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Even Odd</title>
</head>
<body>
    <form action="" method="post">
        Enter Numbers:
        <input type="text" name="numbers"><br>
        <input type="submit" name="find" value="Count" id=""><br>

    </form>
    <?php
    if(isset($_POST['find'])){
        $numbers=explode(",",$_POST['numbers']);
        $even=0;
        $odd=0;

        foreach($numbers as $n){
            if($n%2==0){
                $even++;
            }else{
                $odd++;
            }
        }

        echo "Count of Even Numbers: $even<br>";
        echo "Count of Odd Numbers: $odd";
    }
    ?>
</body>
</html>