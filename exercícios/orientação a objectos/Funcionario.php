<?php

require_once'Autenticacao.php';

abstract class Funcionario extends Pessoa implements Autenticacao{
    private $cargo;

    public function __construct($nome, $idade, $email, $tipo, $cargo){
        parent::__construct($nome, $idade,  $email, $tipo);
        $this->cargo = $cargo;
    }
   
    public function exibirInfo(){
        return parent::exibirInfo()." Cargo: {$this->cargo}";
    }

    abstract public function calcularSalario();

    public function getCargo(){
        return $this->cargo;
    }

    public function setCargo($cargo){
        $this->cargo = $cargo;
    }

    public function autenticar($senha)
    {
        return $senha ==="1234";
    }
}