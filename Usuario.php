<?php

class Usuario {
    public $nome;
    public $email;
    public $senha;

    public function cadastrar() {
        echo "Usuário " . $this->nome . " cadastrado com sucesso!";
    }

    public function login() {
        if (empty($this->email) || empty($this->senha)) {
            return "Erro: Email e senha são obrigatórios para login.";
        }
        echo "Usuário " . $this->nome . " <br> logado com sucesso!";
    }

    public function logout() {
        echo "Usuário " . $this->nome . " deslogado com sucesso!";
    }

    protected $parametro1;

    public function setParametro1($parametro) {
        if (isset($parametro) && $parametro === 1) {
            return "<br> Usuario Admin";
        } else {
            return "Nenhum parâmetro foi recebido.";
        }
    }
    

    //public -> pode ser acessado de qualquer lugar
    //private -> só pode ser acessado dentro da própria classe
    //protected -> pode ser acessado dentro da própria classe e por classes filhas

    //como acessar o private -> criar métodos públicos para acessar os atributos privados (getters e setters)

    public function getNome() { //método get para obter o valor do atributo nome
        return $this->nome;
    }

    public function setNome($nome) { //método set para definir o valor do atributo nome
        $this->nome = $nome;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getSenha() {
        return $this->senha;
    }

    public function setSenha($senha) {
        $this->senha = $senha;
    
    }

    //como acessar o protected -> criar uma classe filha que herda da classe pai 
    //e criar métodos públicos para acessar os atributos protegidos (getters e setters)
    //classe filha = extends Usuario
    //classe pai = Usuario
}

// Exemplo de uso
$usuario = new Usuario();
$usuario->setNome("João");
$usuario->setEmail("joao@example.com");
$usuario->setSenha("senha123");
$usuario->setparametro1(1);

echo $usuario->getNome();

echo "<br>";
echo $usuario->getEmail();
echo "<br>";
echo $usuario->getSenha();
echo "<br>";
echo $usuario->cadastrar();
echo "<br>";
echo $usuario->login();
echo "<br>";
echo $usuario->logout();
echo "<br>";
