<?php
session_start();
include "conexao.php";
include "funcoes.php";

if(isset($_POST['Enviar'])){
$valores =[
    "nome" => $_POST['nome'],
    "email" => $_POST['email'],
    "senha" => $_POST['senha'],
    "data_cadastro" => date('Y-m-d')
];
    registrar($conn, "usuarios", $valores);
    }
    if(isset($_POST['Voltar'])){
        header("location:index.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar</title>
</head>
<body>
   <h1>Cadastrar um novo usuário</h1>
   <form action="" method="post">
    Nome:<br>
    <input type="text" name="nome" required><br><br>
    Email:<br>
    <input type="email" name="email" id="" required><br><br>
    Senha:<br>
    <input type="text" name="senha" id="" required><br>
    <input type="submit" value="Enviar" name="Enviar">
   </form> 
<br><br>
   <form action="" method="post">
        <input type="submit" value="Voltar" name="Voltar">
   </form>
</body>
</html>