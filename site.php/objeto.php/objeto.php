<?php
class produto{
    public $nome;
    public float $preco;
    public int $estoque;
    public function __construct($nome,$preco,$estoque){
        $this->nome = $nome;
        $this->preco = $preco;
        $this->estoque = $estoque;
    }
    public function aplicarDesconto(float $percentual){
        if ($percentual <= 1){
            $this->preco = $this->preco*(1-$percentual);
        }
        else
        {
            if($percentual<=100){
            $this->preco = $this->preco*(1-($percentual/100));
            }
            else
            {
                echo "Operação Invalida! Desconto excede o preço.";
            }
        }
    }
    public function vender(int $quantidade){
        if ($quantidade < $this->estoque) {
            $this->estoque = $this->estoque-$quantidade;
            echo "Vendido com sucesso. Subtraido do estoque.";
        }
        else
        {
            echo "Operação invalida! Estoque excedido.";
        }
    }
    public function resumo(){
        echo "Nome: $this->nome | Preço: $this->preco - $this->estoque";
        echo "x";
    }
}
class aluno{
    public $nome;
    public $matricula;
    public $notas = [];

    public function __construct($nome, $matricula){
        $this->nome = $nome;
        $this->matricula = $matricula;
    }

    public function addNota(float $nota){
        $this->notas[] = $nota;
    }

    public function media(){
        $nota;
        $media;
        $i;
        foreach($this->notas as $nota)
        {
            $media += $nota;
            $i += 1;
        }
        $media = $media/$i;
        return $media;
    }

    public function aprovado(){
        $media = $this->media();
        if ($media >= 6){
            return true;
        }
        else
        {
            return false;
        }
    }
}
class contaBancaria{
    public float $saldo;
    public $titular;

    public function __construct($saldo, $titular){
        $this->saldo = $saldo;
        $this->titular = $titular;
    }

    public function depositar(float $valor){
        $this->saldo += pow(pow($valor, 2), 0.5);
        // essa coisa de expoente é só pro valor se tornar sempre positivo
        // primeiro ele faz o quadrado do valor
        // e como quando você faz o quadrado de qualquer número ele se torna positivo
        // depois ele tira a raiz quadrada do valor, retornando ao valor original
    }

    public function sacar(float $valor){
        if ($this->saldo <= $valor){
            $this->saldo -= pow(pow($valor, 2), 0.5);
            // mesmo esquema que antes
            // isso pra ter certeza de que caso a pessoa digite um valor já negativo
            // não se torne positivo
            // (-) * (-) = (+)
        }
        else
        {
            echo "Saldo excedido.";
        }
    }
    public function transferir(contaBancaria $titular, float $valor){
        $this->sacar($valor);
        $titular->depositar($valor);
    }
}
class biblioteca{
    public $nome;
    public $livros = [];

    public function __construct($nome){
        $this->nome = $nome;
    }

    public function addLivro(string $titulo){
        $this->livro[] = $titulo;
    }

    public function buscarLivro(string $termo){
        $j;
        foreach ($this->livros as $i){
           if (strtoupper($i) == strtoupper($termo)){
               echo "$i <br>";
               $j += 1;
           }
        }
        if ($j == 0){
            echo "Não foi encontrado nenhum livro!";
        }
    }

    public function listarLivros(){
        foreach ($this->livros as $i){
            echo "- $i";
        }
    }
}

class item{
    public $produto;
    public int $quantidade;

    public function __construct(produto $produto, int $quantidade){
        $this->produto = $produto;
        $this->quantidade = $quantidade;
    }
}

class pedido{
    public $cliente;
    public $itens = [];
    public function __construct($cliente){
        $this->cliente = $cliente;
    }
    public function addItem(produto $produto, int $quantidade){
        $i = new item($produto, $quantidade);
        $this->itens[] = $i;
    }

    public function total(){
        $total;
        foreach ($this->itens as $i){
            $total += $i->produto->preco * $i->quantidade;
        }
        echo "$total";
    }

    public function detalhes(){
        echo "Nome: $this->cliente <br>";
        foreach($this->itens as $i){
            $produto = $i->produto;
            echo "Produto: $produto->nome | $i->quantidade | $ $produto->preco <br>";
        }
    }
}

class turma{
    public $disciplina;
    public $alunos = [];

    public function __construct($disciplina){
        $this->disciplina = $disciplina;
    }
    public function addAluno(aluno $aluno){
        $this->alunos[] = $aluno;
    }

    public function melhorAluno(){
        $melhor = $this->alunos[0];
        foreach ($this->alunos as $i){
            if ($i->media() > $melhor->media()){
                $melhor = $i;
            }
        }
        echo "Melhor aluno: $melhor->nome";
    }

    public function resultFinal(){
        foreach ($this->alunos as $i){
            if ($i->aprovado() == true){
                echo "$i->nome: Aprovado.";
            }
            else{
                echo "$i->nome: Reprovado.";
            }
        }
    }
}

class agenda{
    public $contados = [];

    public function addContato(string $nome, string $telefone){
        $this->contatos[$nome] = $telefone;
    }

    public function delContato(string $nome){
        unset($this->contatos[$nome]);
    }

    public function buscarContato(string $nome){
        foreach ($this->contatos as $i => $j){
            if ($i == $nome) {
                echo "$i : $j <br>";
            }
        }
    }
    public function listarContatos(){
        ksort($this->contatos);
        foreach ($this->contatos as $i => $j){
            echo "$i : $j <br>";
        }
    }
}
?>