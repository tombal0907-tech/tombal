<?php
session_start();
$correctPassword = "ABC123_";
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $POST["password"];
    if($password == $correctPassword) {
        $_SESSION["logged_in"] = true;
        $_SESSION["username"] = $username;
        }
    }
if/(isset($_SESSION["logged_in"])) {
    $username = $_SESSION["username"];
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

    <?php if(isset($_SESSION["logged_in"])): ?>
        <h1>
            Välkomen, <php echo $username; ?>
        </h1>
     <?php if(!isset($_SESSION["logged_in"])): ?>
         <?php endif; ?>
        <form action="index.php" method="POST">
            <input type="text" name="username">
            <input type="password" name="password">
            <buttom type="submit">LOGGA IN</button>
     </form>
    <?php endif; ?>
</body>
</html>