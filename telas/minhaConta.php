<?php
    session_start();

    if (!isset($_SESSION['nome'])) {
        header('Location: login.php');
        exit;
    }

    require_once('../DAO/conexao.php');
    require_once('../DAO/atualizar.php');

    use Loja\Projeto\DAO\Conexao;
    use Loja\Projeto\DAO\Atualizar;

    $conexao   = new Conexao();
    $atualizar = new Atualizar();
    $conn      = $conexao->conectar();

    $asaasToken = '$aact_hmlg_000MzkwODA2MWY2OGM3MWRlMDU2NWM3MzJlNzZmNGZhZGY6OmUzZDQ5YmE1LTMzZGYtNDNkNC04ZThiLWZmMzc3MTlhMmIxODo6JGFhY2hfMmJkM2FjYTctNjUzZS00NTM5LThlNDQtODAyNzE4MzQzODll';
    $msgConta   = "";

    // 1. Buscar dados do cliente logado
    $nomeSessao = $_SESSION['nome'];
    $resCli = mysqli_query($conn, "SELECT * FROM cliente WHERE nome = '$nomeSessao'");
    $cliente = mysqli_fetch_assoc($resCli);
    $clienteCodigo = (int) $cliente['codigo'];

    // 2. Salvar edição dos dados do usuário usando o DAO Atualizar
    if (isset($_POST['btn_salvar_dados'])) {
        $novoNome     = trim($_POST['nome']);
        $novoEmail    = trim($_POST['email']);
        $novoTelefone = trim($_POST['telefone']);
        $novaSenha    = trim($_POST['senha']);

        if ($novoNome != "" && $novoNome != $cliente['nome']) {
            $atualizar->atualizarCliente($conexao, $clienteCodigo, 'nome', $novoNome);
            $_SESSION['nome'] = $novoNome;
        }
        if ($novoEmail != "" && $novoEmail != $cliente['email']) {
            $atualizar->atualizarCliente($conexao, $clienteCodigo, 'email', $novoEmail);
        }
        if ($novoTelefone != "" && $novoTelefone != $cliente['telefone']) {
            $atualizar->atualizarCliente($conexao, $clienteCodigo, 'telefone', $novoTelefone);
        }
        if ($novaSenha != "") {
            $atualizar->atualizarCliente($conexao, $clienteCodigo, 'senha', $novaSenha);
        }

        $resCli = mysqli_query($conn, "SELECT * FROM cliente WHERE codigo = '$clienteCodigo'");
        $cliente = mysqli_fetch_assoc($resCli);

        $msgConta = "<div class='alert alert-success py-2 small'>Dados atualizados com sucesso!</div>";
    }

    // 3. Salvar ou atualizar endereço
    if (isset($_POST['btn_salvar_endereco'])) {
        $cep         = $_POST['cep'];
        $logradouro  = $_POST['logradouro'];
        $numero      = $_POST['numero'];
        $complemento = $_POST['complemento'];
        $bairro      = $_POST['bairro'];
        $cidade      = $_POST['cidade'];
        $estado      = $_POST['estado'];

        $sqlEnd = "INSERT INTO endereco (logradouro, numero, cep, complemento, bairro, cidade, estado, cliente_codigo)
                   VALUES ('$logradouro', '$numero', '$cep', '$complemento', '$bairro', '$cidade', '$estado', '$clienteCodigo')";
        mysqli_query($conn, $sqlEnd);

        $msgConta = "<div class='alert alert-success py-2 small'>Endereço atualizado com sucesso!</div>";
    }

    // 4. Confirmar recebimento do pedido pelo cliente
