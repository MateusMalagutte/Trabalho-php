<?php

class Usuario
{
    private $id_usuario;
    private $nome;
    private $email;
    private $senha;
    private $foto_perfil;
    private $data_cadastro;
    private $data_atualizacao;

    public function __construct(
        $nome,
        $email,
        $senha,
        $foto_perfil = null,
        $id_usuario = null,
        $data_cadastro = null,
        $data_atualizacao = null
    ) {
        $this->id_usuario = $id_usuario;
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
        $this->foto_perfil = $foto_perfil;
        $this->data_cadastro = $data_cadastro;
        $this->data_atualizacao = $data_atualizacao;
    }

    // Getters
    public function getIdUsuario() { return $this->id_usuario; }
    public function getNome() { return $this->nome; }
    public function getEmail() { return $this->email; }
    public function getSenha() { return $this->senha; }
    public function getFotoPerfil() { return $this->foto_perfil; }
    public function getDataCadastro() { return $this->data_cadastro; }
    public function getDataAtualizacao() { return $this->data_atualizacao; }

    // Setters
    public function setIdUsuario($id_usuario) { $this->id_usuario = $id_usuario; }
    public function setNome($nome) { $this->nome = $nome; }
    public function setEmail($email) { $this->email = $email; }
    public function setSenha($senha) { $this->senha = $senha; }
    public function setFotoPerfil($foto_perfil) { $this->foto_perfil = $foto_perfil; }
    public function setDataCadastro($data_cadastro) { $this->data_cadastro = $data_cadastro; }
    public function setDataAtualizacao($data_atualizacao) { $this->data_atualizacao = $data_atualizacao; }
}



function montarUsuario($dados)
{
    return new Usuario(
        $dados['nome'] ?? '',
        $dados['email'] ?? '',
        $dados['senha'] ?? '',
        $dados['foto_perfil'] ?? null,
        $dados['id_usuario'] ?? null,
        $dados['data_cadastro'] ?? null,
        $dados['data_atualizacao'] ?? null
    );
}

?>
