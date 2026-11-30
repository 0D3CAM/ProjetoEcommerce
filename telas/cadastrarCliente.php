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