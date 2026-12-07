<?php
    namespace Loja\Projeto\Telas;

    session_start();
    if (!isset($_SESSION['admin_nome'])) {
        header('location:loginAdmin.php');
        exit;
    }

    require_once('../DAO/conexao.php');
    require_once('../DAO/atualizar.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Atualizar;

    $conexao = new Conexao();
    $atualizar = new Atualizar();

    $resultadoAtualizar = "";

    // MARCAR COMO ENVIADO
    if (isset($_POST['codigo'])) {
        $codigo = (int) $_POST['codigo'];

        $resultadoAtualizar = $atualizar->marcarPedidoEnviado(
            $conexao,
            $codigo
        );
    }

    $conn = $conexao->conectar();
    $sql = "SELECT * FROM pedido";
    $res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos - Moda Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/estiloAdmin.css">
</head>
<body>

<div class="d-flex">
    <aside class="sidebar d-flex flex-column py-4">
        <a href="../painelAdmin.php" class="text-white text-decoration-none text-center fs-4 fw-bold mb-4 px-3">
            MODA STORE
        </a>

        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a href="../painelAdmin.php" class="nav-link">
                    <i class="bi bi-house-door me-2"></i> Início
                </a>
            </li>
            <li class="nav-item">
                <a href="cadastrarProduto.php" class="nav-link">
                    <i class="bi bi-tag me-2"></i> Produtos
                </a>
            </li>
            <li class="nav-item">
                <a href="estoque.php" class="nav-link">
                    <i class="bi bi-box-seam me-2"></i> Estoque
                </a>
            </li>
            <li class="nav-item">
                <a href="pedidos.php" class="nav-link active">
                    <i class="bi bi-cart3 me-2"></i> Pedidos
                </a>
            </li>
            <li class="nav-item">
                <a href="consultarCliente.php" class="nav-link">
                    <i class="bi bi-people me-2"></i> Clientes
                </a>
            </li>
            <li class="nav-item">
                <a href="vendas.php" class="nav-link">
                    <i class="bi bi-currency-dollar me-2"></i> Vendas
                </a>
            </li>
            <li class="nav-item">

            </li>
        </ul>
    </aside>

    <div class="flex-grow-1 d-flex flex-column">
        <header class="bg-white border-bottom px-4 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h3 class="fw-bold mb-0">Pedidos</h3>
                    <small class="text-muted">Acompanhamento e envio dos pedidos</small>
                </div>

                <div class="dropdown">
                    <button class="btn btn-outline-dark dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-5"></i>
                        <span>Olá, <?php echo $_SESSION['admin_nome']; ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="../index.php">Ver Loja</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../logout.php">Sair</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="p-4">
            <div class="row g-4">
                
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">Registrar Envio</h5>
                        </div>
                        <div class="card-body p-4">

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Código do Pedido</label>
                                    <input type="number" name="codigo" class="form-control" required>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                                    <a href="../painelAdmin.php" class="btn btn-outline-secondary">Voltar ao Início</a>
                                    <button type="submit" class="btn btn-dark px-4">Marcar como Enviado</button>
                                </div>
                            </form>

                            <?php if ($resultadoAtualizar != "") { ?>
                                <div class="alert alert-success mt-3 mb-0"><?php echo str_replace("<br>", "", $resultadoAtualizar); ?></div>
                            <?php } ?>

                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">Pedidos Realizados</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead>
                                        <tr>
                                            <th>Cód.</th>
                                            <th>Cliente</th>
                                            <th>Data</th>
                                            <th>Valor Total</th>
                                            <th>ID Pagamento</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($res) { ?>
                                            <?php while ($dados = mysqli_fetch_assoc($res)) { 
                                                $codCliente = $dados['cliente_codigo'];
                                                $sqlCli = "SELECT nome FROM cliente WHERE codigo = '$codCliente'";
                                                $resCli = mysqli_query($conn, $sqlCli);
                                                $cliente = mysqli_fetch_assoc($resCli);
                                            ?>
                                                <tr>
                                                    <td><?php echo $dados['codigo']; ?></td>
                                                    <td><?php echo $codCliente; ?> - <?php echo $cliente['nome']; ?></td>
                                                    <td><?php echo $dados['dataPedido']; ?></td>
                                                    <td>R$ <?php echo number_format($dados['valorTotal'], 2, ',', '.'); ?></td>
                                                    <td><?php echo $dados['mpID']; ?></td>
                                                    <td><?php echo $dados['status']; ?></td>
                                                </tr>
                                            <?php } ?>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>