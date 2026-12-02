<?php

    $conn = new mysqli("localhost","root","","rede_fotos");
    if ($conn->connect_error) {
        die("Conexão falhou: ". $conn->connect_error);
    }
?>