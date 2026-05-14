<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indexed Array</title>
</head>
<body>
    <h2>Indexed Array Sorting</h2>
    <form action="" method="post">
        Enter Numbers:
        <input type="text" name="numbers"><br>
        <input type="submit" value="Sort" name="sort" id=""><br>
    </form>
    <?php
    if(isset($_POST['numbers'])){
        $numbers=explode(",",$_POST['numbers']);

        sort($numbers);
        echo "<h2>Ascending Order<br></h2>";
        foreach($numbers as $num){
            echo "$num ";
        }

        rsort($numbers);
        echo "<h2>Descending Order<br></h2>";
        foreach($numbers as $num){
            echo "$num ";
        }
    }
    ?>
</body>
</html>