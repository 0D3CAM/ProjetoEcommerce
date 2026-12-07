<?php
    namespace Loja\Projeto\Telas;

    session_start();
    if (!isset($_SESSION['admin_nome'])) {
        header('location:loginAdmin.php');
        exit;
    }

    require_once('../DAO/conexao.php');
    require_once('../DAO/excluir.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Excluir;

    $conexao = new Conexao();
    $excluir = new Excluir();

    $resultadoExcluir = "";

    // EXCLUIR CLIENTE
    if (isset($_POST['codigoExcluir'])) {
        $codigoExcluir = (int) $_POST['codigoExcluir'];
        $resultadoExcluir = $excluir->excluirCliente($conexao, $codigoExcluir);
    }

    // BUSCA RÁPIDA OU LISTAGEM GERAL
    $conn = $conexao->conectar();
    $busca = "";

    if (isset($_GET['busca']) && $_GET['busca'] != "") {
        $busca = $_GET['busca'];
        $sql = "SELECT * FROM cliente WHERE nome LIKE '%$busca%' OR email LIKE '%$busca%' OR CPF LIKE '%$busca%'";
    } else {
        $sql = "SELECT * FROM cliente";
    }

    $resultado = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - Moda Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background-color: #1e293b;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 12px;
            transition: 0.2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #334155;
            color: #ffffff;
        }
    </style>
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
                <a href="pedidos.php" class="nav-link">
                    <i class="bi bi-cart3 me-2"></i> Pedidos
                </a>
            </li>
            <li class="nav-item">
                <a href="consultarCliente.php" class="nav-link active">
                    <i class="bi bi-people me-2"></i> Clientes
                </a>
            </li>
            <li class="nav-item">
                <a href="vendas.php" class="nav-link">
                    <i class="bi bi-currency-dollar me-2"></i> Vendas
                </a>
            </li>

        </ul>
    </aside>

    <div class="flex-grow-1 d-flex flex-column">
        
        <header class="bg-white border-bottom px-4 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h3 class="fw-bold mb-0">Clientes</h3>
                    <small class="text-muted">Gerenciamento e histórico de compras dos clientes</small>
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

            <div class="row g-4 mb-4">
                
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-0"><i class="bi bi-search me-2"></i>Busca Rápida</h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" class="d-flex gap-2">
                                <input type="text" name="busca" class="form-control" placeholder="Buscar por nome, e-mail ou CPF..." value="<?php echo $busca; ?>">
                                <button type="submit" class="btn btn-dark px-4">Buscar</button>
                                <?php if ($busca != "") { ?>
                                    <a href="consultarCliente.php" class="btn btn-outline-secondary">Limpar</a>
                                <?php } ?>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-0"><i class="bi bi-trash me-2"></i>Excluir Cliente</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" class="d-flex gap-2">
                                <input type="number" name="codigoExcluir" class="form-control" placeholder="Código do cliente" required>
                                <button type="submit" class="btn btn-danger px-4">Excluir</button>
                            </form>

                            <?php if ($resultadoExcluir != "") { ?>
                                <div class="alert alert-warning mt-2 mb-0 py-2"><?php echo str_replace("<br>", "", $resultadoExcluir); ?></div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>Lista de Clientes</h5>
                    <span class="badge bg-dark">
                        Total: <?php echo mysqli_num_rows($resultado); ?>
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>Cód.</th>
                                    <th>Nome</th>
                                    <th>CPF</th>
                                    <th>E-mail</th>
                                    <th>Telefone</th>
                                    <th>Pedidos</th>
                                    <th>Total Gasto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($resultado && mysqli_num_rows($resultado) > 0) { ?>
                                    <?php while ($dados = mysqli_fetch_assoc($resultado)) { 
                                        $codCli = $dados['codigo'];
                                        $sqlPed = "SELECT * FROM pedido WHERE cliente_codigo = '$codCli'";
                                        $resPed = mysqli_query($conn, $sqlPed);
                                        
                                        $totalPedidos = mysqli_num_rows($resPed);
                                        $totalGasto = 0;
                                        while ($ped = mysqli_fetch_assoc($resPed)) {
                                            $totalGasto += $ped['valorTotal'];
                                        }
                                    ?>
                                        <tr>
                                            <td><?php echo $dados['codigo']; ?></td>
                                            <td class="fw-semibold"><?php echo $dados['nome']; ?></td>
                                            <td><?php echo $dados['CPF']; ?></td>
                                            <td><?php echo $dados['email']; ?></td>
                                            <td><?php echo $dados['telefone']; ?></td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <?php echo $totalPedidos; ?> pedido(s)
                                                </span>
                                            </td>
                                            <td class="fw-semibold text-success">
                                                R$ <?php echo number_format($totalGasto, 2, ',', '.'); ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <tr>
                                        <td colspan="7" class="text-muted py-4">Nenhum cliente encontrado.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>