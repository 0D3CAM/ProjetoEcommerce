<?php
    session_start();
    if (!isset($_SESSION['admin_nome'])) {
        header('location:telas/loginAdmin.php');
        exit;
    }

    require_once('DAO/conexao.php');
    require_once('DAO/consultar.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Consultar;

    $conexao = new Conexao();
    $consultar = new Consultar();

    $totalProdutos    = $consultar->consultarTotal($conexao, "SELECT COUNT(*) AS total FROM produto");
    $totalPedidos     = $consultar->consultarTotal($conexao, "SELECT COUNT(*) AS total FROM pedido");
    $totalClientes    = $consultar->consultarTotal($conexao, "SELECT COUNT(*) AS total FROM cliente");
    $valorVendido     = $consultar->consultarTotal($conexao, "SELECT SUM(valorTotal) AS total FROM pedido WHERE status != 'Cancelado'");
    $pedidosPendentes = $consultar->consultarTotal($conexao, "SELECT COUNT(*) AS total FROM pedido WHERE status = 'Pendente'");
    $estoqueBaixo     = $consultar->consultarTotal($conexao, "SELECT COUNT(*) AS total FROM estoque WHERE qtde <= 5");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Moda Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { width: 240px; min-height: 100vh; background-color: #1e293b; }
        .sidebar .nav-link { color: #cbd5e1; padding: 12px 20px; border-radius: 8px; margin: 4px 12px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #334155; color: #fff; }
    </style>
</head>
<body>

<div class="d-flex">
    <aside class="sidebar d-flex flex-column py-4">
        <a href="painelAdmin.php" class="text-white text-decoration-none text-center fs-4 fw-bold mb-4">MODA STORE</a>

        <ul class="nav flex-column mb-auto">
            <li class="nav-item"><a href="painelAdmin.php" class="nav-link active"><i class="bi bi-house-door me-2"></i> Início</a></li>
            <li class="nav-item"><a href="telas/cadastrarProduto.php" class="nav-link"><i class="bi bi-tag me-2"></i> Produtos</a></li>
            <li class="nav-item"><a href="telas/estoque.php" class="nav-link"><i class="bi bi-box-seam me-2"></i> Estoque</a></li>
            <li class="nav-item"><a href="telas/pedidos.php" class="nav-link"><i class="bi bi-cart3 me-2"></i> Pedidos</a></li>
            <li class="nav-item"><a href="telas/consultarCliente.php" class="nav-link"><i class="bi bi-people me-2"></i> Clientes</a></li>
            <li class="nav-item"><a href="telas/vendas.php" class="nav-link"><i class="bi bi-currency-dollar me-2"></i> Vendas</a></li>
        </ul>
    </aside>

    <div class="flex-grow-1">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold mb-0">Dashboard</h3>
                <small class="text-muted">Bem-vindo ao sistema!</small>
            </div>

            <div class="dropdown">
                <button class="btn btn-outline-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i> Olá, <?php echo $_SESSION['admin_nome']; ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="index.php">Ver Loja</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="telas/telaLoginAdmin.php">Sair</a></li>
                </ul>
            </div>
        </header>

        <main class="p-4">
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-3">
                        <small class="text-muted fw-semibold">Produtos</small>
                        <h3 class="fw-bold mb-0"><?php echo $totalProdutos; ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-3">
                        <small class="text-muted fw-semibold">Pedidos</small>
                        <h3 class="fw-bold mb-0"><?php echo $totalPedidos; ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-3">
                        <small class="text-muted fw-semibold">Clientes</small>
                        <h3 class="fw-bold mb-0"><?php echo $totalClientes; ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-3">
                        <small class="text-muted fw-semibold">Valor Vendido</small>
                        <h3 class="fw-bold mb-0">R$ <?php echo number_format($valorVendido, 2, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-exclamation-circle text-warning me-1"></i> Pendências da Loja
                </div>
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Pedidos pendentes de envio: <strong><?php echo $pedidosPendentes; ?></strong></span>
                        <a href="#" class="btn btn-sm btn-outline-dark">Ver</a>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Produtos com estoque baixo: <strong><?php echo $estoqueBaixo; ?></strong></span>
                        <a href="telas/estoque.php" class="btn btn-sm btn-outline-dark">Ver</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>