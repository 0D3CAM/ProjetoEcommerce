<?php
    namespace Loja\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/consultar.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Consultar;

    $conexao = new Conexao();
    $consultar = new Consultar();
    $mensagem = "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Cliente</title>
</head>
<body>
    <h1>Login Cliente</h1>
    <form method="POST">

        <label>Email: </label>
        <input type = "text" id="email" name="email"/><br><br>

        <label>Senha: </label>
        <input type = "text" id="senha" name="senha"/><br><br>

        <button type="submit">Entrar
            <?php
                if(isset($_POST['email'])){
                    $email = $_POST['email']; 
                    $senha = $_POST['senha'];

                    $mensagem = $consultar->realizarLogin($conexao,$email,$senha);
                }
            ?>
        </button>
    </form>

<?php
  if(isset($_POST['email'])){
        echo $mensagem;
    }else{
        echo "Preencha os campos!";
    }
?>

    <button><a href="../index.php">Voltar</a></button>
</body>
</html>
