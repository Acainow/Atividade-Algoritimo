<?php
// Classe base Pessoa
class Pessoa {
    protected $nome;
    protected $cpf;

    public function __construct($nome, $cpf) {
        $this->nome = $nome;
        $this->cpf = $cpf;
    }

    public function exibirInformacoes() {
        return "Nome: {$this->nome} | CPF: {$this->cpf}";
    }
}

// Classe Estudante (herda de Pessoa)
class Estudante extends Pessoa {
    private $curso;

    public function __construct($nome, $cpf, $curso) {
        parent::__construct($nome, $cpf);
        $this->curso = $curso;
    }

    public function exibirInformacoes() {
        return "[Estudante] " . parent::exibirInformacoes() . " | Curso: {$this->curso}";
    }
}

// Classe Professor (herda de Pessoa)
class Professor extends Pessoa {
    private $funcao;
    private $salario;

    public function __construct($nome, $cpf, $funcao, $salario) {
        parent::__construct($nome, $cpf);
        $this->funcao = $funcao;
        $this->salario = $salario;
    }

    public function exibirInformacoes() {
        return "[Professor] " . parent::exibirInformacoes() .
               " | Função: {$this->funcao} | Salário: R$ " . number_format($this->salario, 2, ',', '.');
    }
}

// Classe Servidor (herda de Pessoa)
class Servidor extends Pessoa {
    private $funcao;
    private $salario;

    public function __construct($nome, $cpf, $funcao, $salario) {
        parent::__construct($nome, $cpf);
        $this->funcao = $funcao;
        $this->salario = $salario;
    }

    public function exibirInformacoes() {
        return "[Servidor] " . parent::exibirInformacoes() .
               " | Função: {$this->funcao} | Salário: R$ " . number_format($this->salario, 2, ',', '.');
    }
}

// Classe Visitante (herda de Pessoa)
class Visitante extends Pessoa {
    private $motivoVisita;

    public function __construct($nome, $cpf, $motivoVisita) {
        parent::__construct($nome, $cpf);
        $this->motivoVisita = $motivoVisita;
    }

    public function exibirInformacoes() {
        return "[Visitante] " . parent::exibirInformacoes() . " | Motivo da visita: {$this->motivoVisita}";
    }
}

// Classe SistemaCampus para controlar cadastros
class SistemaCampus {
    private $pessoas = [];

    public function cadastrarPessoa(Pessoa $pessoa) {
        $this->pessoas[] = $pessoa;
        echo $pessoa->exibirInformacoes() . " => Cadastrado com sucesso!<br><br>";
    }

    public function listarPessoas() {
        echo "<h3>=== PESSOAS CADASTRADAS NO CAMPUS ===</h3>";
        foreach ($this->pessoas as $pessoa) {
            echo $pessoa->exibirInformacoes() . "<br>";
        }
        echo "<hr>";
    }
}

// ---------- Exemplo de uso ----------

// Criação do sistema
$sistema = new SistemaCampus();

// Cadastro de diferentes tipos de pessoas
$aluno = new Estudante("João Silva", "123.456.789-00", "Engenharia");
$prof = new Professor("Maria Souza", "987.654.321-00", "Docente", 6500.00);
$serv = new Servidor("Carlos Lima", "111.222.333-44", "Técnico Administrativo", 4200.00);
$visit = new Visitante("Ana Costa", "555.666.777-88", "Visita técnica ao laboratório");

// Inserindo no sistema
$sistema->cadastrarPessoa($aluno);
$sistema->cadastrarPessoa($prof);
$sistema->cadastrarPessoa($serv);
$sistema->cadastrarPessoa($visit);

// Exibindo todos cadastrados
$sistema->listarPessoas();
?>
