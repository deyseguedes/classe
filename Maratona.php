<?php

class Maratona {
    public $dataInicial; 
    public $local;
   
    public function iniciar() {
        return "Maratona de 24 horas de programação dia " . $this->dataInicial . " local " . $this->local;
    }

    
}

// Exemplo de uso
$maratona = new Maratona();
$maratona->dataInicial = "18/10/2025 e 19/10/2025";
$maratona->local = "Ufrb Cetens feira de Santana - BA";
echo $maratona->iniciar();
echo "<br>";

echo "<hr>";

echo "<br>";
echo "Desafio 24 horas de programação é um evento que reúne programadores de todos os níveis de habilidade para um período intenso de codificação, colaboração e aprendizado. Durante essas 24 horas, os participantes trabalham em projetos individuais ou em equipe, enfrentando desafios técnicos e criativos. O objetivo é promover a inovação, o desenvolvimento de habilidades e a troca de conhecimentos entre os participantes. O evento geralmente inclui palestras, workshops e sessões de mentoria para ajudar os programadores a aprimorar suas habilidades e expandir suas redes profissionais.";
echo "<br>";
echo "<hr>";

echo "Vem ser Code!";