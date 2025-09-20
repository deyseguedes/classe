<?php

class SimpleClass {
    public $var = 'um valor padrão';

    public function displayVar() {
        echo $this->var;
    }
}
//é isso aqui que faz instanciar a minha classe criando o meu objeto
//não é um bicho de sete cabeças
$intancia = new SimpleClass();
$intancia->displayVar();
echo "<br>";

//$this -> faz referencia ao objeto atual da classe
