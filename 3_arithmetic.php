<?php
    $num1 = 10;
    $num2 = 5;

    // addition
    $sum = $num1 + $num2;
    echo "The sum of {$num1} and {$num2} is: {$sum}<br>";

    // subtraction
    $difference = $num1 - $num2;
    echo "The difference between {$num1} and {$num2} is: {$difference}<br>";

    // multiplication
    $product = $num1 * $num2;
    echo "The product of {$num1} and {$num2} is: {$product}<br>";

    // division
    if ($num2 != 0) {
        $quotient = $num1 / $num2;
        echo "The quotient of {$num1} divided by {$num2} is: {$quotient}<br>";
    } else {
        echo "Division by zero is not allowed.<br>";
    }

    // power
    $power = $num1 ** $num2;
    echo "{$num1} raised to the power of {$num2} is: {$power}<br>";

    //modulus
    $mod = $num1 % $num2;
    echo "The modulus of {$num1} divided by {$num2} is: {$mod}<br>";



    // increment decrement operators
    $num1++;
    echo "After incrementing, num1 is: {$num1}<br>";
    $num1+=3;
    echo "After adding 3, num1 is: {$num1}<br>";

    $num2--;
    echo "After decrementing, num2 is: {$num2}<br>";
    $num2-=2;
    echo "After subtracting 2, num2 is: {$num2}<br>";



    // operator precedence
    // ()
    // **
    // *, /, %
    // +, -
    

?>