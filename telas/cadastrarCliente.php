<?php
    namespace Loja\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/cadastrar.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Cadastrar;

    $conexao = new Conexao();
    $cadastrar = new Cadastrar();
    $mensagem = "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
    <div class="menu show position-static"
     style="--bs-menu-min-width: 300px;">
  <form class="d-flex flex-column gap-3 p-3">
  <h1>Cadastrar Cliente</h1>
  
  <div>
      <label for="nome" class="form-label">Nome </label>
      <input type="nome" class="form-control" id="nome" placeholder="nome">
    </div>  
    <div>
      <label for="CPF" class="form-label">CPF </label>
      <input type="CPF" class="form-control" id="CPF" placeholder="CPF">
    </div> 
  <div>
     <div>
      <label for="telefone" class="form-label">Telefone </label>
      <input type="telefone" class="form-control" id="telefone" placeholder="telefone">
    </div> 
      <label for="exampleMenuFormEmail1" class="form-label">email </label>
      <input type="email" class="form-control" id="exampleMenuFormEmail1" placeholder="email@example.com">
    </div>
    <div>
      <label for="exampleMenuFormPassword1" class="form-label">senha</label>
      <input type="password" class="form-control" id="exampleMenuFormPassword1" placeholder="Password">
    </div>
    <div class="form-field">   
    </div>
    <div class="vstack gap-2">
      <button type="submit" class="btn-solid theme-primary">Entrar</button>
      <a class="theme-secondary" href="login.php">Login</a>
      
    </div>
  </form>
</div>
</head>
<body>
    <h1>Cadastrar Cliente</h1>
    <form method="POST">

        <label>Nome: </label>
        <input type = "text" id="nome" name="nome"/><br><br>

        <label>CPF: </label>
        <input type = "text" id="CPF" name="CPF"/><br><br>

        <label>Telefone: </label>
        <input type = "text" id="telefone" name="telefone"/><br><br>
        
        <label>Email: </label>
        <input type = "text" id="email" name="email"/><br><br>

        <label>Senha: </label>
        <input type = "text" id="senha" name="senha"/><br><br>

        <button type="submit">Cadastrar
            <?php
                if(isset($_POST['nome'])){
                    $nome = $_POST['nome'];
                    $CPF = $_POST['CPF'];
                    $telefone = $_POST['telefone'];
                    $email = $_POST['email']; 
                    $senha = $_POST['senha'];

                    $mensagem = $cadastrar->cadastrarCliente($conexao,$nome,$CPF,$telefone,$email,$senha);
                }
            ?>
        </button>
</form>

<?php
    if(isset($_POST['nome'])){
        echo $mensagem;
    }else{
        echo "Preencha os campos!";
    }
?>

    <button><a href="../index.php">Voltar</a></button>
</body>
</html>