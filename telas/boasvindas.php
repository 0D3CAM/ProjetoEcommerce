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

<nav class="navbar navbar-light bg-dak px-4 py-3">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>

<nav class="navbar md:navbar-expand bg-1">
  <div class="container-fluid">
    <a class="navbar-brand bg-white p-0" href="telas/index.php">
    </a>

    
    
    <button class="btn-icon navbar-toggler bg-light" type="button"data-bs-toggle="drawer" data-bs-target="#navbarDrawer">
      <span class="navbar-toggler-icon" aria-hidden="true"></span>
    </button>

    <dialog class="drawer drawer-start" id="navbarDrawer">
      <div class="drawer-header">
        
       <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#"><img src="../imagens/LOGO.PNG" alt="Logo" style="height: 150px; width: auto; object-fit: contain; display: block;">
        <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
      </div>
      
      <div class="drawer-body mb-2 md:mb-0">
        <ul class="nav navbar-nav me-auto">
             <form class="hstack gap-2" role="search">
          <input class="form-control w-30" type="search" placeholder="Pesquisar" aria-label="Pesquisar"/>
          <button class="btn-solid btn-icon theme-secondary" type="submit"><img src="../imagens/lupa.png" alt="" width="20" height="20">
            
          </button>
        </form>
       
          <li class="nav-item">
            <a  class="nav-link text-light" href="#">Ínicio</a>
          </li>
           </li>
          <li class="nav-item">
            <a  class="nav-link text-light" href="#">Produtos</a>
          </li>
           </li>
          <li class="nav-item">
            <a  class="nav-link text-light" href="#">Cupons</a>
          </li>
           </li>
          <li class="nav-item">
            <a  class="nav-link text-light" href="#">Pedidos</a>
          </li>
          <li class="nav-item">
            <a  class="nav-link text-light" href="#">configuração</a>
          </li>
        </ul>

      
      </div>
    </dialog>
  </div>

  
</nav>
<li class="nav-item ms-auto">
    <a href="#"
       class="nav-link text-light d-flex align-items-center gap-2">
        <i class="bi bi-cart3 fs-2"></i>
        <span class>Meu Carrinho</span>

    </a>
    <br>
</li>
</li>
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
                    <li><a class="dropdown-item text-danger" href="login.php">Sair</a></li>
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

<div class="container mt-5">
    <div class="row row-cols-3 g-5">

      
        <div class="col">
            <div class="card border border-dark border-2">
                <img src="../imagens/moletom.png" class="card-img-top" alt="Moletom">

                <div class="card-body text-center">
                    <p class="card-text">Moletom: Simples.</p>
                    <p class="card-text">Categoria: Moletom.</p>
                    <p class="card-text">R$: 150,00</p>

                    <button class="btn btn-dark w-100">
                        <i class="bi bi-cart-plus"></i>
                        Adicionar ao carrinho
                    </button>
                </div>
            </div>
        </div>

  
        <div class="col">
            <div class="card border border-dark border-2">
                <img src="../imagens/moletom.png" class="card-img-top" alt="Moletom">

                <div class="card-body text-center">
                    <p class="card-text">Moletom: Simples.</p>
                    <p class="card-text">Categoria: Moletom.</p>
                    <p class="card-text">R$: 150,00</p>

                    <button class="btn btn-dark w-100">
                        <i class="bi bi-cart-plus"></i>
                        Adicionar ao carrinho
                    </button>
                </div>
            </div>
        </div>

        
        <div class="col">
            <div class="card border border-dark border-2">
                <img src="../imagens/moletom.png" class="card-img-top" alt="Moletom">

                <div class="card-body text-center">
                    <p class="card-text">Moletom: Simples.</p>
                    <p class="card-text">Categoria: Moletom.</p>
                    <p class="card-text">R$: 150,00</p>

                    <button class="btn btn-dark w-100">
                        <i class="bi bi-cart-plus"></i>
                        Adicionar ao carrinho
                    </button>
                </div>
            </div>
        </div>

      
        <div class="col">
            <div class="card border border-dark border-2">
                <img src="../imagens/moletom.png" class="card-img-top" alt="Moletom">

                <div class="card-body text-center">
                    <p class="card-text">Moletom: Simples.</p>
                    <p class="card-text">Categoria: Moletom.</p>
                    <p class="card-text">R$: 150,00</p>

                    <button class="btn btn-dark w-100">
                        <i class="bi bi-cart-plus"></i>
                        Adicionar ao carrinho
                    </button>
                </div>
            </div>
        </div>

       
        <div class="col">
            <div class="card border border-dark border-2">
                <img src="../imagens/moletom.png" class="card-img-top" alt="Moletom">

                <div class="card-body text-center">
                    <p class="card-text">Moletom: Simples.</p>
                    <p class="card-text">Categoria: Moletom.</p>
                    <p class="card-text">R$: 150,00</p>

                    <button class="btn btn-dark w-100">
                        <i class="bi bi-cart-plus"></i>
                        Adicionar ao carrinho
                    </button>
                </div>
            </div>
        </div>

      
        <div class="col">
            <div class="card border border-dark border-2">
                <img src="../imagens/moletom.png" class="card-img-top" alt="Moletom">

                <div class="card-body text-center">
                    <p class="card-text">Moletom: Simples.</p>
                    <p class="card-text">Categoria: Moletom.</p>
                    <p class="card-text">R$: 150,00</p>

                    <button class="btn btn-dark w-100">
                        <i class="bi bi-cart-plus"></i>
                        Adicionar ao carrinho
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>


    
</body>
</html>