<?php
    session_start();
    include "conexao.php";
    include "funcoes.php";

    verificarVariaveis($_SESSION['nome'], $_SESSION['senha']);

    if(isset($_POST['Enviar'])){
        $imagem = getimagesize($_FILES['foto']['tmp_name']);
        if($imagem == false){
            echo "Aceitamos somente fotos.";
        }else{
         $nomeFoto = uniqid() . ".jpg";

            if($imagem['mime'] == "image/png"){
                $nomeFoto = uniqid() . ".png";
            }
            else if($imagem['mime'] == "image/webp"){
                $nomeFoto = uniqid() . ".webp";
            }
        $destino = "imagens/" . $nomeFoto;
        move_uploaded_file($_FILES['foto']['tmp_name'], $destino);

        $valores = [
            "usuario_id" => $_SESSION['id'],
            "titulo" => $_POST['titulo'],
            "descricao" => $_POST['descricao'],
            "arquivo_imagem" => $nomeFoto,
            "data_upload" => date('Y-m-d')
        ];
        registrar($conn, "fotos", $valores);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotos</title>
</head>
<body>
    <h1>Envio de Fotos</h1>
    <form method="post" enctype="multipart/form-data">
        Título:<br>
        <input type="text" name="titulo" id="" required><br><br>
        Descrição:<br>
        <textarea name="descricao" id="" required></textarea><br><br>
        Escolha sua foto:
        <input type="file" name="foto" id="" required accept="image/*"><br><br>
        <input type="submit" value="Enviar" name="Enviar">
    </form>
</body>
</html>