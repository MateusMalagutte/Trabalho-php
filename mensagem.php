<?php
    session_start();

    require_once('conexao.php');
    require_once('classes/mensagemClass.php');
    require_once('classes/usuarioClass.php');

    if (!isset($_SESSION['usuario'])) {
        header('Location: index.php');
        exit();
    }

    function enviarMensagem($mensagem) {
        global $conn;

        $remetenteId = $mensagem->getRemetenteId();
        $destinatarioId = $mensagem->getDestinatarioId();
        $assunto = $mensagem->getAssunto();
        $conteudo = $mensagem->getConteudo();
        $lida = $mensagem->isLida() ? 1 : 0;
        $dataEnvio = date('Y-m-d H:i:s');

        $sql = "INSERT INTO `mensagens`(`remetente_id`, `destinatario_id`, `assunto`, `conteudo`, `lida`, `data_envio`) " .
        "VALUES ('$remetenteId', '$destinatarioId', '$assunto', '$conteudo', '$lida', '$dataEnvio')";

        if ($conn->query($sql) === TRUE) {
            return true;
        } else {
            return false;
        }
    }

    function consultarUsuario($email) {
        global $conn;

        $sql = "SELECT * FROM usuarios WHERE email = '$email'";
        $resultado = $conn->query($sql);

        if ($resultado->num_rows > 0) {
            $dadosUsuario = $resultado->fetch_assoc();
            return montarUsuario($dadosUsuario);
        }

        return null;
    }

    function consultarUsuarioPorId($idUsuario) {
        global $conn;

        $sql = "SELECT * FROM usuarios WHERE id_usuario = '$idUsuario'";
        $resultado = $conn->query($sql);

        if ($resultado->num_rows > 0) {
            $dadosUsuario = $resultado->fetch_assoc();
            return montarUsuario($dadosUsuario);
        }

        return null;
    }

    function consultarMensagensRecebidas($idUsuario) {
        global $conn;

        $sql = "SELECT mensagens.*, usuarios.nome AS nomeRemetente FROM mensagens " .
        "INNER JOIN usuarios ON mensagens.remetente_id = usuarios.id_usuario " .
        "WHERE mensagens.destinatario_id = '$idUsuario' " .
        "ORDER BY mensagens.data_envio DESC";

        return $conn->query($sql);
    }

    function criarCampoMensagem($idDestinatario, $nomeDestinatario) {
        echo '<h3>Nova mensagem para ' . htmlspecialchars($nomeDestinatario) . '</h3>' .
            '<form action="" method="post">' .
            '<input type="hidden" name="idDestinatario" value="' . $idDestinatario . '">' .
            '<span>Informe o assunto:</span>' .
            '<input type="text" name="assunto" required>' .
            '<span>Informe a mensagem:</span>' .
            '<textarea name="conteudo" required></textarea>' .
            '<button type="submit" name="enviar">Enviar</button>' .
            '</form>';
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensagens</title>
</head>
<body>

    <form action="" method="post">
        <span>Informe o email do usuário para quem deseja mandar a mensagem:</span>
        <input type="text" name="emailDest" required>
        <input type="submit" value="Buscar" name="buscar">
    </form>

    <form action="" method="post">
        <button type="submit" name="verMensagens">Ver mensagens recebidas</button>
    </form>

    <?php

        $destinatarioEncontrado = null;

        if (isset($_POST['buscar'])) {

            $emailDestinatario = $_POST['emailDest'];

            $destinatarioEncontrado = consultarUsuario($emailDestinatario);

            if ($destinatarioEncontrado) {
                criarCampoMensagem($destinatarioEncontrado->getIdUsuario(), $destinatarioEncontrado->getNome());
            } else {
                echo "Usuário não encontrado!";
            }
        }

        if (isset($_POST['enviar'])) {

            $idDestinatario = $_POST['idDestinatario'];
            $assunto = $_POST['assunto'];
            $conteudo = $_POST['conteudo'];

            $destinatarioEncontrado = consultarUsuarioPorId($idDestinatario);

            if ($destinatarioEncontrado) {

                $remetente = $_SESSION['usuario'];

                $mensagem = new Mensagem($remetente->getIdUsuario(), $destinatarioEncontrado->getIdUsuario(), $assunto, $conteudo);

                if (enviarMensagem($mensagem)) {
                    echo "Mensagem enviada com sucesso!";
                } else {
                    echo "Erro ao enviar mensagem!";
                    criarCampoMensagem($destinatarioEncontrado->getIdUsuario(), $destinatarioEncontrado->getNome());
                }

            } else {
                echo "Destinatário não encontrado!";
            }
        }

        if (isset($_POST['verMensagens'])) {

            $usuarioLogado = $_SESSION['usuario'];
            $mensagens = consultarMensagensRecebidas($usuarioLogado->getIdUsuario());

            echo "<h2>Mensagens recebidas</h2>";

            if ($mensagens && $mensagens->num_rows > 0) {

                while ($mensagem = $mensagens->fetch_assoc()) {

                    echo "<h3>" . htmlspecialchars($mensagem['assunto']) . "</h3>";
                    echo "<p><strong>De:</strong> " . htmlspecialchars($mensagem['nomeRemetente']) . "</p>";
                    echo "<p><strong>Mensagem:</strong><br>" . nl2br(htmlspecialchars($mensagem['conteudo'])) . "</p>";
                    echo "<p><strong>Data de envio:</strong> " . htmlspecialchars($mensagem['data_envio']) . "</p>";
                    echo "<hr>";
                }

            } else {
                echo "Você ainda não recebeu nenhuma mensagem.";
            }
        }

    ?>

</body>
</html>
