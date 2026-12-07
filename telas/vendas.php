<?php
    namespace Loja\Projeto\Telas;

    session_start();
    if (!isset($_SESSION['admin_nome'])) {
        header('location:loginAdmin.php');
        exit;
    }

    require_once('../DAO/conexao.php');

    use Loja\Projeto\DAO\Conexao;

    $conexao = new Conexao();
    $conn = $conexao->conectar();

    // --- LÓGICA DE CUPONS ---
    $msgCupom = "";

    if (isset($_POST['btn_cupom'])) {
        $nomeCupom = strtoupper(trim($_POST['nome_cupom']));
        $percentual = $_POST['percentual_cupom'];

        if ($nomeCupom != "") {
            if ($percentual == "") {
                $sqlAdd = "INSERT INTO cupom (nome, percentual) VALUES ('$nomeCupom', NULL)";
            } else {
                $sqlAdd = "INSERT INTO cupom (nome, percentual) VALUES ('$nomeCupom', '$percentual')";
            }

            if (mysqli_query($conn, $sqlAdd)) {
                $msgCupom = "<div class='alert alert-success py-2 small'>Cupom <strong>$nomeCupom</strong> adicionado!</div>";
            }
        }
    }

    if (isset($_GET['excluir_cupom'])) {
        $codCupom = (int) $_GET['excluir_cupom'];
        mysqli_query($conn, "DELETE FROM cupom WHERE codigo = '$codCupom'");
        header('Location: vendas.php');
        exit;
    }

    $resCupons = mysqli_query($conn, "SELECT * FROM cupom ORDER BY codigo DESC");
    // ------------------------

    $dataInicio = "";
    $dataFim = "";

    if (isset($_GET['dataInicio']) && $_GET['dataInicio'] != "" && $_GET['dataFim'] != "") {
        $dataInicio = $_GET['dataInicio'];
        $dataFim = $_GET['dataFim'];
        $sql = "SELECT * FROM pedido WHERE (status = 'Pago' OR status = 'Enviado' OR status = 'Entregue') AND DATE(dataPedido) >= '$dataInicio' AND DATE(dataPedido) <= '$dataFim'";
    } else {
        $sql = "SELECT * FROM pedido WHERE status = 'Pago' OR status = 'Enviado' OR status = 'Entregue'";
    }

    $resTotais = mysqli_query($conn, $sql);
    $faturamento = 0;
    $qtdVendas = 0;

    if ($resTotais) {
        while ($row = mysqli_fetch_assoc($resTotais)) {
            $faturamento += $row['valorTotal'];
            $qtdVendas++;
        }
    }

    $ticketMedio = 0;
    if ($qtdVendas > 0) {
        $ticketMedio = $faturamento / $qtdVendas;
    }

    $resultado = mysqli_query($conn, $sql);
    $resCategorias = mysqli_query($conn, "SELECT DISTINCT categoria FROM produto");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendas - Moda Store</title>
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
                <a href="pedidos.php" class="nav-link">
                    <i class="bi bi-cart3 me-2"></i> Pedidos
                </a>
            </li>
            <li class="nav-item">
                <a href="consultarCliente.php" class="nav-link">
                    <i class="bi bi-people me-2"></i> Clientes
                </a>
            </li>
            <li class="nav-item">
                <a href="vendas.php" class="nav-link active">
                    <i class="bi bi-currency-dollar me-2"></i> Vendas
                </a>
            </li>

        </ul>
    </aside>

    <div class="flex-grow-1 d-flex flex-column">
        <header class="bg-white border-bottom px-4 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h3 class="fw-bold mb-0">Vendas</h3>
                    <small class="text-muted">Controle financeiro e vendas por categoria</small>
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

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Resumo de Vendas</h5>
                </div>
                <div class="card-body p-4">
                    
                    <div class="row text-center pb-4 border-bottom">
                        <div class="col-md-4 border-end">
                            <span class="text-muted d-block mb-1">Faturamento Total</span>
                            <h4 class="fw-bold text-success mb-0">R$ <?php echo number_format($faturamento, 2, ',', '.'); ?></h4>
                        </div>
                        <div class="col-md-4 border-end">
                            <span class="text-muted d-block mb-1">Vendas Confirmadas</span>
                            <h4 class="fw-bold mb-0"><?php echo $qtdVendas; ?></h4>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted d-block mb-1">Ticket Médio</span>
                            <h4 class="fw-bold mb-0">R$ <?php echo number_format($ticketMedio, 2, ',', '.'); ?></h4>
                        </div>
                    </div>

                    <div class="pt-4">
                        <h6 class="fw-bold mb-3">Produtos por Categoria</h6>
                        <div class="row g-3">
                            <?php if ($resCategorias) { ?>
                                <?php while ($cat = mysqli_fetch_assoc($resCategorias)) { 
                                    $nomeCat = $cat['categoria'];
                                    $resProd = mysqli_query($conn, "SELECT * FROM produto WHERE categoria = '$nomeCat'");
                                    $qtdProd = mysqli_num_rows($resProd);

                                    $somaCat = 0;
                                    while ($p = mysqli_fetch_assoc($resProd)) {
                                        $somaCat += $p['preco'];
                                    }
                                ?>
                                    <div class="col-md-3">
                                        <div class="border rounded p-3">
                                            <div class="fw-bold"><?php echo $nomeCat; ?></div>
                                            <div class="text-muted small"><?php echo $qtdProd; ?> produtos cadastrados</div>
                                            <div class="mt-1 fw-semibold">R$ <?php echo number_format($somaCat, 2, ',', '.'); ?></div>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    </div>

                </div>
            </div>

            <!-- CARD DE CUPONS DE DESCONTO -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="fw-bold mb-0">Cupons de Desconto</h5>

                    <form method="POST" class="d-flex align-items-center gap-2">
                        <input type="text" name="nome_cupom" class="form-control form-control-sm text-uppercase" placeholder="Código (ex: FRETEGRATIS)" required>
                        <input type="number" name="percentual_cupom" class="form-control form-control-sm" min="1" max="100" placeholder="% (opcional)" style="width: 130px;">
                        <button type="submit" name="btn_cupom" class="btn btn-dark btn-sm px-3">Adicionar</button>
                    </form>
                </div>

                <div class="card-body p-4">
                    <?php echo $msgCupom; ?>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <tr>
                                <th>Cód.</th>
                                <th>Nome do Cupom</th>
                                <th>Desconto</th>
                                <th style="width: 90px;" class="text-center">Ação</th>
                            </tr>

                            <?php if ($resCupons && mysqli_num_rows($resCupons) > 0) { ?>
                                <?php while ($c = mysqli_fetch_assoc($resCupons)) { ?>
                                    <tr>
                                        <td><?php echo $c['codigo']; ?></td>
                                        <td class="fw-bold"><?php echo $c['nome']; ?></td>
                                        <td>
                                            <?php
                                                if ($c['percentual'] == null) {
                                                    echo "Frete Grátis";
                                                } else {
                                                    echo $c['percentual'] . "%";
                                                }
                                            ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="?excluir_cupom=<?php echo $c['codigo']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Excluir este cupom?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="4" class="text-muted text-center">Nenhum cupom cadastrado.</td>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="fw-bold mb-0">Vendas Confirmadas</h5>

                    <form method="GET" class="d-flex align-items-center gap-2">
                        <input type="date" name="dataInicio" class="form-control form-control-sm" value="<?php echo $dataInicio; ?>" required>
                        <span>até</span>
                        <input type="date" name="dataFim" class="form-control form-control-sm" value="<?php echo $dataFim; ?>" required>
                        <button type="submit" class="btn btn-dark btn-sm px-3">Filtrar</button>
                        <?php if ($dataInicio != "") { ?>
                            <a href="vendas.php" class="btn btn-outline-secondary btn-sm">Limpar</a>
                        <?php } ?>
                    </form>
                </div>

                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <tr>
                                <th>Cód.</th>
                                <th>Data</th>
                                <th>Cliente</th>
                                <th>ID Pagamento</th>
                                <th>Status</th>
                                <th>Valor</th>
                            </tr>

                            <?php if ($resultado) { ?>
                                <?php while ($dados = mysqli_fetch_assoc($resultado)) { 
                                    $codCli = $dados['cliente_codigo'];
                                    $resCli = mysqli_query($conn, "SELECT nome FROM cliente WHERE codigo = '$codCli'");
                                    $cliente = mysqli_fetch_assoc($resCli);
                                ?>
                                    <tr>
                                        <td><?php echo $dados['codigo']; ?></td>
                                        <td><?php echo $dados['dataPedido']; ?></td>
                                        <td><?php echo $codCli; ?> - <?php echo $cliente['nome']; ?></td>
                                        <td><?php echo $dados['mpID']; ?></td>
                                        <td><?php echo $dados['status']; ?></td>
                                        <td>R$ <?php echo number_format($dados['valorTotal'], 2, ',', '.'); ?></td>
                                    </tr>
                                <?php } ?>
                            <?php } ?>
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