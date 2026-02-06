
<?php

class Pedido{
    public int $IDpedido;
    public int $qtdprodutos;
    public Produto $produto;
    public $cliente;

    public function __construct(int $IDpedido, int $qtdprodutos, Produto $produto, $cliente) {
        $this->IDpedido = $IDpedido;
        $this->qtdprodutos = $qtdprodutos;
        $this->produto = $produto;
        $this->cliente = $cliente;
    }

    public function calcularTotal(): float {
        $total = $this->produto->getPreco() * $this->qtdprodutos;

        if ($this->cliente instanceof ClientePremium) {
            $total *= 0.9;
        }

        return $total;
    }
}

class Produto {
    private string $nomeProduto;
    private float $preco;
    private int $estoque;

    public function __construct(string $nomeProduto, float $preco, int $estoque) {
        $this->nomeProduto = $nomeProduto;
        $this->preco = $preco;
        $this->estoque = $estoque;
    }

    public function getNomeProduto(): string {
        return $this->nomeProduto;
    }

    public function getPreco(): float {
        return $this->preco;
    }
}

class ClienteComum {
    public string $nome;
    private string $CPF;

    public function __construct(string $nome, string $CPF) {
        $this->nome = $nome;
        $this->CPF = $CPF;
    }

    public function getNome(): string {
        return $this->nome;
    }
}

class ClientePremium {
    public string $nome;
    private string $CPF;

    public function __construct(string $nome, string $CPF) {
        $this->nome = $nome;
        $this->CPF = $CPF;
    }

    public function getNome(): string {
        return $this->nome;
    }
}

class NextOrder {
    private array $produtos = [];
    private array $clientesComuns = [];
    protected array $clientesPremiuns = [];

    function __construct() {
        $this->produtos = [];
        $this->clientesComuns = [];
        $this->clientesPremiuns = [];
    }

    public function cadastrarProduto(Produto $produto): void {
        $this->produtos[] = $produto;
        echo "Produto {$produto->getNomeProduto()} cadastrado.\n";
    }

    public function cadastrarClienteComum(ClienteComum $cliente): void {
        $this->clientesComuns[] = $cliente;
        echo "Cliente {$cliente->getNome()} cadastrado.\n";
    }

    public function cadastrarClientePremium(ClientePremium $cliente): void {
        $this->clientesPremiuns[] = $cliente;
        echo "Cliente {$cliente->getNome()} cadastrado.\n";
    }
}

$sistema = new NextOrder();

$p1 = new Produto("Monitor Gamer AOC 24” 180Hz", 699.00, 18);
$p2 = new Produto("Teclado Mecânico Redragon", 289.90, 25);
$p3 = new Produto("Mouse Gamer Logitech G203", 149.90, 30);

$clientecomum = new ClienteComum("Carlinhos Maia", "123.456.789-00");
$clientepremium = new ClientePremium("Ronaldo Fenomeno", "009.876.543-21");

$sistema->cadastrarProduto($p1);
$sistema->cadastrarProduto($p2);
$sistema->cadastrarProduto($p3);

$sistema->cadastrarClienteComum($clientecomum);
$sistema->cadastrarClientePremium($clientepremium);

$pedido1 = new Pedido(1, 2, $p1, $clientecomum);
$pedido2 = new Pedido(2, 1, $p2, $clientepremium);
$pedido3 = new Pedido(3, 3, $p3, $clientepremium);

echo "\nTotal pedido cliente comum: R$ " . number_format($pedido1->calcularTotal(), 2, ',', '.') . "\n";
echo "Total pedido premium (teclado): R$ " . number_format($pedido2->calcularTotal(), 2, ',', '.') . "\n";
echo "Total pedido premium (mouse): R$ " . number_format($pedido3->calcularTotal(), 2, ',', '.') . "\n";