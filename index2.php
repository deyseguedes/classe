<?php

//include -> incluir um arquivo PHP

//require -> usar quando a inclusão do arquivo for obrigatória para o funcionamento do sistema

//include_once -> incluir um arquivo PHP apenas uma vez

//require_once -> usar quando a inclusão do arquivo for obrigatória e garantir que ele seja incluído apenas uma vez

include 'Usuario.php';

$usuario1 = new Usuario();

$usuario1->nome = "João Silva";
$usuario1->email = "joao.silva@example.com";
$usuario1->senha = "senha123";

echo $usuario1->cadastrar();
echo "<br>";


$usuario2 = new Usuario();

$usuario2->nome = "Maria Souza";
$usuario2->email = "maria.souza@example.com";
$usuario2->senha = "senha456";
echo $usuario2->cadastrar();
echo "<br>";