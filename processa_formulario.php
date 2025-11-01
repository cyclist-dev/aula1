<?php

$nome = $_POST ['nome'];
$email = $_POST ['email'];
$senha = $_POST ['senha'];
$dataNasc = $_POST ['dataNasc'];
$telefone = $_POST ['telefone'];
$genero = $_POST ['genero'];
$curso = $_POST ['curso'];
$mensagem = $_POST ['mensagem'];
$termos = isset($_POST['termos'])?'Aceito' : 'Não aceito';
$interesses = isset($_POST['interesses']) ? $_POST['interesses'] : array();


//exibir
echo "Nome: $nome<br>";
echo "email: $email<br>";
echo "senha: $senha<br>";
echo "dataNasc: $dataNasc<br>";
echo "telefone: $telefone<br>";
echo "genero: $genero<br>";
echo "curso: $curso<br>";
echo "mensagem: $mensagem<br>";
echo "termos: $termos<br>";

?>