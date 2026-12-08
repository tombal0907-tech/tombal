
<?php

$namn = "Tomas";
$ålder = 17;

echo $namn;
$namn = $_GET["name"];
$ålder = $_GET["ålder"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Välkomen <?php echo $namn; ?> </h1>
    <h1>Du är <?php echo $ålder; ?> år gammal.</h1>
</body>
</html>