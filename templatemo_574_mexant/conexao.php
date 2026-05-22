<?php
try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=login_php",
        "root",
        "senac"
    );
    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );
    echo "Conectado com sucesso!";
} catch(PDOException $erro) {
    echo "Erro: " . $erro->getMessage();
}
?>