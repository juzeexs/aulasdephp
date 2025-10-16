<?php
 class cachorro {
    public $nome;
    public $raca;
    public $idade;

    public function __construct($nome, $raca, $idade) {
        $this->nome = $nome;
        $this->raca = $raca;
        $this->idade = $idade;
    }

    public function apresentar () {
        echo "Olá! Eu sou o {$this->nome}.<br>";
    }
 }

 $meu_cachorro = new cachorro("Rex", "Pastor Alemão", 5);
 $outro_cachorro = new cachorro("Bolinha", "Poodle", 2);

 $meu_cachorro->apresentar();
 $outro_cachorro->apresentar();
?>