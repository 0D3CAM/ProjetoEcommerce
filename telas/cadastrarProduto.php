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
    $produtoAtualizado = null;
    $codigoPesquisado = "";

    if (isset($_POST['nome'])) {
        $nome = $_POST['nome'];
        $descricao = $_POST['descricao'];
        $preco = (float) $_POST['preco'];
        $categoria = $_POST['categoria'];
        $colecao = $_POST['colecao'];

        $nomeFrente = $_FILES['imagemFrente']['name'];
        move_uploaded_file($_FILES['imagemFrente']['tmp_name'], "../imagens/" . $nomeFrente);
        $imagemFrente = "imagens/" . $nomeFrente;

        $imagemCostas = "";
        if ($_FILES['imagemCostas']['name'] != "") {
            $nomeCostas = $_FILES['imagemCostas']['name'];
            move_uploaded_file($_FILES['imagemCostas']['tmp_name'], "../imagens/" . $nomeCostas);
            $imagemCostas = "imagens/" . $nomeCostas;
        }

        $resultado = $cadastrar->cadastrarProduto(
            $conexao,
            $nome,
            $descricao,
            $preco,
            $categoria,
            $colecao,
            $imagemFrente,
            $imagemCostas,
            "1"
        );
    }

    if (isset($_POST['codigo'])) {
        $codigo = (int) $_POST['codigo'];
        $codigoPesquisado = $codigo;
        $campo = $_POST['campo'];

        if (($campo == "imagemFrente" || $campo == "imagemCostas") && $_FILES['novaFoto']['name'] != "") {
            $nomeFoto = $_FILES['novaFoto']['name'];
            move_uploaded_file($_FILES['novaFoto']['tmp_name'], "../imagens/" . $nomeFoto);
            $novoDado = "imagens/" . $nomeFoto;

            $resultadoAtualizar = $atualizar->atualizarProduto(
                $conexao,
                $codigo,
                $campo,
                $novoDado
            );
        } else if ($campo != "imagemFrente" && $campo != "imagemCostas" && $_POST['novoDado'] != "") {
            $novoDado = $_POST['novoDado'];

            $resultadoAtualizar = $atualizar->atualizarProduto(
                $conexao,
                $codigo,
                $campo,
                $novoDado
            );
        }

        $conn = $conexao->conectar();
        $sql = "SELECT * FROM produto WHERE codigo = '$codigo'";
        $res = mysqli_query($conn, $sql);
        $produtoAtualizado = mysqli_fetch_assoc($res);
    }

    if (isset($_POST['codigoExcluir'])) {
        $codigoExcluir = (int) $_POST['codigoExcluir'];

        $resultadoExcluir = $excluir->excluirProduto(
            $conexao,
            $codigoExcluir
        );
    }

    $conn = $conexao->conectar();
    $lista = "SELECT * FROM produto ORDER BY codigo DESC";
    $listaProdutos = mysqli_query($conn, $lista);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - Moda Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/estiloAdmin.css">
</head>
<body>

