<?php
    function logar($conexao, $tabela, $nome, $senha){
        $sql = "SELECT nome, senha, id_usuario FROM $tabela";
        $resultado = $conexao->query($sql);
        $encontrou = "false";
        while($row = $resultado->fetch_assoc()){
            if($nome == $row['nome'] && $senha == $row['senha']){
                $_SESSION['nome'] = $nome;
                $_SESSION['senha'] = $senha;
                $_SESSION['id'] = $row['id_usuario'];
                $econtrou = "true";
            header("location:paginaInicial.php");
            exit();
            }
        }
        if($encontrou == "false"){
            echo "Login inválido";
        }
    }

    function registrar($conexao, $tabela, $vetorAssociativo){
    $colunas = implode(", ", array_keys($vetorAssociativo));

    $valores = array_map(function($valor){
        return "'". $valor . "'";
    }, array_values($vetorAssociativo));
    $valores = implode(", ", $valores);

        $sql = "INSERT INTO $tabela($colunas)
        VALUES ($valores)";

        if($conexao->query($sql) === TRUE){
            echo "Registro criado com sucesso!!!";
        }else{
            echo "Error: ". $sql;
        }
    }

    function verificarVariaveis($nome,$senha){
        if(!isset($nome) && !isset($senha)){
            header("location:index.php");
            exit();
        }
    }

     function mostrar($conexao, $tabela){
        
        $sql = "SELECT * FROM $tabela";
        
        $resultado = $conexao->query($sql);

        while($linha = $resultado->fetch_assoc()){
            foreach($linha as $coluna => $valor){
                echo $coluna . ": ". $valor ."<br>";
            }
            echo "<br>";
        }
    }
?>