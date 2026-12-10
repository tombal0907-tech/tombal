<?php

$inmatat_lösenord = $_GET["password"];
$rätt_lösenord = "ABC123_";
session_start();

if(isset($_SESSION["logged_in"])){
    echo "Du är inloggad";
} else {
    if(isset($_GET["password"])) {
        if($inmatat_lösenord == $rätt_lösenord){
            $_SESSION["logged_in"] = true;
        } else {
            echo "fel lösenord";
        }
    } else {
        echo "vänligen skriv in dit lösenord";
    }
}


?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>