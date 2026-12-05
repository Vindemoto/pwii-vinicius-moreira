<?php
// ● Crie uma classe Humano com algumas propriedades e o método falar;

class Humano {

    public const OLHOS = 2;
    public const BRACOS = 2;
    public const PERNAS = 2;

    public $nome = "Mariana";
    public $idade = 19;
    protected $cidade = "Cascavel";
    private $segredo = "Sensível";

    public function falar() {
        echo "Olá, meu nome é " . $this->nome . ".<br>";
    }

    // Método público para ler a propriedade private
    public function getSegredo() {
        return $this->segredo;
    }
}

// ● Crie uma outra classe Professor que herda de humano, crie também as propriedades e métodos particulares desta classe;

class Professor extends Humano {

    public $disciplina = "Programação";
    private $salario = 5000;

    public function ensinar() {
        echo $this->nome . " está ensinando " . $this->disciplina . ".<br>";
    }

    public function getCidade() {
        // protected: acessível dentro da classe filha
        return $this->cidade;
    }

    public function getSalario() {
        return $this->salario;
    }
}

// ● Exiba os valores das propriedades da classe pai e também utilize os métodos;

$professor = new Professor;

// Propriedades da classe pai (Humano)
echo "Nome: " . $professor->nome . "<br>";
echo "Idade: " . $professor->idade . "<br>";
echo "Cidade: " . $professor->getCidade() . "<br>";
echo "Segredo: " . $professor->getSegredo() . "<br>";
echo "Olhos: " . $professor::OLHOS . "<br>";
echo "Braços: " . $professor::BRACOS . "<br>";
echo "Pernas: " . $professor::PERNAS . "<br>";

// Propriedades da classe filha (Professor)
echo "Disciplina: " . $professor->disciplina . "<br>";
echo "Salário: R$ " . $professor->getSalario() . "<br>";

// Métodos
$professor->falar();   // herdado de Humano
$professor->ensinar(); // próprio de Professor