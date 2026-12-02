
<?php
require_once __DIR__ . '/../conexao.php';

$mensagem = "";
$erro = "";

// PROCESSAR FORMULÁRIOS
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $acao = $_POST["acao"] ?? "";

    try {

        if ($acao === "cadastrar" || $acao === "atualizar") {

            $placa = strtoupper(trim($_POST["placa"] ?? ""));
            $modelo = trim($_POST["modelo"] ?? "");
            $cor = trim($_POST["cor"] ?? "");

            if ($placa === "" || $modelo === "" || $cor === "") {
                throw new Exception("Preencha todos os campos.");
            }

            if (!preg_match('/^[A-Z0-9]{7}$/', $placa)) {
                throw new Exception("Placa inválida. Informe 7 caracteres.");
            }

            if ($acao === "cadastrar") {

                $stmt = $conexao->prepare(
                    "INSERT INTO veiculos (placa, modelo, cor)
                     VALUES (?, ?, ?)"
                );

                $stmt->bind_param("sss", $placa, $modelo, $cor);
                $stmt->execute();
                $stmt->close();

                header("Location: ?page=cadastro&status=cadastrado");
                exit;

            } else {

                $id = (int) ($_POST["id"] ?? 0);

                $stmt = $conexao->prepare(
                    "UPDATE veiculos
                     SET placa = ?, modelo = ?, cor = ?
                     WHERE id = ?"
                );

                $stmt->bind_param("sssi", $placa, $modelo, $cor, $id);
                $stmt->execute();
                $stmt->close();

                header("Location: ?page=cadastro&status=atualizado");
                exit;
            }
        }

        if ($acao === "excluir") {

            $id = (int) ($_POST["id"] ?? 0);

            $stmt = $conexao->prepare(
                "DELETE FROM veiculos WHERE id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            header("Location: ?page=cadastro&status=excluido");
            exit;
        }

    } catch (Exception $e) {
        $erro = $e->getMessage();
    }
}

// MENSAGENS
if (isset($_GET["status"])) {

    $mensagens = [
        "cadastrado" => "Veículo cadastrado com sucesso!",
        "atualizado" => "Veículo atualizado com sucesso!",
        "excluido"   => "Veículo excluído com sucesso!"
    ];

    $mensagem = $mensagens[$_GET["status"]] ?? "";
}

// BUSCAR VEÍCULO PARA EDIÇÃO
$veiculoEdicao = null;

if (isset($_GET["editar"])) {

    $id = (int) $_GET["editar"];

    $stmt = $conexao->prepare(
        "SELECT * FROM veiculos WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultadoEdicao = $stmt->get_result();
    $veiculoEdicao = $resultadoEdicao->fetch_assoc();

    $stmt->close();
}

// LISTAR VEÍCULOS
$resultado = $conexao->query(
    "SELECT * FROM veiculos ORDER BY id DESC"
);

$veiculos = $resultado->fetch_all(MYSQLI_ASSOC);

$totalVeiculos = count($veiculos);

function escapar($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, "UTF-8");
}
?>

<!-- CABEÇALHO -->
<div class="page-heading">

    <div>
        <p class="eyebrow">CADASTRO <span>•</span> GESTÃO DE VEÍCULOS</p>

        <h1>Cadastro de veículos</h1>

        <p class="page-description">
            Cadastre, consulte e gerencie os veículos registrados no sistema.
        </p>
    </div>

    <div class="heading-date">
        <span class="date-icon">▣</span>
        <?= date('d/m/Y') ?>
    </div>

</div>


<!-- INDICADORES -->
<div class="stats-grid stats-grid-two">

    <article class="stat-card">

        <div class="stat-top">
            <span class="stat-label">Veículos cadastrados</span>
            <span class="stat-icon blue">▦</span>
        </div>

        <div class="stat-value">
            <?= $totalVeiculos ?>
        </div>

        <div class="stat-foot">
            <span class="status-dot"></span>
            Registros no sistema
        </div>

    </article>


    <article class="stat-card">

        <div class="stat-top">
            <span class="stat-label">Situação do módulo</span>
            <span class="stat-icon green">✓</span>
        </div>

        <div class="stat-value stat-text">
            Operacional
        </div>

        <div class="stat-foot muted">
            Gerenciamento de veículos
        </div>

    </article>

</div>


<!-- MENSAGENS -->
<?php if ($mensagem): ?>

    <div class="alert-success">
        <?= escapar($mensagem) ?>
    </div>

<?php endif; ?>


<?php if ($erro): ?>

    <div class="alert-error">
        <?= escapar($erro) ?>
    </div>

<?php endif; ?>


