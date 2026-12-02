<?php
session_start();
include "conexao.php";
include "funcoes.php";

    verificarVariaveis($_SESSION['nome'], $_SESSION['senha']);
    if(isset($_POST['upload'])){
        header("location:upload.php");
        exit();
    }
    if(isset($_POST['Mural'])){
        header("location:mural.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
</head>
<body>
    <h1>Bem-Vindo</h1>
    <form method="post">
        Fazer upload de uma foto:
        <input type="submit" value="Upload" name="upload">
    </form>
<br>
    <form method="post">
        Ir para o Mural de Fotos:
        <input type="submit" value="Mural" name="Mural">
    </form>
</body>
</html>