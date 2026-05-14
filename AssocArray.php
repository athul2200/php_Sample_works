<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Name and Marks</title>
</head>
<body>
    <form action="" method="post">
        Enter Names:
        <input type="text" name="names"><br>
        Enter Marks:
        <input type="text" name="marks"><br>
        <input type="submit" name="sort" value="SORT" id=""><br>
    </form>
    <?php
    if(isset($_POST['sort'])){
        $name=explode(",",$_POST['names']);
        $mark=explode(",",$_POST['marks']);
        $assocArray=array_combine($name,$mark);
        asort($assocArray);
        echo "Sorted By Marks<br>";
        foreach($assocArray as $name=>$mark){
            echo "$name: $mark<br>";
        }
    }
    ?>
</body>
</html>