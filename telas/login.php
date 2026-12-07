<?php
    namespace Loja\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/consultar.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Consultar;

    $conexao = new Conexao();
    $consultar = new Consultar();
    $mensagem = "";

    if (isset($_POST['email'])) {

        if (!empty($_POST['email']) && !empty($_POST['senha'])) {

            $email = $_POST['email'];
            $senha = $_POST['senha'];

            $mensagem = $consultar->realizarLogin($conexao, $email, $senha);

        } else {
            $mensagem = "Preencha os campos!";
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Cliente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <script type="module"
            src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js">
    </script>

    <style>

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 25px;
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

            <h1>Login</h1>

            <div>
                <label for="exampleMenuFormEmail1" class="form-label">
                    email
                </label>

                <input type="email"
                       class="form-control"
                       id="exampleMenuFormEmail1"
                       name="email"
                       placeholder="email@example.com"
                       required>
            </div>

            <div>
                <label for="exampleMenuFormPassword1" class="form-label">
                    senha
                </label>

                <input type="password"
                       class="form-control"
                       id="exampleMenuFormPassword1"
                       name="senha"
                       placeholder="Password"
                       required>
            </div>

            <div class="vstack gap-2">

                <button type="submit" class="btn-solid theme-primary">
                    Entrar
                </button>

                <a class="theme-secondary" href="cadastrarCliente.php">
                    Cadastre-se
                </a>

                <a class="theme-secondary" href="#">
                    Esqueceu a senha?
                </a>

            </div>

        </form>

        <div class="mensagem">

            <?php
                if (isset($_POST['email'])) {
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