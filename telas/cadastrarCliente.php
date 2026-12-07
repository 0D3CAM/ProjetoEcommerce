<?php
    namespace Loja\Projeto\Telas;
    session_start();
    session_unset();//isso aqui zera os bugs de aparecer logado com outro usuario ja aconteceu 3 vezes de logar com o usuario do samuel

    require_once('../DAO/conexao.php');
    require_once('../DAO/cadastrar.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Cadastrar;

    $conexao = new Conexao();
    $cadastrar = new Cadastrar();
    $mensagem = "";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (
            !empty($_POST['nome']) &&
            !empty($_POST['CPF']) &&
            !empty($_POST['telefone']) &&
            !empty($_POST['email']) &&
            !empty($_POST['senha'])
        ) {

            $nome = $_POST['nome'];
            $CPF = $_POST['CPF'];
            $telefone = $_POST['telefone'];
            $email = $_POST['email'];
            $senha = $_POST['senha'];

            $mensagem = $cadastrar->cadastrarCliente(
                $conexao,
                $nome,
                $CPF,
                $telefone,
                $email,
                $senha
            ); header('location:boasvindas.php');
            exit;

        } else {
            $mensagem = "Preencha todos os campos!";
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastre-se</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body {
            min-height: 100vh;
            background-color: #080808;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: white;
        }

        .cadastro-card {
            width: 100%;
            max-width: 450px;
            background-color: #101010;
            padding: 30px;
            border: 1px solid #303030;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }

        .cadastro-card h1 {
            text-align: center;
            font-size: 30px;
            margin-bottom: 25px;
            color: white;
        }

        .form-label {
            color: #eeeeee;
            margin-bottom: 7px;
        }

        .form-control {
            background-color: #080808;
            color: white;
            border: 1px solid #444;
            padding: 11px;
        }

        .form-control:focus {
            background-color: #080808;
            color: white;
            border-color: #0d8cff;
            box-shadow: 0 0 0 0.2rem rgba(13, 140, 255, 0.15);
        }

        .form-control::placeholder {
            color: #858585;
        }

        .btn-cadastrar {
            background-color: #0d8cff;
            color: white;
            border: none;
            padding: 11px;
            border-radius: 7px;
            transition: 0.3s;
        }

        .btn-cadastrar:hover {
            background-color: #0875d1;
            color: white;
        }

        .links {
            margin-top: 18px;
            text-align: center;
        }

        .links a {
            color: #bdbdbd;
            text-decoration: none;
            font-size: 14px;
        }

        .links a:hover {
            color: #0d8cff;
            text-decoration: underline;
        }

        .mensagem {
            text-align: center;
            margin-top: 15px;
            color: #eeeeee;
            font-size: 14px;
        }

        .btn-voltar {
            width: 100%;
            margin-top: 18px;
            border: 1px solid #555;
            color: #ccc;
            padding: 9px;
        }

        .btn-voltar:hover {
            background-color: #303030;
            color: white;
        }

    </style>

</head>

<body>

    <div class="cadastro-card">

        <form method="POST" class="d-flex flex-column gap-3">

            <h1>Cadastrar Cliente</h1>

            <div>
                <label for="nome" class="form-label">Nome</label>

                <input type="text"
                       class="form-control"
                       id="nome"
                       name="nome"
                       placeholder="Digite seu nome"
                       required>
            </div>

            <div>
                <label for="CPF" class="form-label">CPF</label>

                <input type="text"
                       class="form-control"
                       id="CPF"
                       name="CPF"
                       placeholder="Digite seu CPF"
                       required>
            </div>

            <div>
                <label for="telefone" class="form-label">Telefone</label>

                <input type="tel"
                       class="form-control"
                       id="telefone"
                       name="telefone"
                       placeholder="Digite seu telefone"
                       required>
            </div>

            <div>
                <label for="email" class="form-label">Email</label>

                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       placeholder="email@example.com"
                       required>
            </div>

            <div>
                <label for="senha" class="form-label">Senha</label>

                <input type="password"
                       class="form-control"
                       id="senha"
                       name="senha"
                       placeholder="Crie uma senha"
                       required>
            </div>

            <button type="submit" class="btn btn-cadastrar">
                Cadastrar
            </button>

        </form>

        <div class="links">

            <a href="login.php">
                Já possui uma conta? Faça login
            </a>

        </div>

        <a href="../index.php" class="btn btn-voltar">
            Voltar
        </a>

    </div>

</body>
</html>