<?php

class Login {
    private $usuario;
    private $senha;

    public function __construct($usuario, $senha) {
        $this->usuario = $usuario;
        $this->senha = $senha;
    }

    public function autenticar() {
        if ($this->usuario === 'admin' && $this->senha === '1234') {
            return true;
        }
        return false;
    }
}

// Exemplo de uso
$login = new Login('admin', '1234');
if ($login->autenticar()) {
    echo "Login bem-sucedido!";
    header("Location: index.php");
    
} else {
    echo "Falha no login.";
}
