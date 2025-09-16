<?php

require_once'Pessoa.php';
require_once'Funcionario.php';
require_once'Gerente.php';
require_once'Admin.php';
require_once'Vendedor.php';
require_once'Autenticacao.php';


$pessoa = new Pessoa("Bávna", "bavna@gmail.com", 21, "admin");
//$funcionario = new Funcionario("Bávna Sitoe", "bavnasitoe03@gmail.com", 21, "Usuário", "Desenvolvedora");
$gerente = new Gerente("Bávna Sitoe", "sitoebavna@gmail.com", 21, "Admin", "Informática");
$admin = new Admin("Bávna", "bavna03@gmail.com", 21, "usuário", "admin", 10);
$vendedor = new Vendedor("Bávna", "bav@gmail.com", 21, "usuária", "Vendedora", 5);
/*

//$pessoa->exibirInfo(); 

//$pessoa->adicionarPessoa();


Pessoa::listarPessoas();
echo $funcionario->exibirInfo();

*/

echo "\nBuscando a pessoa 'Ana':\n";
$pessoaEncontrada = Pessoa::buscarPorNome("Ana"); if ($pessoaEncontrada){
    echo "Encontrada: Nome: ". $pessoaEncontrada->getNome(). ", Idade: ". $pessoaEncontrada->getIdade()."\n";
}else {
    echo "Pessoa não encontrada.\n";
}

echo $pessoa->exibirInfo() . "<br>";
//echo $funcionario->exibirInfo() . "<br>";
echo $gerente->exibirInfo(). "<br>";
echo $gerente->liderarEquipa(). "<br>";
echo $admin->exibirInfo()."<br>";
echo $vendedor->exibirInfo()."<br>";


//echo $funcionario->autenticar("1235")? "Funcionario autenticado.<br>" : "Falha na autenticação.<br>";
echo $gerente->autenticar("admin123")? "Gerente autenticado.<br>" : "Falha na autenticação.<br>";

$lista = [$pessoa, $admin, $gerente, $vendedor];
foreach($lista as $item){
    echo $item->exibirInfo() . "<br>";
}
?>