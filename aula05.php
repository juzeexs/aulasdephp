<?php
 class Pessoa {
    public $nome;
    public $idade;

    public function __construct($nome, $idade) {
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function apresentar() {
        echo "Olá! Eu sou {$this->nome} e tenho {$this->idade} anos.<br>";
    }
 }

    $pessoa1 = new Pessoa("João", 25);
    $pessoa2 = new Pessoa("Maria", 30);

    $pessoa1->apresentar();
    $pessoa2->apresentar();


    class Carro {
        public $marca;
        public $modelo;
        public $ano;

        public function __construct($marca, $modelo, $ano) {
            $this->marca = $marca;
            $this->modelo = $modelo;
            $this->ano = $ano;
        }

        public function exibirinfo(){
            echo "Carro: {$this->marca} {$this->modelo}, Ano: {$this->ano}<br>";
        }
    }

    $carro1 = new Carro("Toyota", "Corolla", 2020);
    $carro2 = new Carro("Honda", "Civic", 2019);

    $carro1->exibirinfo();
    $carro2->exibirinfo();
?>