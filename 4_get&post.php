<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- if you want to use get method, you can see the data in url, but if you want to use post method, you can't see the data in url -->
    <!-- <form action="4_get&post.php" method=get>
        <label>username</lable>
        <input type="text" name="username">
        <br>
        <label>password</lable>
        <input type="password" name="password">
        <br>
        <input type="submit" value="submit">

    </form> -->

    <form action="4_get&post.php" method=post>
        <label>username</lable>
        <input type="text" name="username">
        <br>
        <label>password</lable>
        <input type="password" name="password">
        <br>
        <input type="submit" value="submit">
        <br>
    </form>
</body>
</html>


<?php
    echo $_POST["username"];
    echo "<br>";
    echo $_POST["password"];

?>