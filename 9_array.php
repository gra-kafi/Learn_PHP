<?php
    $fruits = array("apple", "banana", "orange");
    
    echo "using foreach loop<br><br>";

    foreach($fruits as $fruit){
        echo $fruit;
        echo "<br>";
    }

    echo "<br>";
    echo "using for loop<br><br>";

    array_push($fruits, "grape" , "kiwi"); // adds elements to the end of the array
    array_pop($fruits); // removes the last element of the array
    array_shift($fruits); //removes the first element of the array
    array_unshift($fruits, "mango"); // adds elements to the beginning of the array
    $reversed_array = array_reverse($fruits); // reverses the order of the elements in the array
    for($i=0 ; $i<count($fruits) ; $i++){
        echo $fruits[$i];
        echo "<br>";
    }
    
    echo "<br>";
    for($i=0 ; $i<count($reversed_array) ; $i++){
        echo $reversed_array[$i];
        echo "<br>";
    }



?>