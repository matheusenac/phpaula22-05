
<?php
session_start();
require_once("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT cod, username, password FROM users WHERE username = :username ;");
    $stmt -> bindParam("username",$username,PDO::PARAM_STR);
    $stmt -> execute();

    $resultado = $stmt -> fetch(PDO::FETCH_ASSOC);

    if ($resultado) {
        if ($password == $resultado['password']) {
            $_SESSION['user'] = $username;
            header('Location:dashboard.php');
            exit();
        } else {
            echo "Senha Inválida";
        }
    } else {
        echo "Usuário não cadastrado";
    }
}
?>