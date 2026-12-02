<?php
session_start();
if (!isset($_SESSION['nome'])) {
    header('location:login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Boas-vindas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja de Roupas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4 py-3">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php">NOME DA LOJA</a>

        <div class="dropdown">
            <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle fs-5"></i>
                <?php if (isset($_SESSION['nome'])): ?>
                    <span>Olá, <?php echo $_SESSION['nome']; ?></span>
                <?php endif; ?>
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <?php if (isset($_SESSION['nome'])): ?>
                    <li><a class="dropdown-item" href="minhaConta.php">Minha Conta</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php">Sair</a></li>
                <?php else: ?>
                    <li><a class="dropdown-item" href="telas/login.php">Entrar</a></li>
                    <li><a class="dropdown-item" href="telas/cadastrarCliente.php">Cadastrar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    <h1 style="text-align: center;">Bem-vindo à Loja!</h1>





    
</body>
</html>