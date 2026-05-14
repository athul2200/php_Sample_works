<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Min,Max,Sum,Avg</title>
</head>
<body>
    <h2>Min,Max,Sum,Avg</h2>
    <form action="" method="post">
        Enter Numbers :
        <input type="text" name="numbers" id=""><br>
        <input type="submit" value="Calculate" name="calc" id=""><br>
    </form>
    <?php
    if(isset($_POST['calc'])){
        $numbers=explode(",",$_POST['numbers']);

        $min=min($numbers);
        $max=max($numbers);
        $sum=array_sum($numbers);
        $avg=$sum/count($numbers);

        echo "Maximum: $max<br>";
        echo "Minimum: $min<br>";
        echo "Sum: $sum<br>";
        echo "Average: $avg";
    }
    ?>
</body>
</html>