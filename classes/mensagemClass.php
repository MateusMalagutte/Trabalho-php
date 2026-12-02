<?php

class Mensagem
{
    private $id_mensagem;
    private $remetente_id;
    private $destinatario_id;
    private $assunto;
    private $conteudo;
    private $lida;
    private $data_envio;
    private $data_atualizacao;

    public function __construct(
        $remetente_id,
        $destinatario_id,
        $assunto,
        $conteudo,
        $lida = false,
        $id_mensagem = null,
        $data_envio = null,
        $data_atualizacao = null
    ) {
        $this->id_mensagem = $id_mensagem;
        $this->remetente_id = $remetente_id;
        $this->destinatario_id = $destinatario_id;
        $this->assunto = $assunto;
        $this->conteudo = $conteudo;
        $this->lida = $lida;
        $this->data_envio = $data_envio;
        $this->data_atualizacao = $data_atualizacao;
    }

    public function getIdMensagem() { return $this->id_mensagem; }
    public function getRemetenteId() { return $this->remetente_id; }
    public function getDestinatarioId() { return $this->destinatario_id; }
    public function getAssunto() { return $this->assunto; }
    public function getConteudo() { return $this->conteudo; }
    public function isLida() { return $this->lida; }
    public function getDataEnvio() { return $this->data_envio; }
    public function getDataAtualizacao() { return $this->data_atualizacao; }

    public function setIdMensagem($id_mensagem) { $this->id_mensagem = $id_mensagem; }
    public function setRemetenteId($remetente_id) { $this->remetente_id = $remetente_id; }
    public function setDestinatarioId($destinatario_id) { $this->destinatario_id = $destinatario_id; }
    public function setAssunto($assunto) { $this->assunto = $assunto; }
    public function setConteudo($conteudo) { $this->conteudo = $conteudo; }
    public function setLida($lida) { $this->lida = $lida; }
    public function setDataEnvio($data_envio) { $this->data_envio = $data_envio; }
    public function setDataAtualizacao($data_atualizacao) { $this->data_atualizacao = $data_atualizacao; }
}
?>
