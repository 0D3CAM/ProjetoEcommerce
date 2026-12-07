<?php
    session_start();

    if (!isset($_SESSION['nome'])) {
        header('Location: login.php');
        exit;
    }

    if (!isset($_GET['pedido'])) {
        header('Location: boasvindas.php');
        exit;
    }

    require_once('../DAO/conexao.php');
    use Loja\Projeto\DAO\Conexao;

    $conexao = new Conexao();
    $conn = $conexao->conectar();

    $pedidoCodigo = $_GET['pedido'];
    $linkFatura   = $_GET['fatura'] ?? '';
    $asaasToken   = 'SUA_CHAVE_API_ASAAS_AQUI';

    // 1. Busca os dados do pedido
    $sqlPedido = "SELECT * FROM pedido WHERE codigo = '$pedidoCodigo'";
    $resPedido = mysqli_query($conn, $sqlPedido);
    $pedido    = mysqli_fetch_assoc($resPedido);

    // 2. Se ainda estiver Pendente, consulta o Asaas para ver se já foi pago
    if ($pedido['status'] == 'Pendente' && !empty($pedido['mpID'])) {
        $ch = curl_init("https://sandbox.asaas.com/api/v3/payments/" . $pedido['mpID']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "access_token: " . $asaasToken,
            "User-Agent: LojaVortex"
        ]);
        $resAsaas = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (isset($resAsaas['status']) && ($resAsaas['status'] == 'CONFIRMED' || $resAsaas['status'] == 'RECEIVED')) {
            mysqli_query($conn, "UPDATE pedido SET status = 'Pago' WHERE codigo = '$pedidoCodigo'");
            $pedido['status'] = 'Pago';
        }
    }

    $tokenPedido = "VTX-" . $pedido['codigo'];

    // 3. Busca os itens comprados (sem p.imagem)
    $sqlItens = "SELECT i.qtde, i.precoUnitario, i.tamanho, p.nome
                 FROM itensPedido i
                 INNER JOIN produto p ON i.produto_codigo = p.codigo
                 WHERE i.pedido_codigo = '$pedidoCodigo'";
    $resItens = mysqli_query($conn, $sqlItens);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pedido <?php echo $tokenPedido; ?> - Vortex</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #fafafa;
            color: #111;
        }
        .recibo-box {
            max-width: 560px;
            margin: 48px auto;
            background: #ffffff;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            padding: 36px;
        }
        .codigo-box {
            background-color: #f4f4f5;
            border-radius: 8px;
            padding: 14px 18px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4 py-3">
    <div class="container-fluid justify-content-center">
        <a href="boasvindas.php" class="navbar-brand py-0 m-0">
            <img src="../imagens/LOGO.PNG" alt="Logo" style="height: 45px; width: auto; object-fit: contain;">
        </a>
    </div>
</nav>

<div class="container px-3">
    <div class="recibo-box shadow-sm">

        <!-- Cabeçalho -->
        <div class="d-flex align-items-center gap-3 mb-4">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 42px;"></i>
            <div>
                <span class="text-muted small d-block">Pedido <?php echo $tokenPedido; ?></span>
                <h4 class="fw-bold mb-0">Obrigado, <?php echo $_SESSION['nome']; ?>!</h4>
            </div>
        </div>

        <!-- Bloco do Token / Status -->
        <div class="codigo-box d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="text-muted small d-block">Token de acompanhamento</span>
                <strong class="fs-5"><?php echo $tokenPedido; ?></strong>
                <span class="text-muted small d-block">Ref: <?php echo $pedido['mpID']; ?></span>
            </div>

            <div>
                <?php if ($pedido['status'] == 'Pago') { ?>
                    <span class="badge bg-success px-3 py-2">Pago</span>
                <?php } else { ?>
                    <span class="badge bg-warning text-dark px-3 py-2">Aguardando pagamento</span>
                <?php } ?>
            </div>
        </div>

        <!-- Lista de itens -->
        <h6 class="fw-bold text-uppercase small text-muted mb-3">Itens do pedido</h6>

        <div class="bg-light rounded p-3 mb-3">
            <?php while ($item = mysqli_fetch_assoc($resItens)) { ?>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="small">
                        <strong><?php echo $item['qtde']; ?>x</strong> <?php echo $item['nome']; ?>
                        <span class="text-muted">(Tam: <?php echo $item['tamanho']; ?>)</span>
                    </div>
                    <div class="fw-semibold small">
                        R$ <?php echo number_format($item['precoUnitario'] * $item['qtde'], 2, ',', '.'); ?>
                    </div>
                </div>
            <?php } ?>
        </div>

        <hr class="my-4">

        <!-- Total -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <span class="text-muted">Total</span>
            <span class="fs-4 fw-bold">R$ <?php echo number_format($pedido['valorTotal'], 2, ',', '.'); ?></span>
        </div>

        <!-- Botões -->
        <?php if ($linkFatura != '') { ?>
            <a href="<?php echo $linkFatura; ?>" target="_blank" class="btn btn-outline-dark w-100 mb-2">
                <i class="bi bi-receipt me-1"></i> Abrir Boleto / Pix / Comprovante
            </a>
        <?php } ?>

        <div class="d-flex gap-2">
            <a href="minhaConta.php" class="btn btn-dark w-100 py-2 fw-semibold">
                Meus pedidos
            </a>
            <a href="boasvindas.php" class="btn btn-outline-secondary w-100 py-2">
                Continuar comprando
            </a>
        </div>

    </div>
</div>

</body>
</html>