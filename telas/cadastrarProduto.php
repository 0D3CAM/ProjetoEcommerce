<?php
    namespace Loja\Projeto\Telas;

    session_start();
    if (!isset($_SESSION['admin_nome'])) {
        header('location:loginAdmin.php');
        exit;
    }

    require_once('../DAO/conexao.php');
    require_once('../DAO/cadastrar.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Cadastrar;

    $conexao = new Conexao();
    $cadastrar = new Cadastrar();$mensagem = "";

    if (isset($_POST['nome'])) {$nome = $_POST['nome'];$descricao = $_POST['descricao'];$preco = (float) str_replace(',', '.', $_POST['preco']);$categoria = $_POST['categoria'];$colecao = $_POST['colecao'];$ativo = 1;

        $imagemFrente = "";
        if (isset($_FILES['imagemFrente']) &&$_FILES['imagemFrente']['error'] == 0) {
            $nomeFrente = uniqid() . "_" . basename($_FILES['imagemFrente']['name']);
            move_uploaded_file($_FILES['imagemFrente']['tmp_name'], "../imagens/" . $nomeFrente);
            $imagemFrente = "imagens/" . $nomeFrente;
        }

        $imagemCostas = "";
        if (isset($_FILES['imagemCostas']) &&$_FILES['imagemCostas']['error'] == 0) {
            $nomeCostas = uniqid() . "_" . basename($_FILES['imagemCostas']['name']);
            move_uploaded_file($_FILES['imagemCostas']['tmp_name'], "../imagens/" . $nomeCostas);
            $imagemCostas = "imagens/" . $nomeCostas;
        }

        $mensagem = $cadastrar->cadastrarProduto($conexao, $nome,$descricao, $preco,$categoria, $colecao,$imagemFrente, $imagemCostas,$ativo
        );
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - Moda Store</title>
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
                <a href="cadastrarProduto.php" class="nav-link active">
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
                <a href="#" class="nav-link">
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
            <div class="card border-0 shadow-sm" style="max-width: 800px;">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2"></i>Cadastrar Novo Produto</h5>
                </div>
                <div class="card-body p-4">

                    <?php if ($mensagem != ""): ?>
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <?php echo $mensagem; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-semibold">Nome da Peça</label>
                                <input type="text" name="nome" class="form-control" placeholder="Ex: Camiseta Oversized Preta" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Preço (R$)</label>
                                <input type="text" name="preco" class="form-control" placeholder="89.90" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Categoria</label>
                                <select name="categoria" class="form-select" required>
                                    <option value="">Selecione...</option>
                                    <option value="Camisetas">Camisetas</option>
                                    <option value="Calças">Calças</option>
                                    <option value="Moletons">Moletons</option>
                                    <option value="Vestidos">Vestidos</option>
                                    <option value="Jaquetas">Jaquetas</option>
                                    <option value="Acessórios">Acessórios</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Coleção</label>