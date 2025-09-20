<?php
include 'Usuario.php';



class Filha extends Usuario {
    public function getParametro1() {
        return $this->parametro1; // Acesso permitido, pois parametro1 é protected
    }
}

// Exemplo de uso
$usuarioFilha = new Filha();
$usuarioFilha->setNome("Maria");
$usuarioFilha->setEmail("maria@example.com");
$usuarioFilha->setSenha("senha456");
$usuarioFilha->setParametro1(1);

echo $usuarioFilha->getNome();
echo "<br>";
echo $usuarioFilha->getEmail();
echo "<br>";
echo $usuarioFilha->getSenha();


//include -> incluir um arquivo PHP
//require -> usar quando a inclusão do arquivo for obrigatória para o funcionamento do sistema