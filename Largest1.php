<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Largest</title>
</head>
<body>
    <h2>Largest Of Three Numbers</h2>
    <form action="" method="post">
        Number 1:<input type="text" name="num1" id=""><br>
        Number 2:<input type="text" name="num2" id=""><br>
        Number 3:<input type="text" name="num3" id=""><br>
        <input type="submit" name="find" value="Check" id="">
    </form>
    <?php
    if(isset($_POST['find'])){
        $n1=$_POST['num1'];
        $n2=$_POST['num2'];
        $n3=$_POST['num3'];

        if($n1>$n2 && $n1>$n3){
            echo "Largest Number is <b>$n1</b>";
        }elseif($n2>$n1 && $n2>$n3){
            echo "Largest Number is <b>$n2</b>";
        }else{
            echo "Largest Number is <b>$n3</b>";
        }
    }
    ?>
</body>
</html>