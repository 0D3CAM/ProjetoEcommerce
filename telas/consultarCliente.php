<?php
    namespace Loja\Projeto\Telas;

    session_start();
    if (!isset($_SESSION['admin_nome'])) {
        header('location:loginAdmin.php');
        exit;
    }

    require_once('../DAO/conexao.php');
    require_once('../DAO/consultar.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Consultar;

    $conexao = new Conexao();
    $consultar = new Consultar();
    $resultado = $consultar->consultarCliente($conexao,$codigo);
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
        <!-- BARRA LATERAL ESQUERDA -->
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
                    <a href="#" class="nav-link">
                        <i class="bi bi-box-seam me-2"></i> Estoque
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-cart3 me-2"></i> Pedidos
                    </a>
                </li>
                <li class="nav-item">
                    <a href="clientes.php" class="nav-link active">
                        <i class="bi bi-people me-2"></i> Clientes
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-currency-dollar me-2"></i> Vendas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-gear me-2"></i> Configurações
                    </a>
                </li>
            </ul>
        </aside>

        <!-- ÁREA PRINCIPAL DIREITA -->
        <div class="flex-grow-1 d-flex flex-column">
            
            <!-- CABEÇALHO SUPERIOR -->
            <header class="bg-white border-bottom px-4 py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h3 class="fw-bold mb-0">Clientes</h3>
                        <small class="text-muted">Gerenciamento de clientes cadastrados na loja</small>
                    </div>

                    <!-- Hub do Administrador -->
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

            <!-- CONTEÚDO PRINCIPAL -->
            <main class="p-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>Lista de Clientes</h5>
                        <span class="badge bg-dark">
                            Total: <?php echo ($resultado) ? mysqli_num_rows($resultado) : 0; ?>
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>Código</th>
                                        <th>Nome</th>
                                        <th>E-mail</th>
                                        <th>Telefone</th>
                                        <th>Endereço</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
                                        <?php while ($dados = mysqli_fetch_array($resultado)): ?>
                                            <tr>
                                                <td><?php echo $dados['codigo']; ?></td>
                                                <td class="fw-semibold"><?php echo $dados['nome']; ?></td>
                                                <td><?php echo $dados['email']; ?></td>
                                                <td><?php echo $dados['telefone'] ?? '-'; ?></td>
                                                <td><?php echo $dados['endereco'] ?? '-'; ?></td>
                                                <td>
                                                    <?php if (($dados['ativo'] ?? 1) == 1): ?>
                                                        <span class="badge bg-success">Ativo</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Inativo</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-muted py-4">Nenhum cliente cadastrado ainda.</td>
                                        </tr>
                                    <?php endif; ?>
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