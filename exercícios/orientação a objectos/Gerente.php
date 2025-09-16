<?php

require_once'Autenticacao.php';

class Gerente extends Pessoa implements Autenticacao{
    private $departamento;

    public function __construct($nome, $email, $idade, $tipo, $departamento)
    {
        parent::__construct($nome, $email, $idade, $tipo);
        $this->departamento = $departamento;
    }

    public function exibirInfo()
    {
        return parent::exibirInfo()."Departamento: {$this->departamento} <br>";
    }

    public function liderarEquipa(){
        return "A gerente {$this->getNome()} está liderando a equipa do departemento {$this->departamento} <br>.";
    }

    public function autenticar($senha)
    {
        return $senha === "admin123";
    }
}

?>