<div class="d-flex">
    <aside class="sidebar d-flex flex-column py-4">
        <a href="painelAdmin.php" class="text-white text-decoration-none text-center fs-4 fw-bold mb-4 px-3">
            MODA STORE
        </a>

        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a href="../painelAdmin.php" class="nav-link">
                    <i class="bi bi-house-door me-2"></i> Início
                </a>
            </li>
            <li class="nav-item">
                <a href="cadastrarProduto.php" class="nav-link active">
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
                    <h3 class="fw-bold mb-0">Produtos</h3>
                    <small class="text-muted">Cadastro de novas peças no catálogo</small>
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
                
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0"><i class="bi bi-list-ul me-2"></i>Produtos Cadastrados</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th>Código</th>
                                            <th>Nome</th>
                                            <th>Categoria</th>
                                            <th>Preço</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($prod = mysqli_fetch_assoc($listaProdutos)) { ?>
                                            <tr>
                                                <td class="fw-bold"><?php echo $prod['codigo']; ?></td>
                                                <td><?php echo $prod['nome']; ?></td>
                                                <td><?php echo $prod['categoria']; ?></td>
                                                <td>R$ <?php echo number_format($prod['preco'], 2, ',', '.'); ?></td>
                                                <td>
                                                    <?php if ($prod['ativo'] == 1) { ?>
                                                        <span class="badge bg-success">Ativo</span>
                                                    <?php } else { ?>
                                                        <span class="badge bg-secondary">Inativo</span>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2"></i>Cadastrar Novo Produto</h5>
                        </div>
                        <div class="card-body p-4">

                            <form method="POST" enctype="multipart/form-data">
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold">Nome da Peça</label>
                                        <input type="text" name="nome" id="inputNome" class="form-control" oninput="atualizarPrevia()" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Preço (R$)</label>
                                        <input type="number" step="0.01" name="preco" id="inputPreco" class="form-control" oninput="atualizarPrevia()" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Categoria</label>
                                        <select name="categoria" id="inputCategoria" class="form-select" onchange="atualizarPrevia()" required>
                                            <option value="Camisetas">Camisetas</option>
                                            <option value="Calças">Calças</option>
                                            <option value="Moletons">Moletons</option>
                                            <option value="Vestidos">Vestidos</option>
                                            <option value="Jaquetas">Jaquetas</option>
                                            <option value="Acessórios">Acessórios</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Coleção</label>
                                        <input type="text" name="colecao" id="inputColecao" class="form-control" oninput="atualizarPrevia()">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Descrição</label>
                                    <textarea name="descricao" class="form-control" rows="3"></textarea>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Foto Frente</label>
                                        <div class="input-group">
                                            <input type="file" name="imagemFrente" id="inputFrente" class="form-control" onchange="mostrarFotos()" required>
                                            <button type="button" class="btn btn-outline-danger" onclick="limparFoto('frente')">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Foto Costas</label>
                                        <div class="input-group">
                                            <input type="file" name="imagemCostas" id="inputCostas" class="form-control" onchange="mostrarFotos()">
                                            <button type="button" class="btn btn-outline-danger" onclick="limparFoto('costas')">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                                    <a href="../painelAdmin.php" class="btn btn-outline-secondary">Voltar ao Início</a>
                                    <button type="submit" class="btn btn-dark px-4">Salvar Produto</button>
                                </div>
                            </form>

                            <?php if ($resultado != "") { ?>
                                <div class="alert alert-success mt-3 mb-0"><?php echo $resultado; ?></div>
                            <?php } ?>

                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0"><i class="bi bi-arrow-repeat me-2"></i>Atualizar Produto</h5>
                        </div>
                        <div class="card-body p-4">

                            <form method="POST" enctype="multipart/form-data">
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Código do Produto</label>
                                        <input type="number" name="codigo" class="form-control" value="<?php echo $codigoPesquisado; ?>" required>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold">Campo</label>
                                        <select name="campo" class="form-select">
                                            <option value="nome">Nome</option>
                                            <option value="preco">Preço</option>
                                            <option value="categoria">Categoria</option>
                                            <option value="colecao">Coleção</option>
                                            <option value="descricao">Descrição</option>
                                            <option value="ativo">Ativo</option>
                                            <option value="imagemFrente">Foto Frente</option>
                                            <option value="imagemCostas">Foto Costas</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Novo Dado (Texto / Valor)</label>
                                        <input type="text" name="novoDado" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nova Foto (se escolheu Foto)</label>
                                        <input type="file" name="novaFoto" class="form-control">
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                                    <a href="../painelAdmin.php" class="btn btn-outline-secondary">Voltar ao Início</a>
                                    <button type="submit" class="btn btn-dark px-4">Atualizar Produto</button>
                                </div>
                            </form>

                            <?php if ($resultadoAtualizar != "") { ?>
                                <div class="alert alert-success mt-3 mb-0"><?php echo str_replace("<br>", "", $resultadoAtualizar); ?></div>
                            <?php } ?>

                        </div>
                    </div>

                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0"><i class="bi bi-trash me-2"></i>Excluir Produto</h5>
                        </div>
                        <div class="card-body p-4">

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Código do Produto</label>
                                    <input type="number" name="codigoExcluir" class="form-control" required>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                                    <a href="../painelAdmin.php" class="btn btn-outline-secondary">Voltar ao Início</a>
                                    <button type="submit" class="btn btn-danger px-4">Excluir Produto</button>
                                </div>
                            </form>

                            <?php if ($resultadoExcluir != "") { ?>
                                <div class="alert alert-danger mt-3 mb-0"><?php echo str_replace("<br>", "", $resultadoExcluir); ?></div>
                            <?php } ?>

                        </div>
                    </div>

                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">Prévia do Anúncio</h5>
                        </div>
                        <div class="card-body p-4 d-flex align-items-start justify-content-center">
                            
                            <div class="col sticky-top" style="max-width: 280px; top: 20px;">
                                <div class="card border border-dark border-2 card-produto">
                                    <?php if ($produtoAtualizado != null) { ?>
                                        <img src="../<?php echo $produtoAtualizado['imagemFrente']; ?>" id="previaFrente" class="card-img-top foto-frente" style="height: 250px; object-fit: cover;">
                                        <img src="../<?php echo $produtoAtualizado['imagemCostas']; ?>" id="previaCostas" class="card-img-top foto-costas" style="height: 250px; object-fit: cover;">

                                        <div class="card-body text-center">
                                            <p class="card-text fw-bold mb-1" id="previaNome"><?php echo $produtoAtualizado['nome']; ?></p>
                                            <p class="card-text text-muted small mb-1" id="previaCategoria"><?php echo $produtoAtualizado['categoria']; ?></p>
                                            <p class="card-text fw-bold fs-5 mb-3" id="previaPreco">R$ <?php echo number_format($produtoAtualizado['preco'], 2, ',', '.'); ?></p>

                                            <a href="#" class="btn btn-dark w-100">
                                                <i class="bi bi-cart-plus"></i> Comprar
                                            </a>
                                        </div>
                                    <?php } else { ?>
                                        <img src="" id="previaFrente" class="card-img-top foto-frente" style="height: 250px; object-fit: cover;">
                                        <img src="" id="previaCostas" class="card-img-top foto-costas" style="height: 250px; object-fit: cover;">

                                        <div class="card-body text-center">
                                            <p class="card-text fw-bold mb-1" id="previaNome">Nome da Peça</p>
                                            <p class="card-text text-muted small mb-1" id="previaCategoria">Camisetas</p>
                                            <p class="card-text fw-bold fs-5 mb-3" id="previaPreco">R$ 0,00</p>

                                            <a href="#" class="btn btn-dark w-100">
                                                <i class="bi bi-cart-plus"></i> Comprar
                                            </a>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function atualizarPrevia() {
        let nome = document.getElementById('inputNome').value;
        let preco = document.getElementById('inputPreco').value;
        let categoria = document.getElementById('inputCategoria').value;
        let colecao = document.getElementById('inputColecao').value;

        document.getElementById('previaNome').innerText = nome ? nome : 'Nome da Peça';
        document.getElementById('previaCategoria').innerText = colecao ? categoria + ' • ' + colecao : categoria;
        document.getElementById('previaPreco').innerText = preco ? 'R$ ' + parseFloat(preco).toFixed(2).replace('.', ',') : 'R$ 0,00';
    }

    function mostrarFotos() {
        let frente = document.getElementById('inputFrente').files[0];
        let costas = document.getElementById('inputCostas').files[0];

        if (frente) {
            document.getElementById('previaFrente').src = URL.createObjectURL(frente);
        }
        if (costas) {
            document.getElementById('previaCostas').src = URL.createObjectURL(costas);
        } else if (frente) {
            document.getElementById('previaCostas').src = URL.createObjectURL(frente);
        }
    }
    function limparFoto(lado) {
        if (lado == 'frente') {
            document.getElementById('inputFrente').value = "";
            document.getElementById('previaFrente').src = "";

            if (!document.getElementById('inputCostas').files[0]) {
                document.getElementById('previaCostas').src = "";
            }
        }
        if (lado == 'costas') {
            document.getElementById('inputCostas').value = "";
            document.getElementById('previaCostas').src = document.getElementById('previaFrente').src;
        }
    }
</script>
</body>
</html>