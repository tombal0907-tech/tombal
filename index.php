<?php

$inmatat_lösenord = $_GET["password"];
$rätt_lösenord = "ABC123_";
session_start();
$namn = "";
if(isset($_SESSION["logged_in"])){
    $namn = $_SESSION["name"];
    echo "välkomen $namn";
} else {
    $namn = $_GET["name"];
    $inmatat_lösenord = $_GET["password"];
    if(isset($_GET["password"])) {
        if($inmatat_lösenord == $rätt_lösenord){
            $_SESSION["logged_in"] = true;
            $_SESSION["name"] = $namn;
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