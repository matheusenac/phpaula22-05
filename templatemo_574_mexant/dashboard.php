<?php 
    session_start();
    if(!isset($_SESSION['user'])){
        header("Location:index.html");
        exit();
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
    <span>Bem vindo <?php echo $_SESSION['user']?></span>
    <a href="logout.php">Sair</a>
</body>
</html>