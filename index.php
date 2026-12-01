<?php
session_start();
include "conexao.php";
include "funcoes.php";   

    if(isset($_POST['Enviar'])){
       logar($conn, "usuarios", $_POST["nome"], $_POST['senha']);
    }
    if(isset($_POST['Cadastrar'])){
        header("location:cadastrar.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
</head>
<body>

    <form action="" method="post">
        Nome:<br>
        <input type="text" name="nome" id=""><br><br>
        Senha:<br>
        <input type="password" name="senha"><br>
        <input type="submit" value="Enviar" name="Enviar">
    </form>
<hr>
<br>
    <form action="" method="post">
        <input type="submit" value="Cadastrar" name="Cadastrar">
    </form>
</body>
</html>