<?php

    $name = "kafi";
    $age = 24;
    $gpa = 3.5;
    $ammount = 10000;
    $employed = true;
    $offline = false;

    echo $name;
    echo "<br>";
    echo "Hello {$name}<br>";
    echo "You are {$age} years old<br>";
    echo "your gpa is {$gpa}";
    echo "<br>";
    echo "you have \${$ammount} taka<br>";
    echo "you are employed {$employed}";
    echo "<br>";

    // false value doesnt show in the output
    echo "you are offline {$offline}";

?>