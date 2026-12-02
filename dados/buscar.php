
<?php

require_once __DIR__ . "/../conexao.php";

$placa = strtoupper(trim($_GET["placa"] ?? ""));
$placa = str_replace([" ", "-"], "", $placa);

$veiculo = null;

if ($placa !== "") {

    try {

        $sql = "SELECT
                    m.id,
                    v.placa,
                    v.modelo,
                    v.cor,
                    m.data_entrada
                FROM movimentacoes m
                INNER JOIN veiculos v
                    ON m.veiculo_id = v.id
                WHERE REPLACE(REPLACE(UPPER(v.placa), ' ', ''), '-', '') = ?
                    AND UPPER(m.status) = 'ESTACIONADO'
                    AND m.data_saida IS NULL
                ORDER BY m.id DESC
                LIMIT 1";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("s", $placa);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $veiculo = $resultado->fetch_assoc();

        $stmt->close();

    } catch (mysqli_sql_exception $e) {

        error_log($e->getMessage());
        $erroBusca = "Erro ao consultar o veículo. Tente novamente.";

    }
}

?>

<?php if ($placa !== ""): ?>

<section class="panel" style="margin-top: 22px;  padding: 0 21px 24px;">

    <div class="panel-header">
        <div>
            <h2>Resultado da pesquisa</h2>
            <p>Confira os dados do veículo antes de registrar a saída.</p>
        </div>
    </div>

    <?php if (!empty($erroBusca)): ?>

        <div class="alert-error">
            <?= htmlspecialchars($erroBusca, ENT_QUOTES, "UTF-8") ?>
        </div>

    <?php elseif ($veiculo): ?>

        <div class="alert-success">
            Veículo encontrado! Ele está estacionado.
        </div>

        <div class="form-grid">

            <div class="input-group">
                <label>Placa</label>
                <input type="text" value="<?= htmlspecialchars($veiculo["placa"], ENT_QUOTES, "UTF-8") ?>" readonly>
            </div>

            <div class="input-group">
                <label>Modelo</label>
                <input type="text" value="<?= htmlspecialchars($veiculo["modelo"], ENT_QUOTES, "UTF-8") ?>" readonly>
            </div>

            <div class="input-group">
                <label>Cor</label>
                <input type="text" value="<?= htmlspecialchars($veiculo["cor"], ENT_QUOTES, "UTF-8") ?>" readonly>
            </div>

            <div class="input-group">
                <label>Data e hora da entrada</label>
                <input type="text" value="<?= htmlspecialchars(date('d/m/Y H:i', strtotime($veiculo["data_entrada"])), ENT_QUOTES, "UTF-8") ?>" readonly>
            </div>

        </div>

        <div class="form-actions">
                <form action="pages/finalizar.php" method="POST"
                    onsubmit="return confirm('Confirma a saída deste veículo?');">

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $veiculo["id"] ?>"
                >

                <button type="submit" class="btn-primary">
                    Confirmar saída
                </button>

            </form>

            <a href="index.php?page=saida" class="btn-secondary">
                Voltar
            </a>

        </div>

    <?php else: ?>

        <div class="alert-error">
            Veículo não encontrado ou não está estacionado.
        </div>

        <div class="form-actions">
            <a href="index.php?page=saida" class="btn-secondary">
                Voltar
            </a>
        </div>

    <?php endif; ?>

</section>

<?php endif; ?>
