<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="5_math_function.php" method=post>
        <label>num</label>
        <input type="text" name="num">
        <br>
        <input type = "submit" value = "submit">
        <br>
    </form>
    
</body>
</html>

<?php
    $num = $_POST["num"];
    $total = null;
    // absolute value
    $total = abs($num);
    echo "the absolute value of $num is {$total}";

    // round
    $total = round($num);
    echo "<br>the round value of $num is {$total}";
    // floor
    $total = floor($num);
    echo "<br>the floor value of $num is {$total}";
    // ceil
    $total = ceil($num);
    echo "<br>the ceil value of $num is {$total}";
    // power
    $total = pow($num, 2);
    echo "<br>the power value of $num is {$total}";
    // square root
    $total = sqrt($num);
    echo "<br>the square root value of $num is {$total}";
    // max
    $total = max($num, 10);
    echo "<br>the max value of $num and 10 is {$total}";
    // min
    $total = min($num, 10);
    echo "<br>the min value of $num and 10 is {$total}";
    // pi
    $total = pi();
    echo "<br>the value of pi is {$total}";
    // random
    $total = rand();
    echo "<br>the random value is {$total}";
    // random 1 to 100
    $total = rand(1, 100);
    echo "<br>the random value between 1 and 100 is {$total}";


?>