if (isset($_POST['btn_confirmar_entrega'])) {
        $codConfirmar = (int) $_POST['codigo_pedido'];
        $resCheck = mysqli_query($conn, "SELECT status FROM pedido WHERE codigo = '$codConfirmar' AND cliente_codigo = '$clienteCodigo'");
        $pedCheck = mysqli_fetch_assoc($resCheck);

        if ($pedCheck && $pedCheck['status'] == 'Enviado') {
            mysqli_query($conn, "UPDATE pedido SET status = 'Entregue' WHERE codigo = '$codConfirmar'");
            $msgConta = "<div class='alert alert-success py-2 small'>Recebimento confirmado! O pedido #VTX-$codConfirmar foi marcado como Entregue.</div>";
        } else {
            $msgConta = "<div class='alert alert-warning py-2 small'>Esse pedido ainda não saiu para entrega.</div>";
        }
    }

    // 5. Buscar último endereço salvo
    $resEnd = mysqli_query($conn, "SELECT * FROM endereco WHERE cliente_codigo = '$clienteCodigo' ORDER BY codigo DESC LIMIT 1");
    $endereco = mysqli_fetch_assoc($resEnd);

    // 6. Buscar pedidos do cliente com o endereço de entrega de cada um
    $sqlPedidos = "SELECT p.*, e.logradouro, e.numero, e.bairro, e.cidade, e.estado, e.cep
                   FROM pedido p
                   LEFT JOIN endereco e ON p.endereco_codigo = e.codigo
                   WHERE p.cliente_codigo = '$clienteCodigo'
                   ORDER BY p.codigo DESC";
    $resPedidos = mysqli_query($conn, $sqlPedidos);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minha Conta - Vortex</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f4f4f5;
            color: #111;
        }
        .sidebar-perfil {
            background-color: #111111;
            color: #ffffff;
            border-radius: 12px;
            padding: 28px;
        }
        .card-pedidos {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 12px;
            padding: 28px;
        }
        .pedido-item {
            border: 1px solid #e4e4e7;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 18px;
        }
        .etapa-frete {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 18px 0;
        }
        .etapa-passo {
            text-align: center;
            width: 25%;
            font-size: 12px;
            color: #a1a1aa;
        }
        .etapa-passo.ativo {
            color: #111111;
            font-weight: 600;
        }
        .etapa-bolinha {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: #e4e4e7;
            color: #71717a;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 6px auto;
            font-size: 13px;
        }
        .etapa-passo.ativo .etapa-bolinha {
            background-color: #198754;
            color: #ffffff;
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

        <a href="login.php" class="btn btn-outline-light btn-sm ms-auto">Sair</a>
    </div>
</nav>

<div class="container my-5" style="max-width: 1080px;">

    <?php echo $msgConta; ?>

    <div class="row g-4 align-items-start">

        <!-- COLUNA ESQUERDA: PERFIL + BOTÕES DE EDITAR -->
        <div class="col-lg-4">
            <div class="sidebar-perfil">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-white text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 52px; height: 52px;">
                        <?php echo strtoupper(substr($cliente['nome'], 0, 1)); ?>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0"><?php echo $cliente['nome']; ?></h5>
                        <span class="text-white-50 small"><?php echo $cliente['email']; ?></span>
                    </div>
                </div>

                <div class="small mb-3">
                    <span class="text-white-50 d-block">Telefone</span>
                    <span><?php echo $cliente['telefone']; ?></span>
                </div>

                <button class="btn btn-outline-light btn-sm w-100 mb-3" data-bs-toggle="modal" data-bs-target="#modalEditarDados">
                    <i class="bi bi-pencil me-1"></i> Editar meus dados
                </button>

                <hr class="border-secondary my-3">

                <div class="small mb-3">
                    <span class="text-white-50 d-block mb-1">Endereço principal</span>
                    <?php if ($endereco) { ?>
                        <span class="d-block fw-semibold">
                            <?php echo $endereco['logradouro'] . ", " . $endereco['numero']; ?>
                        </span>
                        <span class="text-white-50">
                            <?php echo $endereco['bairro'] . " - " . $endereco['cidade'] . "/" . $endereco['estado']; ?><br>
                            CEP: <?php echo $endereco['cep']; ?>
                        </span>
                    <?php } else { ?>
                        <span class="text-white-50">Nenhum endereço cadastrado.</span>
                    <?php } ?>
                </div>

                <button class="btn btn-outline-light btn-sm w-100" data-bs-toggle="modal" data-bs-target="#modalEditarEndereco">
                    <i class="bi bi-geo-alt me-1"></i> Alterar endereço
                </button>
            </div>
        </div>

        <!-- COLUNA DIREITA: PEDIDOS + ACOMPANHAMENTO DE FRETE -->
        <div class="col-lg-8">
            <div class="card-pedidos">
                <h5 class="fw-bold mb-1">Meus Pedidos e Rastreio</h5>
                <p class="text-muted small mb-4">Acompanhe o pagamento e a entrega de cada compra.</p>

                <?php if (mysqli_num_rows($resPedidos) == 0) { ?>
                    <div class="text-center py-5">
                        <p class="text-muted mb-3">Você ainda não fez nenhuma compra.</p>
                        <a href="boasvindas.php" class="btn btn-dark px-4">Ir para a loja</a>
                    </div>
                <?php } else { ?>

                    <?php while ($ped = mysqli_fetch_assoc($resPedidos)) { ?>
                        <?php
                            $codPed      = $ped['codigo'];
                            $statusAtual = $ped['status'];

                            // Sincroniza status com o Asaas se ainda estiver Pendente
                            if ($statusAtual == 'Pendente' && !empty($ped['mpID'])) {
                                $ch = curl_init("https://sandbox.asaas.com/api/v3/payments/" . $ped['mpID']);
                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                                    "access_token: " . $asaasToken,
                                    "User-Agent: LojaVortex"
                                ]);
                                $resAsaas = json_decode(curl_exec($ch), true);
                                curl_close($ch);

                                if (isset($resAsaas['status']) && ($resAsaas['status'] == 'CONFIRMED' || $resAsaas['status'] == 'RECEIVED')) {
                                    mysqli_query($conn, "UPDATE pedido SET status = 'Pago' WHERE codigo = '$codPed'");
                                    $statusAtual = 'Pago';
                                }
                            }

                            // Define quais etapas do frete estão concluídas
                            $passo1 = true;
                            $passo2 = ($statusAtual == 'Pago' || $statusAtual == 'Preparando' || $statusAtual == 'Enviado' || $statusAtual == 'Entregue');
                            $passo3 = ($statusAtual == 'Enviado' || $statusAtual == 'Entregue');
                            $passo4 = ($statusAtual == 'Entregue');

                            $resItens = mysqli_query($conn, "SELECT i.qtde, i.precoUnitario, i.tamanho, p.nome
                                                              FROM itensPedido i
                                                              INNER JOIN produto p ON i.produto_codigo = p.codigo
                                                              WHERE i.pedido_codigo = '$codPed'");
                        ?>

                        <div class="pedido-item">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <span class="fw-bold fs-6">Pedido #VTX-<?php echo $codPed; ?></span>
                                    <span class="text-muted small ms-2">
                                        <?php echo date('d/m/Y H:i', strtotime($ped['dataPedido'])); ?>
                                    </span>
                                </div>

                                <?php if ($statusAtual == 'Pago') { ?>
                                    <span class="badge bg-success">Pago · Em separação</span>
                                <?php } elseif ($statusAtual == 'Preparando') { ?>
                                    <span class="badge bg-info text-dark">Preparando pacote</span>
                                <?php } elseif ($statusAtual == 'Enviado') { ?>
                                    <span class="badge bg-primary">Em transporte</span>
                                <?php } elseif ($statusAtual == 'Entregue') { ?>
                                    <span class="badge bg-dark">Entregue</span>
                                <?php } else { ?>
                                    <span class="badge bg-warning text-dark">Aguardando pagamento</span>
                                <?php } ?>
                            </div>

                            <!-- LINHA DO TEMPO DO FRETE -->
                            <div class="etapa-frete border-top border-bottom py-3">
                                <div class="etapa-passo <?php if ($passo1) echo 'ativo'; ?>">
                                    <div class="etapa-bolinha"><i class="bi bi-bag-check"></i></div>
                                    Pedido feito
                                </div>
                                <div class="etapa-passo <?php if ($passo2) echo 'ativo'; ?>">
                                    <div class="etapa-bolinha"><i class="bi bi-credit-card"></i></div>
                                    Pago
                                </div>
                                <div class="etapa-passo <?php if ($passo3) echo 'ativo'; ?>">
                                    <div class="etapa-bolinha"><i class="bi bi-truck"></i></div>
                                    Enviado
                                </div>
                                <div class="etapa-passo <?php if ($passo4) echo 'ativo'; ?>">
                                    <div class="etapa-bolinha"><i class="bi bi-house-check"></i></div>
                                    Entregue
                                </div>
                            </div>

                            <!-- Endereço de destino desse pedido -->
                            <?php if (!empty($ped['logradouro'])) { ?>
                                <div class="small text-muted mb-2">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    Entrega em: <strong><?php echo $ped['logradouro'] . ", " . $ped['numero'] . " - " . $ped['cidade'] . "/" . $ped['estado']; ?></strong>
                                    (CEP <?php echo $ped['cep']; ?>)
                                </div>
                            <?php } ?>

                            <!-- Itens -->
                            <div class="bg-light rounded p-3 my-2">
                                <?php while ($it = mysqli_fetch_assoc($resItens)) { ?>
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span>
                                            <strong><?php echo $it['qtde']; ?>x</strong> <?php echo $it['nome']; ?>
                                            <span class="text-muted">(Tam: <?php echo $it['tamanho']; ?>)</span>
                                        </span>
                                        <span>R$ <?php echo number_format($it['precoUnitario'] * $it['qtde'], 2, ',', '.'); ?></span>
                                    </div>
                                <?php } ?>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                                <div class="d-flex align-items-center gap-3">
                                    <a href="pedidoConfirmado.php?pedido=<?php echo $codPed; ?>" class="small text-dark fw-semibold text-decoration-none">
                                        Ver comprovante <i class="bi bi-arrow-right"></i>
                                    </a>

                                   <?php if ($statusAtual == 'Enviado') { ?>
                                    <form method="POST" class="d-inline m-0">
                                        <input type="hidden" name="codigo_pedido" value="<?php echo $codPed; ?>">
                                        <button type="submit" name="btn_confirmar_entrega" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-check2-circle me-1"></i> Confirmar recebimento
                                        </button>
                                    </form>
                                <?php } elseif ($statusAtual == 'Pago' || $statusAtual == 'Preparando') { ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Disponível assim que o pedido sair para entrega">
                                        <i class="bi bi-truck me-1"></i> Aguardando envio
                                    </button>
                                <?php } ?>
                                </div>

                                <div>
                                    <span class="text-muted small">Total:</span>
                                    <strong class="ms-1">R$ <?php echo number_format($ped['valorTotal'], 2, ',', '.'); ?></strong>
                                </div>
                            </div>
                        </div>

                    <?php } ?>

                <?php } ?>
            </div>
        </div>

    </div>
