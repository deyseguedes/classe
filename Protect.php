<?php

class Protect {
    protected $dadoProtegido = "Este é um dado protegido";

    protected function mostrarDadoProtegido() {
        return $this->dadoProtegido;
    }
    
    public function acessarDadoProtegido() {
        return $this->mostrarDadoProtegido();
    }

    protected $dadoProtegido2 = 1;
    public function administrador($num) {
        if ($this->dadoProtegido2 === 1){
            return "Acesso de administrador concedido";
        }
        return "Acesso de administrador negado";
    }
}

// Exemplo de uso
$protecao = new Protect();
$protecao->acessarDadoProtegido();


echo $protecao->acessarDadoProtegido();
echo "<br>";
if (isset($protecao->dadoProtegido)) {
    
} else {
    echo "Não é possível acessar o dado protegido diretamente.";
}
echo $protecao->administrador(1);
echo "<br>";

