<?php

class Vendedor extends Funcionario{
    private $comissao;

    public function __construct($nome, $email, $idade, $tipo, $cargo, $comissao)
    {
        parent::__construct($nome, $email, $idade, $tipo, $cargo);
        $this->comissao = $comissao;
    }

    public function calcularSalario()
    {
        return 3000 + $this->comissao;
    }

    public function exibirInfo()
    {
        parent::exibirInfo(). "Comissao: {$this->comissao}";
    }
}