</div>

<!-- MODAL EDITAR DADOS PESSOAIS -->
<div class="modal fade" id="modalEditarDados" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Editar meus dados</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nome completo</label>
                    <input type="text" name="nome" class="form-control" value="<?php echo $cliente['nome']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">E-mail</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $cliente['email']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Telefone (DDD + 9 dígitos)</label>
                    <input type="text" name="telefone" class="form-control" value="<?php echo $cliente['telefone']; ?>" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nova senha (deixe em branco para manter a atual)</label>
                    <input type="password" name="senha" class="form-control" placeholder="••••••••">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" name="btn_salvar_dados" class="btn btn-dark">Salvar alterações</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDITAR ENDEREÇO -->
<div class="modal fade" id="modalEditarEndereco" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Atualizar endereço</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">CEP</label>
                        <input type="text" name="cep" id="cep_modal" class="form-control" value="<?php echo $endereco['cep'] ?? ''; ?>" onblur="buscarCepModal()" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Estado (UF)</label>
                        <input type="text" name="estado" id="estado_modal" class="form-control" maxlength="2" value="<?php echo $endereco['estado'] ?? ''; ?>" required>
                    </div>
                    <div class="col-8">
                        <label class="form-label small fw-semibold">Rua / Avenida</label>
                        <input type="text" name="logradouro" id="logradouro_modal" class="form-control" value="<?php echo $endereco['logradouro'] ?? ''; ?>" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Número</label>
                        <input type="text" name="numero" id="numero_modal" class="form-control" value="<?php echo $endereco['numero'] ?? ''; ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Complemento</label>
                        <input type="text" name="complemento" class="form-control" value="<?php echo $endereco['complemento'] ?? ''; ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Bairro</label>
                        <input type="text" name="bairro" id="bairro_modal" class="form-control" value="<?php echo $endereco['bairro'] ?? ''; ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Cidade</label>
                        <input type="text" name="cidade" id="cidade_modal" class="form-control" value="<?php echo $endereco['cidade'] ?? ''; ?>" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" name="btn_salvar_endereco" class="btn btn-dark">Salvar endereço</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function buscarCepModal() {
        var cep = document.getElementById('cep_modal').value.replace(/\D/g, '');
        if (cep.length == 8) {
            fetch('https://viacep.com.br/ws/' + cep + '/json/')
                .then(r => r.json())
                .then(d => {
                    if (!d.erro) {
                        document.getElementById('logradouro_modal').value = d.logradouro;
                        document.getElementById('bairro_modal').value = d.bairro;
                        document.getElementById('cidade_modal').value = d.localidade;
                        document.getElementById('estado_modal').value = d.uf;
                        document.getElementById('numero_modal').focus();
                    }
                });
        }
    }
</script>
</body>
</html>