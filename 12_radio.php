<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="12_radio.php" method="post">
        <label>
            <input type="radio" name="credit_card" value="visa"> Visa
        </label>
        <label>
            <input type="radio" name="credit_card" value="mastercard"> MasterCard

        </label>
        <label>
            <input type="radio" name="credit_card" value="amex"> American Express
        </label>
        <input type="submit" name="confirm" value="Submit">
    </form>

</body>
</html>

<?php
    if(isset($_POST["confirm"])){
        if(isset($_POST["credit_card"])){
            $card = $_POST["credit_card"];
            echo "you have selected {$card}";
        }
        else{
            echo "please select a credit card";
        }
    }

?>