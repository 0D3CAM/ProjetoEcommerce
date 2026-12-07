<?php
    namespace Loja\Projeto\Telas;

    session_start();
    if (!isset($_SESSION['admin_nome'])) {
        header('location:loginAdmin.php');
        exit;
    }

    require_once('../DAO/conexao.php');
    require_once('../DAO/cadastrar.php');
    require_once('../DAO/atualizar.php');
    require_once('../DAO/excluir.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Cadastrar;
    use Loja\Projeto\DAO\Atualizar;
    use Loja\Projeto\DAO\Excluir;

    $conexao = new Conexao();
    $cadastrar = new Cadastrar();
    $atualizar = new Atualizar();
    $excluir = new Excluir();

    $resultado = "";
    $resultadoAtualizar = "";
    $resultadoExcluir = "";

    if (isset($_POST['produto_codigo'])) {
        $produto_codigo = (int) $_POST['produto_codigo'];
        $tamanho = $_POST['tamanho'];
        $qtde = (int) $_POST['qtde'];

        $resultado = $cadastrar->cadastrarEstoque(
            $conexao,
            $tamanho,
            $qtde,
            $produto_codigo
        );
    }

    if (isset($_POST['codigo'])) {
        $codigo = (int) $_POST['codigo'];
        $qtdeAtualizar = (int) $_POST['qtdeAtualizar'];

        $resultadoAtualizar = $atualizar->atualizarEstoque(
            $conexao,
            $codigo,
            $qtdeAtualizar
        );
    }

    if (isset($_POST['codigoExcluir'])) {
        $codigoExcluir = (int) $_POST['codigoExcluir'];

        $resultadoExcluir = $excluir->excluirEstoque(
            $conexao,
            $codigoExcluir
        );
    }

    $conn = $conexao->conectar();
    $sql = "SELECT * FROM estoque";
    $res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estoque - Moda Store</title>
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
                <a href="estoque.php" class="nav-link active">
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
                    <h3 class="fw-bold mb-0">Estoque</h3>
                    <small class="text-muted">Controle de estoque dos produtos</small>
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
                
                <div class="col-lg-6">
                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">Cadastrar Estoque</h5>
                        </div>
                        <div class="card-body p-4">

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Código do Produto</label>
                                    <input type="number" name="produto_codigo" class="form-control" required>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Tamanho</label>
                                        <select name="tamanho" class="form-select" required>
                                            <option value="PP">PP</option>
                                            <option value="P">P</option>
                                            <option value="M">M</option>
                                            <option value="G">G</option>
                                            <option value="GG">GG</option>
                                            <option value="Único">Tamanho Único</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Quantidade</label>
                                        <input type="number" name="qtde" class="form-control" required>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                                    <a href="../painelAdmin.php" class="btn btn-outline-secondary">Voltar ao Início</a>
                                    <button type="submit" class="btn btn-dark px-4">Cadastrar</button>
                                </div>
                            </form>

                            <?php if ($resultado != "") { ?>
                                <div class="alert alert-success mt-3 mb-0"><?php echo str_replace("<br>", "", $resultado); ?></div>
                            <?php } ?>

                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">Atualizar Quantidade em Estoque</h5>
                        </div>
                        <div class="card-body p-4">

                            <form method="POST">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Código do Estoque</label>
                                        <input type="number" name="codigo" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nova Quantidade</label>
                                        <input type="number" name="qtdeAtualizar" class="form-control" required>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                                    <a href="../painelAdmin.php" class="btn btn-outline-secondary">Voltar ao Início</a>
                                    <button type="submit" class="btn btn-dark px-4">Atualizar</button>
                                </div>
                            </form>

                            <?php if ($resultadoAtualizar != "") { ?>
                                <div class="alert alert-success mt-3 mb-0"><?php echo str_replace("<br>", "", $resultadoAtualizar); ?></div>
                            <?php } ?>

                        </div>
                    </div>

                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">Excluir Estoque</h5>
                        </div>
                        <div class="card-body p-4">

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Código do Estoque</label>
                                    <input type="number" name="codigoExcluir" class="form-control" required>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                                    <a href="../painelAdmin.php" class="btn btn-outline-secondary">Voltar ao Início</a>
                                    <button type="submit" class="btn btn-danger px-4">Excluir</button>
                                </div>
                            </form>

                            <?php if ($resultadoExcluir != "") { ?>
                                <div class="alert alert-danger mt-3 mb-0"><?php echo str_replace("<br>", "", $resultadoExcluir); ?></div>
                            <?php } ?>

                        </div>
                    </div>

                </div>

                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">Estoque Cadastrado</h5>
                        </div>
                        <div class="card-body p-4">
                            <table class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th>Cód.</th>
                                        <th>Foto</th>
                                        <th>Produto</th>
                                        <th>Tamanho</th>
                                        <th>Qtde</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($res) { ?>
                                        <?php while ($dados = mysqli_fetch_assoc($res)) { 
                                            $codProd = $dados['produto_codigo'];
                                            $sqlProd = "SELECT nome, imagemFrente FROM produto WHERE codigo = '$codProd'";
                                            $resProd = mysqli_query($conn, $sqlProd);
                                            $produto = mysqli_fetch_assoc($resProd);
                                        ?>
                                            <tr>
                                                <td><?php echo $dados['codigo']; ?></td>
                                                <td>
                                                    <img src="../<?php echo $produto['imagemFrente']; ?>" width="50" height="50" style="object-fit: cover;">
                                                </td>
                                                <td><?php echo $codProd; ?> - <?php echo $produto['nome']; ?></td>
                                                <td><?php echo $dados['tamanho']; ?></td>
                                                <td><?php echo $dados['qtde']; ?></td>
                                            </tr>
                                        <?php } ?>
                                    <?php } ?>
                                </tbody>
                            </table>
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