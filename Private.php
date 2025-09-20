<?php

class Produto {
    private $nome;
    private $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function setNome($nome) { //método set para definir o valor do atributo nome
        $this->nome = $nome;
    }

    public function setPreco($preco) { //método set para definir o valor do atributo preco
        $this->preco = $preco;
    }
}

$livro = new Produto("Livro de PHP", 29.90);
echo "Produto: " . $livro->getNome() . " - Preço: R$ " . $livro->getPreco();
echo "<br>";

$livro->setPreco(24.90);
echo "Produto: " . $livro->getNome() . " - Preço: R$ " . $livro->getPreco();