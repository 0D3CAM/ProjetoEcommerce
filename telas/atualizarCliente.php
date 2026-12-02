<?php
    namespace Clinica\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/atualizar.php');

    use Clinica\Projeto\DAO\Conexao;
    use Clinica\Projeto\DAO\Atualizar;

    $conexao = new Conexao();
    $atualizar = new Atualizar();
    $mensagem = "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Cliente</title>
</head>
<body>
    <h1>Atualizar Cliente</h1>
    <form method="POST">

        <label>Código: </label>
        <input type = "text" id="codigo" name="codigo"/><br><br>

        <label>Escolha uma das opções abaixo: </label>
        <select name="campo" id="campo">
            <option value="nome">Nome</option>
            <option value="telefone">Telefone</option> 
            <option value="email">email</option>
            <option value="senha">senha</option>
            <option value="endereco">Endereço</option>       
        </select><br><br>

        <label>Novo dado: </label>
        <input type = "text" id="novoDado" name="novoDado"/><br><br>

        <button type="submit">Atualizar
            <?php
                if(isset($_POST['codigo'])){
                    $codigo = $_POST['codigo'];
                    $campo = $_POST['campo'];
                    $novoDado = $_POST['novoDado'];

                    $mensagem = $atualizar->atualizarVeterinario($conexao,$codigo,$campo,$novoDado);
                }
            ?>
        </button>
</form>

<?php
    if(isset($_POST['codigo'])){
        echo $mensagem;
    }else{
        echo "Preencha os campos!";
    }
?>

    <button><a href="../index.php">Voltar</a></button>
</body>
</html>