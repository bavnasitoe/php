<?php

class Admin extends Funcionario{
    private $bonus;

    public function __construct($nome, $email, $idade, $tipo, $cargo, $bonus)
    {
        parent::__construct($nome, $email, $idade, $tipo, $cargo);
        $this->bonus = $bonus;
    }

    public function calcularSalario()
    {
        return 5000 + $this->bonus;
    }

    public function exibirInfo()
    {
        parent::exibirInfo()."Bonus: {$this->bonus}";
    }
}

?>