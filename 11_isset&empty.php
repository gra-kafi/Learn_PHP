<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="11_isset&empty.php" method="post">
        <label>Username:</label>
        <input type="text" name="username">
        <label>password:</label>
        <input type="password" name="password">
        <input type="submit" name="login" value="login">
    </form>
</body>
</html>


<?php
    //isset() function checks if a variable is set and is not NULL
    //empty() function checks if a variable is empty (i.e., it has no value or is NULL)

    /*
    $username = "kafi";

    if(isset($username)){
        echo "variable is set";
    }
    else{
        echo "variable is not set";
    }

    echo "<br><br>";
    if(empty($username)){
        echo "variable is empty";
    }
    else{
        echo "variable is not empty";
    }
    */

    // foreach($_POST as $key => $value){
    //     echo "$key : $value";
    //     echo "<br>";
    // }

    if(isset($_POST["login"])){
        $username = $_POST["username"];
        $password = $_POST["password"];
        if(empty($username)){
            echo "username is missing";
        }
        else if(empty($password)){
            echo "password is missing";
        }
        else{
            echo "hello {$username}";
        }
    }

?>