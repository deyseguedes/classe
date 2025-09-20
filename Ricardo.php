<?php

class Ricardo {
    public $email;
    public $senha;

    public function __construct($email, $senha){
        $this->email = $email;
        $this->senha = $senha;
    }
    public function verificar(){
        if($this->email ==="ricardo@example.com" && $this->senha === 12345){
            return true;
        }
        return false;
    
    }
}

$dados = new Ricardo("jeferson@example.com", 12345);
if($dados->verificar()){
    echo "Login realizado com sucesso!";
    header("Location: index.php");
}else{
    echo "Falha no login!";
}
echo "<br>";