<?php

/**
 * classe = planta, da arquitetura
 *  - atributos = caracteristicas
 *  - metodos = comportamentos
 * 
 * objeto = casa, instancia da classe
 *  - valores dos atributos
 * 
 * boa pratica sempre que tiver uma classe criar um arquivo com o mesmo nome
 *  - nome do arquivo com a primeira letra maiuscula
 */

include 'Animal.php';

$animal1 = new Animal();
$animal1->nome = "Rex";
$animal1->cor = "Marrom";
$animal1->raca = "Labrador";
echo $animal1->come();
echo "<br>";
echo $animal1->dorme();
echo "<br>";
echo $animal1->cor;
echo "<br>";
echo $animal1->raca;
echo "<br>";
//print_r($animal1);

var_dump($animal1);

echo "<hr>";

$animal2 = new Animal();
$animal2->nome = "Mimi";
$animal2->cor = "Branco";
$animal2->raca = "Persa";
echo $animal2->come();
echo "<br>";
echo $animal2->dorme();
echo "<br>";
echo $animal2->cor;
echo "<br>";
echo $animal2->raca;
echo "<br>";
echo $animal2->fazSom();
echo "<hr>";
var_dump($animal2);


$animal3 = new Animal();