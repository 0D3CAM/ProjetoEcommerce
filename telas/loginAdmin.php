<?php
namespace Loja\Projeto\Telas;

    require_once('../DAO/Conexao.php');
    require_once('../DAO/admin/loginAdmin.php');
    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Admin\Consultar\ConsultarAdmin;

    $conexao = new Conexao();
    $consultar = new ConsultarAdmin();
    $mensagem = "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
</head>
<body>
    <h1>Login Admin</h1>
    <form method="POST">

        <label>Nome: </label>
        <input type = "text" id="nome" name="nome"/><br><br>

        <label>Senha: </label>
        <input type = "text" id="senha" name="senha"/><br><br>

        <button type="submit">Entrar
            <?php
                if(isset($_POST['nome'])){
                    $nome = $_POST['nome']; 
                    $senha = $_POST['senha'];

                    $mensagem = $consultar->realizarLoginAdmin($conexao,$nome,$senha);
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
