<?php
    $capitals = array("USA" => "Washington D.C.", 
                      "France" => "Paris", 
                      "Japan" => "Tokyo");
    
    echo $capitals["USA"];
    echo "<br><br>";
    $capitals["USA"] = "New York"; // updates the value of the key "USA"
    $capitals["Germany"] = "Berlin"; // adds a new key-value pair to the array
    array_pop($capitals); // removes the last key-value pair from the array
    array_shift($capitals); // removes the first key-value pair from the array

    foreach($capitals as $key => $value){
        echo "The capital of $key is $value.";
        echo "<br>";
    }

    echo "<br>";
    $keys = array_keys($capitals); // returns an array of all the keys in the associative array
    $values = array_values($capitals); // returns an array of all the values in the associative array

    foreach($keys as $key){
        echo $key;
        echo "<br>";
    }
    echo "<br>";
    foreach($values as $value){
        echo $value;
        echo "<br>";
    }
?>