<?php
class Pessoa {

    public $nome;
    public $cpf;
    public $dt_nasc;

    function __construct($nome, $cpf, $dt_nasc) {
        $this->nome= $nome;
        $this->cpf= $cpf;
        $this->dt_nasc= $dt_nasc;
    }
}

class Professor extends Pessoa {
    public $rf;
    public $disciplina;

    function __construct($nome, $cpf, $dt_nasc, $rf, $disciplina) {
        parent::__construct($nome, $cpf, $dt_nasc);
        $this->rf= $rf;
        $this->disciplina= $disciplina;
}
}

class Aluno extends Pessoa {
    public  $ra;
    public $curso;

    function __construct($nome, $cpf, $dt_nasc, $ra, $curso) {

        parent::__construct($nome, $cpf, $dt_nasc);
        $this->ra= $ra;
        $this->curso= $curso;
    }
}

class Funcionario extends Pessoa {
    public $rgm;
    public $cargo;

    function __construct($nome, $cpf, $dt_nasc, $rgm, $cargo) {
        parent::__construct($nome, $cpf, $dt_nasc);
        $this->rgm= $rgm;
        $this->cargo= $cargo;
    }
}


$prof = new Professor("Wagner", "111111111-11", "01/01/1970", 101, "PW II");
$aluno = new Aluno("Guilherme", "222222222-22", "01/08/2008", 1139254376, "DS");
$func = new Funcionario("João", "333333333-33", "03/03/1990", 303, "Secretário");
?>