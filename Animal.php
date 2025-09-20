<?php

class Animal {
    //atributos caracteristicas
    public $nome;
    public $cor;
    public $raca;

    //metodos comportamentos
    public function dorme(){
        return $this->nome . " esta dormindo";
    }

    public function come(){
        return $this->nome . " esta comendo";
    }

   public function fazSom(){
        return $this->nome . " esta fazendo barulho";
    }
}

