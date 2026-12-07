<?php
    namespace Loja\Projeto\Telas;

    session_start();

    if (!isset($_SESSION['nome'])) {
        header('Location: login.php');
        exit;
    }

    if (empty($_SESSION['carrinho'])) {
        header('Location: boasvindas.php');
        exit;
    }

    require_once('../DAO/conexao.php');

    use Loja\Projeto\DAO\Conexao;

    $conexao = new Conexao();
    $conn = $conexao->conectar();

    // 1. Buscar dados do cliente logado
    $nomeSessao = $_SESSION['nome'];
    $resCli = mysqli_query($conn, "SELECT * FROM cliente WHERE nome = '$nomeSessao'");
    $cliente = mysqli_fetch_assoc($resCli);
    $clienteCodigo = $cliente['codigo'];

    // 2. Buscar endereço salvo do cliente (se já tiver)
    $cep = "";
    $logradouro = "";
    $numero = "";
    $complemento = "";
    $bairro = "";
    $cidade = "";
    $estado = "SP";

    $resEnd = mysqli_query($conn, "SELECT * FROM endereco WHERE cliente_codigo = '$clienteCodigo' ORDER BY codigo DESC LIMIT 1");
    if (mysqli_num_rows($resEnd) > 0) {
        $endereco    = mysqli_fetch_assoc($resEnd);
        $cep         = $endereco['cep'];
        $logradouro  = $endereco['logradouro'];
        $numero      = $endereco['numero'];
        $complemento = $endereco['complemento'];
        $bairro      = $endereco['bairro'];
        $cidade      = $endereco['cidade'];
        $estado      = $endereco['estado'];
    }

    // 3. Calcular Subtotal e quantidade de peças do carrinho
    $subtotal = 0;
    $qtdPecas = 0;
    foreach ($_SESSION['carrinho'] as $item) {
        $subtotal += $item['preco'] * $item['qtde'];
        $qtdPecas += $item['qtde'];
    }

    // Função simples para calcular frete real por Estado + quantidade de peças
    function calcularFretePorEstado($uf, $pecas) {
        $adicional = ($pecas - 1) * 3.00;

        if ($uf == 'SP') {
            return 15.00 + $adicional;
        } elseif ($uf == 'RJ' || $uf == 'MG' || $uf == 'ES') {
            return 22.00 + $adicional;
        } elseif ($uf == 'PR' || $uf == 'SC' || $uf == 'RS') {
            return 26.00 + $adicional;
        } elseif ($uf == 'DF' || $uf == 'GO' || $uf == 'MS' || $uf == 'MT') {
            return 30.00 + $adicional;
        } else {
            return 38.00 + $adicional;
        }
    }

    $frete = calcularFretePorEstado($estado, $qtdPecas);
    $desconto = 0;
    $msgCupom = "";
    $cupomFreteGratis = false;

    // 4. Aplicar ou Remover Múltiplos Cupons
    if (!isset($_SESSION['cupons'])) {
        $_SESSION['cupons'] = [];
    }

    if (isset($_POST['btn_cupom'])) {
        $codigoDigitado = strtoupper(trim($_POST['codigo_cupom']));
        $resCupom = mysqli_query($conn, "SELECT * FROM cupom WHERE nome = '$codigoDigitado'");

        if (mysqli_num_rows($resCupom) > 0) {
            $cupomAchado = mysqli_fetch_assoc($resCupom);
            $codCupom = $cupomAchado['codigo'];

            if (isset($_SESSION['cupons'][$codCupom])) {
                $msgCupom = "<div class='text-warning small mt-1'>Esse cupom já está aplicado.</div>";
            } else {
                $_SESSION['cupons'][$codCupom] = $cupomAchado;
                $msgCupom = "<div class='text-success small mt-1'>Cupom <strong>$codigoDigitado</strong> aplicado!</div>";
            }
        } else {
            $msgCupom = "<div class='text-danger small mt-1'>Cupom inválido.</div>";
        }
    }

    if (isset($_POST['btn_remover_cupom'])) {
        $idRemover = $_POST['btn_remover_cupom'];
        unset($_SESSION['cupons'][$idRemover]);
        $msgCupom = "<div class='text-muted small mt-1'>Cupom removido.</div>";
    }

    $percentualTotal = 0;
    foreach ($_SESSION['cupons'] as $c) {
        if ($c['percentual'] == null) {
            $frete = 0;
            $cupomFreteGratis = true;
        } else {
            $percentualTotal += $c['percentual'];
        }
    }

    $desconto = $subtotal * ($percentualTotal / 100);
    if ($desconto > $subtotal) {
        $desconto = $subtotal;
    }

    $totalFinal = ($subtotal - $desconto) + $frete;
    $erroPagamento = "";

    // 5. Processar Pagamento no Asaas Sandbox e Gravar Pedido
    if (isset($_POST['btn_finalizar'])) {
        $cep         = $_POST['cep'];
        $logradouro  = $_POST['logradouro'];
        $numero      = $_POST['numero'];
        $complemento = $_POST['complemento'];
        $bairro      = $_POST['bairro'];
        $cidade      = $_POST['cidade'];
        $estado      = $_POST['estado'];
        $cpfLimpo    = preg_replace('/\D/', '', $_POST['cpf']);
        $formaPag    = $_POST['forma_pagamento']; // CREDIT_CARD, PIX ou BOLETO

        // Trata o telefone digitado para ter exatamente 11 dígitos (DDD + 9 dígitos)
        $telLimpo = preg_replace('/\D/', '', $_POST['telefone']);
        if (strlen($telLimpo) == 13 && substr($telLimpo, 0, 2) == '55') {
            $telLimpo = substr($telLimpo, 2);
        }
        if (strlen($telLimpo) != 11) {
            $telLimpo = '11987654321';
        }

        if ($cupomFreteGratis == true) {
            $freteFinal = 0;
        } else {
            $freteFinal = calcularFretePorEstado($estado, $qtdPecas);
        }
        $totalFinal = ($subtotal - $desconto) + $freteFinal;

        // --- CHAMADA API ASAAS SANDBOX ---
        $asaasToken = '$aact_hmlg_000MzkwODA2MWY2OGM3MWRlMDU2NWM3MzJlNzZmNGZhZGY6OmUzZDQ5YmE1LTMzZGYtNDNkNC04ZThiLWZmMzc3MTlhMmIxODo6JGFhY2hfMmJkM2FjYTctNjUzZS00NTM5LThlNDQtODAyNzE4MzQzODll';

        // Passo A: Criar cliente no Asaas Sandbox
        $dadosClienteAsaas = [
            "name"        => $cliente['nome'],
            "email"       => $cliente['email'],
            "cpfCnpj"     => $cpfLimpo,
            "mobilePhone" => $telLimpo
        ];

        $ch = curl_init("https://sandbox.asaas.com/api/v3/customers");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dadosClienteAsaas));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "access_token: " . $asaasToken,
            "Content-Type: application/json",
            "User-Agent: LojaVortex"
        ]);
        $resClienteAsaas = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if (isset($resClienteAsaas['id'])) {
            $asaasCustomerId = $resClienteAsaas['id'];

            // Passo B: Criar cobrança no Asaas Sandbox
            $dadosCobranca = [
                "customer"    => $asaasCustomerId,
                "billingType" => $formaPag,
                "value"       => (float) number_format($totalFinal, 2, '.', ''),
                "dueDate"     => date('Y-m-d', strtotime('+3 days')),
                "description" => "Pedido Loja Vortex - Cliente " . $cliente['nome']
            ];

            // Se escolheu Cartão de Crédito, envia os dados do cartão
            if ($formaPag == 'CREDIT_CARD') {
                $validade = explode('/', $_POST['cartao_validade']);
                $mesExp   = trim($validade[0]);
                $anoExp   = isset($validade[1]) ? trim($validade[1]) : '2030';
                if (strlen($anoExp) == 2) {
                    $anoExp = '20' . $anoExp;
                }

                $dadosCobranca["creditCard"] = [
                    "holderName"  => $_POST['cartao_nome'],
                    "number"      => preg_replace('/\D/', '', $_POST['cartao_numero']),
                    "expiryMonth" => $mesExp,
                    "expiryYear"  => $anoExp,
                    "ccv"         => $_POST['cartao_cvv']
                ];
                $dadosCobranca["creditCardHolderInfo"] = [
                    "name"          => $cliente['nome'],
                    "email"         => $cliente['email'],
                    "cpfCnpj"       => $cpfLimpo,
                    "postalCode"    => preg_replace('/\D/', '', $cep),
                    "addressNumber" => $numero,
                    "phone"         => $telLimpo
                ];
            }

            $ch2 = curl_init("https://sandbox.asaas.com/api/v3/payments");
            curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch2, CURLOPT_POST, true);
            curl_setopt($ch2, CURLOPT_POSTFIELDS, json_encode($dadosCobranca));
            curl_setopt($ch2, CURLOPT_HTTPHEADER, [
                "access_token: " . $asaasToken,
                "Content-Type: application/json",
                "User-Agent: LojaVortex"
            ]);
            $resPagamentoAsaas = json_decode(curl_exec($ch2), true);
            curl_close($ch2);

            if (isset($resPagamentoAsaas['id'])) {
                $idTransacao = $resPagamentoAsaas['id'];
                $linkFatura  = urlencode($resPagamentoAsaas['invoiceUrl'] ?? '');

                // Status no banco: Cartão no Sandbox já confirma na hora
                if ($resPagamentoAsaas['status'] == 'CONFIRMED' || $resPagamentoAsaas['status'] == 'RECEIVED') {
                    $statusPedido = "Pago";
                } else {
                    $statusPedido = "Pendente";
                }

                // Salva endereço vinculado ao usuário se marcou o checkbox, ou avulso se desmarcou
                if (isset($_POST['salvar_endereco'])) {
                    $sqlEnd = "INSERT INTO endereco (logradouro, numero, cep, complemento, bairro, cidade, estado, cliente_codigo)
                               VALUES ('$logradouro', '$numero', '$cep', '$complemento', '$bairro', '$cidade', '$estado', '$clienteCodigo')";
                } else {
                    $sqlEnd = "INSERT INTO endereco (logradouro, numero, cep, complemento, bairro, cidade, estado, cliente_codigo)
                               VALUES ('$logradouro', '$numero', '$cep', '$complemento', '$bairro', '$cidade', '$estado', NULL)";
                }
                mysqli_query($conn, $sqlEnd);

                $resUltEnd = mysqli_query($conn, "SELECT MAX(codigo) AS ultimo FROM endereco");
                $rowEnd = mysqli_fetch_assoc($resUltEnd);
                $enderecoCodigo = $rowEnd['ultimo'];

                // Grava o pedido
                $dataPedido = date('Y-m-d H:i:s');
                if (!empty($_SESSION['cupons'])) {
                    $primeiroCupom = reset($_SESSION['cupons']);
                    $codCupom = $primeiroCupom['codigo'];
                    $sqlPedido = "INSERT INTO pedido (valorTotal, status, mpID, dataPedido, cliente_codigo, endereco_codigo, cupom_codigo)
                                  VALUES ('$totalFinal', '$statusPedido', '$idTransacao', '$dataPedido', '$clienteCodigo', '$enderecoCodigo', '$codCupom')";
                } else {
                    $sqlPedido = "INSERT INTO pedido (valorTotal, status, mpID, dataPedido, cliente_codigo, endereco_codigo, cupom_codigo)
                                  VALUES ('$totalFinal', '$statusPedido', '$idTransacao', '$dataPedido', '$clienteCodigo', '$enderecoCodigo', NULL)";
                }
                mysqli_query($conn, $sqlPedido);

                $resUltPed = mysqli_query($conn, "SELECT MAX(codigo) AS ultimo FROM pedido");
                $rowPed = mysqli_fetch_assoc($resUltPed);
                $pedidoCodigo = $rowPed['ultimo'];

                // Grava os itens e dá baixa no estoque
                foreach ($_SESSION['carrinho'] as $item) {
                    $prodCod = $item['codigo'];
                    $qtde    = $item['qtde'];
                    $preco   = $item['preco'];
                    $tam     = $item['tamanho'];

                    $sqlItem = "INSERT INTO itensPedido (qtde, precoUnitario, tamanho, pedido_codigo, produto_codigo)
                                VALUES ('$qtde', '$preco', '$tam', '$pedidoCodigo', '$prodCod')";
                    mysqli_query($conn, $sqlItem);

                    $sqlEstoque = "UPDATE estoque SET qtde = qtde - $qtde WHERE produto_codigo = '$prodCod' AND tamanho = '$tam'";
                    mysqli_query($conn, $sqlEstoque);
                }

                unset($_SESSION['carrinho']);
                unset($_SESSION['cupons']);

                header("Location: pedidoConfirmado.php?pedido=$pedidoCodigo&fatura=$linkFatura");
                exit;
            } else {
                $erroPagamento = "Erro na cobrança Asaas: " . ($resPagamentoAsaas['errors'][0]['description'] ?? 'Verifique os dados.');
            }
        } else {
            $erroPagamento = "Erro ao validar cliente no Asaas: " . ($resClienteAsaas['errors'][0]['description'] ?? 'Verifique o CPF e o token da API.');
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Compra - Vortex</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #ffffff;
        }
        .coluna-resumo {
            background-color: #f8f9fa;
            border-left: 1px solid #dee2e6;
            min-height: 100vh;
        }
        .thumb-wrapper {
            position: relative;
            width: 64px;
            height: 64px;
        }
        .thumb-wrapper img {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        .badge-qtde {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #212529;
            color: #fff;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .opcao-pagamento {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 14px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4 py-3">
    <div class="container-fluid position-relative">
        <a href="boasvindas.php" class="text-white text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Voltar para a loja
        </a>

        <a href="boasvindas.php" class="navbar-brand py-0 m-0 position-absolute top-50 start-50 translate-middle">
            <img src="../imagens/LOGO.PNG" alt="Logo" style="height: 45px; width: auto; object-fit: contain;">
        </a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- COLUNA ESQUERDA -->
        <div class="col-lg-7 py-5 px-4 px-md-5">
            <div class="mx-auto" style="max-width: 580px;">

                <?php if ($erroPagamento != "") { ?>
                    <div class="alert alert-danger"><?php echo $erroPagamento; ?></div>
                <?php } ?>

                <h5 class="fw-bold mb-3">Contato</h5>
                <div class="mb-4">
                    <input type="email" class="form-control form-control-lg" value="<?php echo $cliente['email']; ?>" readonly>
                    <div class="form-text">Logado como <strong><?php echo $cliente['nome']; ?></strong></div>
                </div>

                <form method="POST">
                    <h5 class="fw-bold mb-3">Entrega</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <input type="text" class="form-control" value="Brasil" readonly>
                        </div>

                        <div class="col-md-6">
                            <input type="text" class="form-control" value="<?php echo $cliente['nome']; ?>" placeholder="Nome completo" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="telefone" class="form-control" value="<?php echo $cliente['telefone']; ?>" placeholder="Telefone com DDD (ex: 11999999999)" required>
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="cpf" class="form-control" placeholder="CPF (obrigatório para nota/pagamento)" maxlength="14" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="cep" id="cep" class="form-control" placeholder="CEP" maxlength="9" value="<?php echo $cep; ?>" onblur="buscarCep()" required>
                            <div id="msg-cep" class="form-text"></div>
                        </div>

                        <div class="col-md-8">
                            <input type="text" name="logradouro" id="logradouro" class="form-control" placeholder="Endereço (Rua / Av.)" value="<?php echo $logradouro; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="numero" id="numero" class="form-control" placeholder="Número" value="<?php echo $numero; ?>" required>
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="complemento" id="complemento" class="form-control" placeholder="Apartamento, bloco etc. (opcional)" value="<?php echo $complemento; ?>">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="bairro" id="bairro" class="form-control" placeholder="Bairro" value="<?php echo $bairro; ?>" required>
                        </div>

                        <div class="col-md-6">
                            <input type="text" name="cidade" id="cidade" class="form-control" placeholder="Cidade" value="<?php echo $cidade; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <select name="estado" id="estado" class="form-select" onchange="atualizarFreteTela()" required>
                                <option value="AC" <?php if ($estado == 'AC') echo 'selected'; ?>>Acre</option>
                                <option value="AL" <?php if ($estado == 'AL') echo 'selected'; ?>>Alagoas</option>
                                <option value="AP" <?php if ($estado == 'AP') echo 'selected'; ?>>Amapá</option>
                                <option value="AM" <?php if ($estado == 'AM') echo 'selected'; ?>>Amazonas</option>
                                <option value="BA" <?php if ($estado == 'BA') echo 'selected'; ?>>Bahia</option>
                                <option value="CE" <?php if ($estado == 'CE') echo 'selected'; ?>>Ceará</option>
                                <option value="DF" <?php if ($estado == 'DF') echo 'selected'; ?>>Distrito Federal</option>
                                <option value="ES" <?php if ($estado == 'ES') echo 'selected'; ?>>Espírito Santo</option>
                                <option value="GO" <?php if ($estado == 'GO') echo 'selected'; ?>>Goiás</option>
                                <option value="MA" <?php if ($estado == 'MA') echo 'selected'; ?>>Maranhão</option>
                                <option value="MT" <?php if ($estado == 'MT') echo 'selected'; ?>>Mato Grosso</option>
                                <option value="MS" <?php if ($estado == 'MS') echo 'selected'; ?>>Mato Grosso do Sul</option>
                                <option value="MG" <?php if ($estado == 'MG') echo 'selected'; ?>>Minas Gerais</option>
                                <option value="PA" <?php if ($estado == 'PA') echo 'selected'; ?>>Pará</option>
                                <option value="PB" <?php if ($estado == 'PB') echo 'selected'; ?>>Paraíba</option>
                                <option value="PR" <?php if ($estado == 'PR') echo 'selected'; ?>>Paraná</option>
                                <option value="PE" <?php if ($estado == 'PE') echo 'selected'; ?>>Pernambuco</option>
                                <option value="PI" <?php if ($estado == 'PI') echo 'selected'; ?>>Piauí</option>
                                <option value="RJ" <?php if ($estado == 'RJ') echo 'selected'; ?>>Rio de Janeiro</option>
                                <option value="RN" <?php if ($estado == 'RN') echo 'selected'; ?>>Rio Grande do Norte</option>
                                <option value="RS" <?php if ($estado == 'RS') echo 'selected'; ?>>Rio Grande do Sul</option>
                                <option value="RO" <?php if ($estado == 'RO') echo 'selected'; ?>>Rondônia</option>
                                <option value="RR" <?php if ($estado == 'RR') echo 'selected'; ?>>Roraima</option>
                                <option value="SC" <?php if ($estado == 'SC') echo 'selected'; ?>>Santa Catarina</option>
                                <option value="SP" <?php if ($estado == 'SP') echo 'selected'; ?>>São Paulo</option>
                                <option value="SE" <?php if ($estado == 'SE') echo 'selected'; ?>>Sergipe</option>
                                <option value="TO" <?php if ($estado == 'TO') echo 'selected'; ?>>Tocantins</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="salvar_endereco" id="salvar_endereco" value="1" checked>
                                <label class="form-check-label" for="salvar_endereco">
                                    Salvar minhas informações para a próxima vez
                                </label>
                            </div>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-2">Forma de frete</h5>
                    <div class="border rounded p-3 mb-4 d-flex justify-content-between align-items-center bg-light">
                        <div>
                            <span class="d-block">Entrega Padrão (Correios / Transportadora)</span>
                            <small class="text-muted" id="prazo-frete">Prazo estimado: 2 a 4 dias úteis</small>
                        </div>
                        <span class="fw-bold" id="texto-frete-esquerda">
                            <?php
                                if ($frete == 0) {
                                    echo '<span class="text-success">Grátis</span>';
                                } else {
                                    echo 'R$ ' . number_format($frete, 2, ',', '.');
                                }
                            ?>
                        </span>
                    </div>

                    <h5 class="fw-bold mb-1">Pagamento</h5>
                    <p class="text-muted small mb-3">Processado com segurança via Asaas.</p>

                    <div class="mb-4">
                        <label class="opcao-pagamento d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <input type="radio" name="forma_pagamento" value="CREDIT_CARD" class="form-check-input me-2" checked onchange="alternarCamposCartao()">
                                <span>Cartão de crédito</span>
                            </div>
                            <span class="badge bg-primary">VISA / MASTER</span>
                        </label>

                        <!-- Campos do Cartão de Crédito -->
                        <div id="box-cartao" class="border rounded p-3 mb-2 bg-light">
                            <div class="row g-2">
                                <div class="col-12">
                                    <input type="text" name="cartao_numero" class="form-control" placeholder="Número do cartão">
                                </div>
                                <div class="col-12">
                                    <input type="text" name="cartao_nome" class="form-control" placeholder="Nome impresso no cartão">
                                </div>
                                <div class="col-6">
                                    <input type="text" name="cartao_validade" class="form-control" placeholder="Validade (MM/AA)" maxlength="5">
                                </div>
                                <div class="col-6">
                                    <input type="text" name="cartao_cvv" class="form-control" placeholder="CVV" maxlength="4">
                                </div>
                            </div>
                        </div>

                        <label class="opcao-pagamento d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <input type="radio" name="forma_pagamento" value="PIX" class="form-check-input me-2" onchange="alternarCamposCartao()">
                                <span>Pix (aprovação imediata)</span>
                            </div>
                            <span class="badge bg-success">PIX</span>
                        </label>

                        <label class="opcao-pagamento d-flex justify-content-between align-items-center">
                            <div>
                                <input type="radio" name="forma_pagamento" value="BOLETO" class="form-check-input me-2" onchange="alternarCamposCartao()">
                                <span>Boleto Bancário</span>
                            </div>
                            <i class="bi bi-upc-scan fs-5"></i>
                        </label>
                    </div>

                    <button type="submit" name="btn_finalizar" class="btn btn-dark btn-lg w-100 py-3 fw-bold" id="btn-pagar">
                        Pagar agora — R$ <?php echo number_format($totalFinal, 2, ',', '.'); ?>
                    </button>
                </form>

            </div>
        </div>

        <!-- COLUNA DIREITA -->
        <div class="col-lg-5 coluna-resumo py-5 px-4 px-md-5">
            <div style="max-width: 440px;">

                <?php foreach ($_SESSION['carrinho'] as $item) { ?>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="thumb-wrapper">
                                <img src="../<?php echo $item['imagem']; ?>" alt="">
                                <span class="badge-qtde"><?php echo $item['qtde']; ?></span>
                            </div>
                            <div>
                                <div class="fw-semibold small"><?php echo $item['nome']; ?></div>
                                <div class="text-muted small"><?php echo $item['tamanho']; ?></div>
                            </div>
                        </div>
                        <div class="fw-semibold small">
                            R$ <?php echo number_format($item['preco'] * $item['qtde'], 2, ',', '.'); ?>
                        </div>
                    </div>
                <?php } ?>

                <hr class="my-4">

                <!-- Formulário de Múltiplos Cupons + Etiquetas com Xzinho -->
                <form method="POST" class="mb-4">
                    <div class="d-flex gap-2">
                        <input type="text" name="codigo_cupom" class="form-control text-uppercase" placeholder="Código de desconto">
                        <button type="submit" name="btn_cupom" class="btn btn-outline-dark px-4">Aplicar</button>
                    </div>

                    <?php if (!empty($_SESSION['cupons'])) { ?>
                        <div class="mt-2 d-flex flex-wrap gap-2">
                            <?php foreach ($_SESSION['cupons'] as $c) { ?>
                                <span class="badge bg-secondary d-inline-flex align-items-center gap-2 py-2 px-3">
                                    <i class="bi bi-tag-fill"></i>
                                    <span><?php echo $c['nome']; ?></span>
                                    <button type="submit" name="btn_remover_cupom" value="<?php echo $c['codigo']; ?>" class="btn-close btn-close-white" style="font-size: 0.6rem;" title="Remover cupom"></button>
                                </span>
                            <?php } ?>
                        </div>
                    <?php } ?>

                    <?php echo $msgCupom; ?>
                </form>

                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Subtotal</span>
                    <span>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></span>
                </div>

                <?php if ($desconto > 0) { ?>
                    <div class="d-flex justify-content-between mb-2 small text-success">
                        <span>Desconto (<?php echo $percentualTotal; ?>%)</span>
                        <span>- R$ <?php echo number_format($desconto, 2, ',', '.'); ?></span>
                    </div>
                <?php } ?>

                <div class="d-flex justify-content-between mb-3 small">
                    <span class="text-muted">Frete</span>
                    <span id="texto-frete-direita">
                        <?php
                            if ($frete == 0) {
                                echo '<span class="text-success fw-semibold">Grátis</span>';
                            } else {
                                echo 'R$ ' . number_format($frete, 2, ',', '.');
                            }
                        ?>
                    </span>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="fs-5 fw-bold">Total</span>
                    <div>
                        <span class="text-muted small me-1">BRL</span>
                        <span class="fs-4 fw-bold" id="texto-total-final">R$ <?php echo number_format($totalFinal, 2, ',', '.'); ?></span>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var subtotal = <?php echo $subtotal; ?>;
    var desconto = <?php echo $desconto; ?>;
    var qtdPecas = <?php echo $qtdPecas; ?>;
    var cupomFreteGratis = <?php if ($cupomFreteGratis) { echo 'true'; } else { echo 'false'; } ?>;

    function formatarMoeda(valor) {
        return 'R$ ' + valor.toFixed(2).replace('.', ',');
    }

    function alternarCamposCartao() {
        var opcoes = document.getElementsByName('forma_pagamento');
        var boxCartao = document.getElementById('box-cartao');

        for (var i = 0; i < opcoes.length; i++) {
            if (opcoes[i].checked) {
                if (opcoes[i].value == 'CREDIT_CARD') {
                    boxCartao.style.display = 'block';
                } else {
                    boxCartao.style.display = 'none';
                }
            }
        }
    }

    function atualizarFreteTela() {
        var uf = document.getElementById('estado').value;
        var adicional = (qtdPecas - 1) * 3.00;
        var frete = 0;
        var prazo = "";

        if (uf == 'SP') {
            frete = 15.00 + adicional;
            prazo = "Prazo estimado: 2 a 4 dias úteis";
        } else if (uf == 'RJ' || uf == 'MG' || uf == 'ES') {
            frete = 22.00 + adicional;
            prazo = "Prazo estimado: 3 a 6 dias úteis";
        } else if (uf == 'PR' || uf == 'SC' || uf == 'RS') {
            frete = 26.00 + adicional;
            prazo = "Prazo estimado: 4 a 7 dias úteis";
        } else if (uf == 'DF' || uf == 'GO' || uf == 'MS' || uf == 'MT') {
            frete = 30.00 + adicional;
            prazo = "Prazo estimado: 5 a 8 dias úteis";
        } else {
            frete = 38.00 + adicional;
            prazo = "Prazo estimado: 7 a 12 dias úteis";
        }

        if (cupomFreteGratis == true) {
            frete = 0;
        }

        var total = (subtotal - desconto) + frete;

        document.getElementById('prazo-frete').innerText = prazo;

        if (frete == 0) {
            document.getElementById('texto-frete-esquerda').innerHTML = '<span class="text-success">Grátis</span>';
            document.getElementById('texto-frete-direita').innerHTML = '<span class="text-success fw-semibold">Grátis</span>';
        } else {
            document.getElementById('texto-frete-esquerda').innerText = formatarMoeda(frete);
            document.getElementById('texto-frete-direita').innerText = formatarMoeda(frete);
        }

        document.getElementById('texto-total-final').innerText = formatarMoeda(total);
        document.getElementById('btn-pagar').innerText = 'Pagar agora — ' + formatarMoeda(total);
    }

    function buscarCep() {
        var cepInput = document.getElementById('cep').value;
        var cepLimpo = cepInput.replace(/\D/g, '');
        var msgCep = document.getElementById('msg-cep');

        if (cepLimpo.length != 8) {
            msgCep.innerHTML = '<span class="text-danger">CEP inválido. Digite os 8 números.</span>';
            return;
        }

        msgCep.innerHTML = 'Buscando endereço...';

        fetch('https://viacep.com.br/ws/' + cepLimpo + '/json/')
            .then(function(resposta) {
                return resposta.json();
            })
            .then(function(dados) {
                if (dados.erro) {
                    msgCep.innerHTML = '<span class="text-danger">CEP não encontrado.</span>';
                } else {
                    msgCep.innerHTML = '';
                    document.getElementById('logradouro').value = dados.logradouro;
                    document.getElementById('bairro').value = dados.bairro;
                    document.getElementById('cidade').value = dados.localidade;
                    document.getElementById('estado').value = dados.uf;

                    atualizarFreteTela();
                    document.getElementById('numero').focus();
                }
            });
    }
</script>
</body>
</html>