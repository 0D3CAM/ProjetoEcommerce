<?php
    session_start();
    if (!isset($_SESSION['admin_nome'])) {
        header('location:telas/loginAdmin.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Moda Store</title>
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
        <a href="painelAdmin.php" class="text-white text-decoration-none text-center fs-4 fw-bold mb-4 px-3">
            MODA STORE
        </a>

        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a href="painelAdmin.php" class="nav-link active">
                    <i class="bi bi-house-door me-2"></i> Início
                </a>
            </li>
            <li class="nav-item">
                <a href="telas/cadastrarProduto.php" class="nav-link">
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
                <a href="telas/consultarCliente.php" class="nav-link">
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
                    <h3 class="fw-bold mb-0">Dashboard</h3>
                    <small class="text-muted">Bem-vindo ao sistema!</small>
                </div>

                <form class="d-flex" style="width: 320px;" method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="busca" class="form-control bg-light border-start-0" placeholder="Pesquisar Produtos">
                    </div>
                </form>

                <div class="dropdown">
                    <button class="btn btn-outline-dark dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi