<?php
    namespace Loja\Projeto\Telas;

    session_start();

    require_once('../DAO/conexao.php');

    use Loja\Projeto\DAO\Conexao;

    $conexao = new Conexao();
    $conn = $conexao->conectar();

    $codigo = isset($_GET['codigo']) ? (int) $_GET['codigo'] : 0;

    $sql = "SELECT * FROM produto WHERE codigo = '$codigo' AND ativo = 1";
    $res = mysqli_query($conn, $sql);
    $produto = mysqli_fetch_assoc($res);

    if (!$produto) {
        header('location: ../index.php');
        exit;
    }

    if (!isset($_SESSION['carrinho'])) {
        $_SESSION['carrinho'] = [];
    }

    $abrirCarrinho = false;
    $avisoEstoque  = "";

    // Adicionar item ao carrinho (validando estoque real)
    if (isset($_POST['tamanho'])) {
        $tamanhoEscolhido = $_POST['tamanho'];
        $chave = $codigo . "_" . $tamanhoEscolhido;

        $resEstAdd = mysqli_query($conn, "SELECT qtde FROM estoque WHERE produto_codigo = '$codigo' AND tamanho = '$tamanhoEscolhido'");
        $rowEstAdd = mysqli_fetch_assoc($resEstAdd);
        $maxDisponivel = $rowEstAdd ? (int) $rowEstAdd['qtde'] : 0;

        $qtdeAtualNoCarrinho = isset($_SESSION['carrinho'][$chave]) ? $_SESSION['carrinho'][$chave]['qtde'] : 0;

        if ($maxDisponivel <= 0) {
            $avisoEstoque = "Este tamanho acabou de esgotar.";
        } elseif ($qtdeAtualNoCarrinho + 1 > $maxDisponivel) {
            $avisoEstoque = "Estoque máximo atingido para o tamanho $tamanhoEscolhido.";
            $abrirCarrinho = true;
        } else {
            if (isset($_SESSION['carrinho'][$chave])) {
                $_SESSION['carrinho'][$chave]['qtde']++;
            } else {
                $_SESSION['carrinho'][$chave] = [
                    'codigo' => $produto['codigo'],
                    'nome' => $produto['nome'],
                    'preco' => $produto['preco'],
                    'imagem' => $produto['imagemFrente'],
                    'tamanho' => $tamanhoEscolhido,
                    'qtde' => 1
                ];
            }
            $abrirCarrinho = true;
        }
    }

    // Alterar quantidade ou remover item dentro do pop-up (validando limite do estoque no botão +)
    if (isset($_POST['acao_carrinho'], $_POST['chave'])) {
        $chave = $_POST['chave'];

        if (isset($_SESSION['carrinho'][$chave])) {
            if ($_POST['acao_carrinho'] === 'mais') {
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
            } elseif ($_POST['acao_carrinho'] === 'menos') {
                $_SESSION['carrinho'][$chave]['qtde']--;
                if ($_SESSION['carrinho'][$chave]['qtde'] <= 0) {
                    unset($_SESSION['carrinho'][$chave]);
                }
            } elseif ($_POST['acao_carrinho'] === 'remover') {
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

    // Busca todos os tamanhos do produto (inclusive os zerados, para bloquear)
    $sqlEstoque = "SELECT * FROM estoque WHERE produto_codigo = '$codigo'";
    $resEstoque = mysqli_query($conn, $sqlEstoque);

    $tamanhosLista   = [];
    $temAlgumEstoque = false;

    while ($est = mysqli_fetch_assoc($resEstoque)) {
        $tamanhosLista[] = $est;
        if ($est['qtde'] > 0) {
            $temAlgumEstoque = true;
        }
    }

    $sqlOutros = "SELECT * FROM produto WHERE ativo = 1 AND codigo != '$codigo' ORDER BY RAND() LIMIT 3";
    $resOutros = mysqli_query($conn, $sqlOutros);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $produto['nome']; ?> - Loja de Roupas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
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
        .offcanvas {
            transition: transform 0.35s cubic-bezier(0.25, 1, 0.5, 1) !important;
        }

        .card-produto {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .card-produto:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark px-4 py-3">
    <div class="container-fluid position-relative">
        <a href="<?php echo isset($_SESSION['nome']) ? 'boasvindas.php' : '../index.php'; ?>" class="text-white text-decoration-none d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left fs-5"></i>
            <span class="fw-semibold">Voltar à home</span>
        </a>

        <a href="../index.php" class="navbar-brand py-0 m-0 position-absolute top-50 start-50 translate-middle">
            <img src="../imagens/LOGO.png" alt="Logo" style="height: 45px; width: auto; object-fit: contain;">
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
                        <li><a class="dropdown-item" href="minhaConta.php"><i class="bi bi-person-gear me-2"></i>Minha Conta</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="sair.php"><i class="bi bi-box-arrow-right me-2"></i>Sair</a></li>
                    <?php } else { ?>
                        <li><a class="dropdown-item" href="login.php"><i class="bi bi-box-arrow-in-right me-2"></i>Entrar</a></li>
                        <li><a class="dropdown-item" href="cadastrarCliente.php"><i class="bi bi-person-plus me-2"></i>Cadastrar</a></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- POP-UP DO CARRINHO (OFFCANVAS LATERAL) -->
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
                        <img src="../<?php echo $item['imagem']; ?>" class="border border-dark" style="width: 65px; height: 65px; object-fit: cover;" alt="">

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
                    <a href="finalizarCompra.php" class="btn btn-dark w-100 btn-lg">
                        Finalizar Compra
                    </a>
                <?php } else { ?>
                    <a href="login.php" class="btn btn-dark w-100 btn-lg">
                        Faça login para finalizar
                    </a>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>

<div class="container my-5">
    <div class="row g-5 align-items-start">

        <div class="col-md-6">
            <div class="border border-dark border-2 mb-3">
                <img src="../<?php echo $produto['imagemFrente']; ?>" id="fotoPrincipal" class="w-100" style="height: 450px; object-fit: cover;" alt="">
            </div>

            <?php if ($produto['imagemCostas'] != "") { ?>
                <div class="d-flex gap-2">
                    <img src="../<?php echo $produto['imagemFrente']; ?>" onclick="trocarFoto(this.src)" class="border border-dark" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;" alt="">
                    <img src="../<?php echo $produto['imagemCostas']; ?>" onclick="trocarFoto(this.src)" class="border border-dark" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;" alt="">
                </div>
            <?php } ?>
        </div>

        <div class="col-md-6">
            <p class="text-muted mb-1">
                <?php echo $produto['categoria']; ?>
                <?php if ($produto['colecao'] != "") { echo " • " . $produto['colecao']; } ?>
            </p>
            <h2 class="fw-bold mb-3"><?php echo $produto['nome']; ?></h2>
            <h3 class="fw-bold mb-4">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></h3>

            <?php if ($produto['descricao'] != "") { ?>
                <p class="mb-4"><?php echo $produto['descricao']; ?></p>
            <?php } ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label fw-bold d-block">Tamanho</label>
                    <?php if (!empty($tamanhosLista)) { ?>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($tamanhosLista as $est) { ?>
                                <?php if ($est['qtde'] > 0) { ?>
                                    <input type="radio" class="btn-check" name="tamanho" id="tam_<?php echo $est['codigo']; ?>" value="<?php echo $est['tamanho']; ?>" required>
                                    <label class="btn btn-outline-dark fw-semibold px-3 py-2" for="tam_<?php echo $est['codigo']; ?>">
                                        <?php echo $est['tamanho']; ?>
                                    </label>
                                <?php } else { ?>
                                    <button type="button" class="btn btn-outline-secondary text-decoration-line-through opacity-50 fw-semibold px-3 py-2" disabled title="Esgotado">
                                        <?php echo $est['tamanho']; ?>
                                    </button>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    <?php } else { ?>
                        <div class="alert alert-secondary mb-0">Produto esgotado no momento.</div>
                    <?php } ?>
                </div>

                <?php if ($temAlgumEstoque) { ?>
                    <button type="submit" class="btn btn-dark btn-lg w-100">
                        <i class="bi bi-cart-plus"></i> Adicionar ao Carrinho
                    </button>
                <?php } else { ?>
                    <button type="button" class="btn btn-secondary btn-lg w-100" disabled>
                        Produto Esgotado
                    </button>
                <?php } ?>
            </form>
        </div>

    </div>

    <?php if (mysqli_num_rows($resOutros) > 0) { ?>
        <hr class="my-5">
        <h4 class="fw-bold mb-4">Outros Produtos</h4>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php while ($outro = mysqli_fetch_assoc($resOutros)) { ?>
                <div class="col">
                    <div class="card border border-dark border-2 <?php if ($outro['imagemCostas'] != "") { echo 'card-produto'; } ?>">
                        <div class="box-foto">
                            <img src="../<?php echo $outro['imagemFrente']; ?>" class="card-img-top foto-frente" alt="">
                            <?php if ($outro['imagemCostas'] != "") { ?>
                                <img src="../<?php echo $outro['imagemCostas']; ?>" class="card-img-top foto-costas" alt="">
                            <?php } ?>
                        </div>

                        <div class="card-body text-center">
                            <p class="card-text mb-1"><strong><?php echo $outro['nome']; ?></strong></p>
                            <p class="card-text text-muted small mb-1"><?php echo $outro['categoria']; ?></p>
                            <p class="card-text fw-bold mb-3">R$ <?php echo number_format($outro['preco'], 2, ',', '.'); ?></p>

                            <a href="comprar.php?codigo=<?php echo $outro['codigo']; ?>" class="btn btn-dark w-100">
                                Ver Detalhes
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
    function trocarFoto(caminho) {
        document.getElementById('fotoPrincipal').src = caminho;
    }

    <?php if ($abrirCarrinho) { ?>
        document.addEventListener('DOMContentLoaded', function () {
            var offcanvasCarrinho = new bootstrap.Offcanvas(document.getElementById('popupCarrinho'));
            offcanvasCarrinho.show();
        });
    <?php } ?>
</script>
</body>
</html>