<?php
    namespace Loja\Projeto;

    session_start();

    if (isset($_GET['sair'])) {
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit;
    }

    require_once('DAO/conexao.php');

    use Loja\Projeto\DAO\Conexao;

    $conexao = new Conexao();
    $conn = $conexao->conectar();

    if (!isset($_SESSION['carrinho'])) {
        $_SESSION['carrinho'] = [];
    }

    $abrirCarrinho = false;
    $avisoEstoque  = "";

    if (isset($_POST['acao_carrinho'], $_POST['chave'])) {
        $chave = $_POST['chave'];

        if (isset($_SESSION['carrinho'][$chave])) {
            if ($_POST['acao_carrinho'] == 'mais') {
                $codItem = (int) $_SESSION['carrinho'][$chave]['codigo'];
                $tamItem = $_SESSION['carrinho'][$chave]['tamanho'];

                $resEstMais = mysqli_query($conn, "SELECT qtde FROM estoque WHERE produto_codigo = '$codItem' AND tamanho = '$tamItem'");
                $rowEstMais = mysqli_fetch_assoc($resEstMais);
                $maxItem    = $rowEstMais ? (int) $rowEstMais['qtde'] : 0;

                if ($_SESSION['carrinho'][$chave]['qtde'] + 1 > $maxItem) {
                    $avisoEstoque = "Estoque máximo atingido para " . $_SESSION['carrinho'][$chave]['nome'] . " ($tamItem).";
                } else {
                    $_SESSION['carrinho'][$chave]['qtde']++;
                }
            } elseif ($_POST['acao_carrinho'] == 'menos') {
                $_SESSION['carrinho'][$chave]['qtde']--;
                if ($_SESSION['carrinho'][$chave]['qtde'] <= 0) {
                    unset($_SESSION['carrinho'][$chave]);
                }
            } elseif ($_POST['acao_carrinho'] == 'remover') {
                unset($_SESSION['carrinho'][$chave]);
            }
        }

        $abrirCarrinho = true;
    }

    $totalItens = 0;
    $valorTotal = 0;
    foreach ($_SESSION['carrinho'] as $item) {
        $totalItens += $item['qtde'];
        $valorTotal += $item['preco'] * $item['qtde'];
    }

    // Filtro de busca e categoria direto no MySQL
    $busca     = isset($_GET['busca']) ? trim($_GET['busca']) : '';
    $categoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';

    $sql = "SELECT * FROM produto WHERE ativo = 1";

    if ($busca != '') {
        $buscaSegura = mysqli_real_escape_string($conn, $busca);
        $sql .= " AND nome LIKE '%$buscaSegura%'";
    }

    if ($categoria != '') {
        $catSegura = mysqli_real_escape_string($conn, $categoria);
        $sql .= " AND categoria = '$catSegura'";
    }

    $resultado = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja de Roupas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .carousel-fade .carousel-item {
            transition: opacity 0.8s ease-in-out !important;
        }
        .box-foto {
            position: relative;
            height: 250px;
        }
        .box-foto img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.4s ease;
        }
        .foto-costas {
            opacity: 0;
        }
        .card-produto:hover .foto-costas {
            opacity: 1;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark px-4 py-3">
    <div class="container-fluid position-relative">

        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-start text-bg-dark" id="menuLateral">
            <div class="offcanvas-header">
                <img src="imagens/LOGO.png" alt="Logo" style="height: 100px; width: auto;">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>

            <div class="offcanvas-body">
                <form method="GET" action="index.php" class="d-flex gap-2 mb-3" role="search">
                    <input class="form-control" type="search" name="busca" placeholder="Pesquisar" value="<?php echo htmlspecialchars($busca); ?>">
                    <button class="btn btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
                </form>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link text-light" href="index.php">Início</a>
                    </li>
                    <?php if (isset($_SESSION['nome'])) { ?>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="telas/minhaConta.php">Minha Conta</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="index.php?sair=1">Sair</a>
                        </li>
                    <?php } else { ?>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="telas/login.php">Entrar</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="telas/cadastrarCliente.php">Cadastrar</a>
                        </li>
                    <?php } ?>
                </ul>

                <hr class="border-light">

                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link text-light" href="index.php?categoria=Camisetas">Camisetas</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="index.php?categoria=Calças">Calças</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="index.php?categoria=Moletons">Moletons</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="index.php?categoria=Vestidos">Vestidos</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="index.php?categoria=Jaquetas">Jaquetas</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="index.php?categoria=Acessórios">Acessórios</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="index.php?categoria=Raros">Raros</a></li>

                </ul>
            </div>
        </div>

        <a href="index.php" class="navbar-brand py-0 m-0 position-absolute top-50 start-50 translate-middle">
            <img src="imagens/LOGO.png" alt="Logo" style="height: 45px; width: auto; object-fit: contain;">
        </a>

        <div class="d-flex align-items-center gap-3 ms-auto">
            <button type="button" class="btn btn-link text-white text-decoration-none p-0 position-relative" data-bs-toggle="offcanvas" data-bs-target="#popupCarrinho">
                <i class="bi bi-bag fs-4"></i>
                <?php if ($totalItens > 0) { ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-white text-dark" style="font-size: 0.7rem;">
                        <?php echo $totalItens; ?>
                    </span>
                <?php } ?>
            </button>

            <div class="dropdown">
                <a href="#" class="text-white text-decoration-none dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person fs-4"></i>
                    <?php if (isset($_SESSION['nome'])) { ?>
                        <span class="d-none d-md-inline small fw-semibold">Olá, <?php echo $_SESSION['nome']; ?></span>
                    <?php } ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <?php if (isset($_SESSION['nome'])) { ?>
                        <li><a class="dropdown-item" href="telas/minhaConta.php"><i class="bi bi-person-gear me-2"></i>Minha Conta</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="index.php?sair=1"><i class="bi bi-box-arrow-right me-2"></i>Sair</a></li>
                    <?php } else { ?>
                        <li><a class="dropdown-item" href="telas/login.php"><i class="bi bi-box-arrow-in-right me-2"></i>Entrar</a></li>
                        <li><a class="dropdown-item" href="telas/cadastrarCliente.php"><i class="bi bi-person-plus me-2"></i>Cadastrar</a></li>
                    <?php } ?>
                </ul>
            </div>
        </div>

    </div>
</nav>

<!-- POP-UP DO CARRINHO -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="popupCarrinho">
    <div class="offcanvas-header bg-dark text-white">
        <h5 class="offcanvas-title fw-bold">
            <i class="bi bi-bag me-2"></i>Sacola (<?php echo $totalItens; ?>)
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column">
        <?php if ($avisoEstoque != "") { ?>
            <div class="alert alert-warning py-2 small"><?php echo $avisoEstoque; ?></div>
        <?php } ?>

        <?php if (empty($_SESSION['carrinho'])) { ?>
            <div class="text-center my-auto text-muted">
                <i class="bi bi-bag-x fs-1 d-block mb-2"></i>
                <p class="mb-0">Sua sacola está vazia.</p>
            </div>
        <?php } else { ?>
            <div class="flex-grow-1 overflow-auto pe-1">
                <?php foreach ($_SESSION['carrinho'] as $chave => $item) { ?>
                    <div class="d-flex gap-3 border-bottom pb-3 mb-3 align-items-center">
                        <img src="<?php echo $item['imagem']; ?>" class="border border-dark" style="width: 65px; height: 65px; object-fit: cover;" alt="">

                        <div class="flex-grow-1">
                            <p class="fw-bold mb-0 small"><?php echo $item['nome']; ?></p>
                            <p class="text-muted small mb-1">Tam: <?php echo $item['tamanho']; ?></p>
                            <p class="fw-bold small mb-2">R$ <?php echo number_format($item['preco'] * $item['qtde'], 2, ',', '.'); ?></p>

                            <div class="d-flex align-items-center gap-1">
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="chave" value="<?php echo $chave; ?>">
                                    <button type="submit" name="acao_carrinho" value="menos" class="btn btn-outline-dark btn-sm px-2 py-0">-</button>
                                </form>

                                <span class="px-2 small fw-bold"><?php echo $item['qtde']; ?></span>

                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="chave" value="<?php echo $chave; ?>">
                                    <button type="submit" name="acao_carrinho" value="mais" class="btn btn-outline-dark btn-sm px-2 py-0">+</button>
                                </form>
                            </div>
                        </div>

                        <form method="POST">
                            <input type="hidden" name="chave" value="<?php echo $chave; ?>">
                            <button type="submit" name="acao_carrinho" value="remover" class="btn btn-sm text-danger p-0" title="Remover">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                <?php } ?>
            </div>

            <div class="border-top pt-3 mt-auto">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold">Total</span>
                    <span class="fs-5 fw-bold">R$ <?php echo number_format($valorTotal, 2, ',', '.'); ?></span>
                </div>

                <?php if (isset($_SESSION['nome'])) { ?>
                    <a href="telas/finalizarCompra.php" class="btn btn-dark w-100 btn-lg">
                        Finalizar Compra
                    </a>
                <?php } else { ?>
                    <a href="telas/login.php" class="btn btn-dark w-100 btn-lg">
                        Faça login para finalizar
                    </a>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>

<?php if ($busca == '' && $categoria == '') { ?>
<div id="carouselExample" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000" data-bs-pause="false">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="imagens/banner1.png" class="d-block w-100" alt="Banner 1">
        </div>
        <div class="carousel-item">
            <img src="imagens/banner2.png" class="d-block w-100" alt="Banner 2">
        </div>
        <div class="carousel-item">
            <img src="imagens/banner3.png" class="d-block w-100" alt="Banner 3">
        </div>
    </div>
</div>
<?php } ?>

<div class="container mt-5 mb-5">

    <?php if ($busca != '' || $categoria != '') { ?>
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <span class="text-muted">
                Exibindo resultados para: <strong class="text-dark"><?php echo htmlspecialchars($busca ?: $categoria); ?></strong>
            </span>
            <a href="index.php" class="btn btn-outline-dark btn-sm">Ver todos os produtos</a>
        </div>
    <?php } ?>

    <?php if (mysqli_num_rows($resultado) == 0) { ?>
        <div class="text-center py-5">
            <p class="text-muted mb-3">Nenhum produto encontrado para essa busca ou categoria.</p>
            <a href="index.php" class="btn btn-dark">Voltar para a vitrine</a>
        </div>
    <?php } else { ?>
        <div class="row row-cols-1 row-cols-md-3 g-5">
            <?php while ($dados = mysqli_fetch_assoc($resultado)) { ?>
                <div class="col">
                    <div class="card border border-dark border-2 <?php if ($dados['imagemCostas'] != "") { echo 'card-produto'; } ?>">
                        
                        <div class="box-foto">
                            <img src="<?php echo $dados['imagemFrente']; ?>" class="card-img-top foto-frente" alt="">
                            <?php if ($dados['imagemCostas'] != "") { ?>
                                <img src="<?php echo $dados['imagemCostas']; ?>" class="card-img-top foto-costas" alt="">
                            <?php } ?>
                        </div>

                        <div class="card-body text-center">
                            <p class="card-text"><strong><?php echo $dados['nome']; ?></strong></p>
                            <p class="card-text">Categoria: <?php echo $dados['categoria']; ?></p>
                            <p class="card-text">R$ <?php echo number_format($dados['preco'], 2, ',', '.'); ?></p>

                            <a href="telas/comprar.php?codigo=<?php echo $dados['codigo']; ?>" class="btn btn-dark w-100">
                                <i class="bi bi-cart-plus"></i> Comprar
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    <?php if ($abrirCarrinho) { ?>
        document.addEventListener('DOMContentLoaded', function () {
            var offcanvasCarrinho = new bootstrap.Offcanvas(document.getElementById('popupCarrinho'));
            offcanvasCarrinho.show();
        });
    <?php } ?>
</script>

</body>
</html>