<?php
session_start();
include "conexao.php";
include "funcoes.php";

    verificarVariaveis($_SESSION['nome'], $_SESSION['senha']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mural</title>
</head>
<body>
    <h1>Mural de Fotos</h1>
    <?php
        mostrar($conn, "fotos");
    ?>
</body>
</html>