<!-- FORMULÁRIO -->
<section class="panel">

    <div class="panel-header">

        <div>
            <h2>
                <?= $veiculoEdicao ? 'Editar veículo' : 'Cadastrar veículo' ?>
            </h2>

            <p>
                <?= $veiculoEdicao
                    ? 'Atualize as informações do veículo selecionado.'
                    : 'Preencha os dados para adicionar um novo veículo.' ?>
            </p>
        </div>

        <?php if ($veiculoEdicao): ?>

            <span class="count-pill">Modo de edição</span>

        <?php else: ?>

            <span class="count-pill">Novo cadastro</span>

        <?php endif; ?>

    </div>


    <div style="padding: 0 21px 21px;">

        <form method="POST" action="?page=cadastro">

            <input
                type="hidden"
                name="acao"
                value="<?= $veiculoEdicao ? 'atualizar' : 'cadastrar' ?>"
            >

            <?php if ($veiculoEdicao): ?>

                <input
                    type="hidden"
                    name="id"
                    value="<?= escapar($veiculoEdicao['id']) ?>"
                >

            <?php endif; ?>


            <div class="form-grid">

                <div class="input-group">

                    <label for="placa">Placa</label>

                    <input
                        type="text"
                        id="placa"
                        name="placa"
                        maxlength="7"
                        value="<?= escapar($veiculoEdicao['placa'] ?? '') ?>"
                        placeholder="ABC1D23"
                        required
                    >

                </div>


                <div class="input-group">

                    <label for="modelo">Modelo</label>

                    <input
                        type="text"
                        id="modelo"
                        name="modelo"
                        value="<?= escapar($veiculoEdicao['modelo'] ?? '') ?>"
                        placeholder="Toyota Corolla"
                        required
                    >

                </div>


                <div class="input-group">

                    <label for="cor">Cor</label>

                    <input
                        type="text"
                        id="cor"
                        name="cor"
                        value="<?= escapar($veiculoEdicao['cor'] ?? '') ?>"
                        placeholder="Prata"
                        required
                    >

                </div>

            </div>


            <div class="form-actions">

                <button type="submit" class="btn-primary">

                    <?= $veiculoEdicao
                        ? 'Salvar alterações'
                        : 'Cadastrar veículo' ?>

                </button>


                <?php if ($veiculoEdicao): ?>

                    <a href="?page=cadastro" class="btn-secondary">
                        Cancelar
                    </a>

                <?php endif; ?>

            </div>

        </form>

    </div>

</section>


<!-- LISTAGEM DE VEÍCULOS -->
<section class="panel" style="margin-top: 22px;">

    <div class="panel-header">

        <div>
            <h2>Lista de veículos</h2>

            <p>
                Consulte e gerencie os veículos cadastrados no sistema.
            </p>
        </div>

        <span class="count-pill">
            <?= $totalVeiculos ?> veículos
        </span>

    </div>


    <!-- PESQUISA -->
    <div class="table-toolbar">

        <label class="search-box">

            <span>⌕</span>

            <input
                type="search"
                id="vehicleSearch"
                placeholder="Buscar pela placa..."
                autocomplete="off"
            >

        </label>

        <span class="table-hint">
            Pesquise veículos pela placa
        </span>

    </div>


    <!-- TABELA -->
    <div class="table-wrap">

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>PLACA</th>
                    <th>MODELO</th>
                    <th>COR</th>
                    <th>AÇÕES</th>
                </tr>

            </thead>


            <tbody id="vehicleTable">

                <?php if ($totalVeiculos > 0): ?>

                    <?php foreach ($veiculos as $veiculo): ?>

                        <tr data-plate="<?= escapar(strtolower($veiculo['placa'])) ?>">

                            <td>
                                <?= escapar($veiculo['id']) ?>
                            </td>

                            <td>
                                <span class="plate">
                                    <?= escapar($veiculo['placa']) ?>
                                </span>
                            </td>

                            <td class="primary-cell">
                                <?= escapar($veiculo['modelo']) ?>
                            </td>

                            <td>
                                <?= escapar($veiculo['cor']) ?>
                            </td>

                            <td>

                                <div class="acoes">

                                    <a
                                        class="btn-editar"
                                        href="?page=cadastro&editar=<?= escapar($veiculo['id']) ?>"
                                    >
                                        Editar
                                    </a>


                                    <form
                                        method="POST"
                                        action="?page=cadastro"
                                        onsubmit="return confirm('Deseja realmente excluir este veículo?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="acao"
                                            value="excluir"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= escapar($veiculo['id']) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn-excluir"
                                        >
                                            Excluir
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="vazio">
                            Nenhum veículo cadastrado.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>


        <div class="empty-state" id="vehicleEmpty" hidden>
            Nenhum veículo encontrado para essa placa.
        </div>

    </div>


    <div class="panel-footer">

        <span>Dados dos veículos cadastrados no sistema.</span>

        <span><?= $totalVeiculos ?> registros</span>

    </div>

</section>


<!-- PESQUISA POR PLACA -->
<script>

document.getElementById('vehicleSearch').addEventListener('input', function () {

    const pesquisa = this.value.toLowerCase().trim();

    const linhas = document.querySelectorAll('#vehicleTable tr[data-plate]');

    const vazio = document.getElementById('vehicleEmpty');

    let encontrados = 0;

    linhas.forEach(function (linha) {

        const placa = linha.dataset.plate;

        const corresponde = placa.includes(pesquisa);

        linha.style.display = corresponde ? '' : 'none';

        if (corresponde) {
            encontrados++;
        }

    });

    vazio.hidden = encontrados > 0 || pesquisa === '';

});

</script>
