<?php
class Pessoa {
    public $nome;
    public $idade;


    function __construct($nome, $idade){
        $this->nome= $nome;
        $this->idade= $idade;
}
}

class Corredor extends Pessoa {
    public $distancia_corrido;

    function __construct($nome, $idade, $distancia_corrido) {
        parent::__construct($nome, $idade);
        $this->distancia_corrido = $distancia_corrido;
    }

    function correr(){
        echo $this->nome . " está correndo " . $this->distancia_corrido . " km." . "\n";
    }
}

    class Nadador extends Pessoa {
    public $voltas_na_piscina;

    function __construct($nome, $idade, $voltas_na_piscina) {
        parent::__construct($nome, $idade);
        $this->voltas_na_piscina = $voltas_na_piscina;
    }

    function nadar(){
       echo $this->nome . " está nadando " . $this->voltas_na_piscina . " voltas na piscina." . "\n";
    }
}

$corredor = new Corredor("Carlos", 25, 10);
$nadador = new Nadador("Marina", 20, 15);

$corredor->correr();
$nadador->nadar();
?>