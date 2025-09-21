<?php
class Animal {
    public $nome;
    public $especie;
    public $idade;

    function __construct($nome, $especie, $idade) {
        $this->nome= $nome;
        $this->especie= $especie;
        $this->idade= $idade;
    }

    //metodo genérico q vai ser sobrescrito nas subclasses
    function idadeHumana(){
        return $this->idade;
    }

    function mostrarInfo() {
        echo "Nome: {$this->nome}, Espécie: {$this->especie}, Idade: {$this->idade} anos, ";
        echo "Idade Humana: " . $this->idadeHumana() . " anos" . "\n";
    }
}

class Leao extends Animal {
    public $tamanho_juba;

    function __construct($nome, $idade, $tamanho_juba) {
        parent::__construct($nome, "Leão", $idade);
        $this->tamanho_juba = $tamanho_juba;
    }

    function rugir(){
        echo $this->nome . " está rugindo" . "\n";
    }

    function idadeHumana(){
        return $this->idade * 4;
    }

    function mostrarInfo(){
        parent::mostrarInfo();
    echo "Tamanho da Juba: {$this->tamanho_juba} cm." . "\n" . "\n";
    }
}

class Elefante extends Animal {
    public $comprimento_tromba;

    function __construct($nome, $idade, $comprimento_tromba) {
        parent::__construct($nome, "Elefante", $idade);
        $this->comprimento_tromba = $comprimento_tromba;
    }

    function trombetar(){
        echo $this->nome . " está trombetando" . "\n";
    }

    function idadeHumana(){
        return $this->idade * 3;
    }

    function mostrarInfo(){
        parent::mostrarInfo();
        echo "Comprimento da Tromba: {$this->comprimento_tromba} metros" . "\n" . "\n";
}
}

$leao1= new Leao("Simba", 5, 30);
$leao2= new Leao("Mufasa", 8, 45);
$elef1= new Elefante("Dumbo", 10, 2.5);
$elef2 = new Elefante("Ema", 15, 3.2);


$leao1->mostrarInfo();
$leao1->rugir();

$leao2->mostrarInfo();
$leao2->rugir();

$elef1->mostrarInfo();
$elef1->trombetar();

$elef2->mostrarInfo();
$elef2->trombetar()
?>
