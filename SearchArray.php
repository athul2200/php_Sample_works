<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Searching</title>
</head>
<body>
    <h2>Array Searching</h2>
    <form action="" method="post">
        Enter Numbers :
        <input type="text" name="numbers" id=""><br>
        Enter Number to Search :
        <input type="text" name="search" id=""><br>
        <input type="submit" value="Search" name="submit" id="">
    </form>
    <?php
    if(isset($_POST['submit'])){
        $numbers=explode(",",$_POST['numbers']);
        $search=$_POST['search'];

        echo "<h2>Array Elements<br></h2>";
        foreach($numbers as $num){
            echo "$num ";
        }
        echo "<br>";
        if(in_array($search,$numbers)){
            echo "Element $search Found";
        }else{
            echo "Element $search not Found";
        }
    }
    ?>
</body>
</html>