<?php

class Pessoa{
    protected $nome;
    protected $email;
    protected $tipo;
    protected $idade;
    protected static $pessoas = [];


    public function __construct($nome, $email, $idade, $tipo)
    {
        $this->nome = $nome;
        $this->email = $email;
        $this->idade = $idade;
        $this->tipo = $tipo;
    }

    public function adicionarPessoa(){
        self::$pessoas[] = $this;
    }

   /* public static function listarPessoas(){
        echo "<h3>Lista de Pessoas:<h3>";
        foreach(self::$pessoas as $pessoa){
            $pessoa->exibirInfo();
        }
    }
*/
    
    
    public static function listarPessoas() {
        return self::$pessoas;
    }
    
    public static function buscarPorNome($nome){
        foreach(self::$pessoas as $pessoa){
            if ($pessoa->nome === $nome){
                return $pessoa;
            }
        }

        return null;
    }

    public function maiorDeIdade(){
        return $this->idade >= 18;
    }

    public function getNome(){
        return $this->nome;
    }

    public function getEmail(){
        return $this->email;
    }

    public function getIdade(){
        return $this->idade;
    }

    public function getTipo(){
        return $this-> tipo;
    }

    public function setNome($nome){
        $this-> nome = $nome;
    }

    public function setEmail($email){
        $this->email = $email;
    }

    public function setIdade($idade){
        $this-> idade = $idade;
    }

    public function setTipo($tipo){
        $this->tipo = $tipo;
    }

    public function exibirInfo(){
        echo "Nome: $this->nome<br>";
        echo "Email: $this->email<br>";
        echo "Idade: $this->idade<br>";
        echo "Tipo: $this->tipo<br>";
    }
}

?>