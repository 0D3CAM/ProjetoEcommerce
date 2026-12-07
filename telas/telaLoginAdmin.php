<?php
    namespace Loja\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/consultar.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Consultar;

    $conexao = new Conexao();
    $consultar = new Consultar();
    $mensagem = "";

    if (isset($_POST['nome'])) {

        if (!empty($_POST['nome']) && !empty($_POST['senha'])) {

            $nome = $_POST['nome'];
            $senha = $_POST['senha'];

            $mensagem = $consultar->realizarLoginAdmin($conexao, $nome, $senha);

        } else {
            $mensagem = "Preencha os campos!";
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <style>

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #121212;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 25px;
            background-color: #1c1c1c;
            border: 1px solid #444;
            border-radius: 12px;
        }

        .login-card h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            user-select: none;
            cursor: default;
        }

        .mensagem {
            text-align: center;
            margin-top: 15px;
        }

        .voltar {
            display: block;
            text-align: center;
            margin-top: 15px;
        }

    </style>

</head>

<body>

    <div class="login-card">

        <form method="POST" class="d-flex flex-column gap-3">

            <h1>Login Admin</h1>

            <div>
                <label for="inputUsuario" class="form-label">
                    usuário
                </label>

                <input type="text"
                       class="form-control"
                       id="inputUsuario"
                       name="nome"
                       placeholder="Nome de usuário"
                       required>
            </div>

            <div>
                <label for="inputSenha" class="form-label">
                    senha
                </label>

                <input type="password"
                       class="form-control"
                       id="inputSenha"
                       name="senha"
                       placeholder="Senha"
                       required>
            </div>

            <div class="vstack gap-2">

                <button type="submit" class="btn btn-dark">
                    Entrar
                </button>

            </div>

        </form>

        <div class="mensagem">

            <?php
                if (isset($_POST['nome'])) {
                    echo $mensagem;
                }
            ?>

        </div>

        <a href="../index.php" class="btn btn-outline-secondary w-100 voltar">
            Voltar
        </a>

    </div>

</body>
</html>