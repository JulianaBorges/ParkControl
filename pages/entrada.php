
<?php

require_once __DIR__ . "/../conexao.php";

$mensagem = "";
$tipoMensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recebe e padroniza a placa
    $placa = strtoupper(trim($_POST["placa"] ?? ""));
    $placa = str_replace([" ", "-"], "", $placa);

    if (empty($placa)) {

        $mensagem = "Informe a placa do veículo.";
        $tipoMensagem = "erro";

    } else {

        try {

            // 1. Verifica se o veículo está cadastrado
            $sql = "SELECT id
                    FROM veiculos
                    WHERE REPLACE(REPLACE(UPPER(placa), ' ', ''), '-', '') = ?";

            $consulta = $conexao->prepare($sql);
            $consulta->bind_param("s", $placa);
            $consulta->execute();

            $resultado = $consulta->get_result();
            $veiculo = $resultado->fetch_assoc();
            $consulta->close();

            if (!$veiculo) {

                $mensagem = "Veículo não cadastrado. Cadastre o veículo antes de registrar a entrada.";
                $tipoMensagem = "erro";

            } else {

                // 2. Verifica se já existe uma movimentação aberta
                $sql = "SELECT id
                        FROM movimentacoes
                        WHERE veiculo_id = ?
                        AND data_saida IS NULL
                        LIMIT 1";

                $consulta = $conexao->prepare($sql);
                $consulta->bind_param("i", $veiculo["id"]);
                $consulta->execute();

                $resultado = $consulta->get_result();
                $movimentacao = $resultado->fetch_assoc();
                $consulta->close();

                if ($movimentacao) {

                    $mensagem = "Este veículo já está estacionado.";
                    $tipoMensagem = "erro";

                } else {

                    // 3. Registra a entrada do veículo
                    $status = "ESTACIONADO";

                    $sql = "INSERT INTO movimentacoes
                            (veiculo_id, status)
                            VALUES (?, ?)";

                    $consulta = $conexao->prepare($sql);
                    $consulta->bind_param(
                        "is",
                        $veiculo["id"],
                        $status
                    );

                    $consulta->execute();
                    $consulta->close();

                    $mensagem = "Entrada do veículo registrada com sucesso!";
                    $tipoMensagem = "sucesso";
                }
            }

        } catch (mysqli_sql_exception $e) {

            $mensagem = "Ocorreu um erro ao registrar a entrada. Verifique a conexão e a estrutura do banco de dados.";
            $tipoMensagem = "erro";

            // Registra o erro no log do PHP
            error_log($e->getMessage());
        }
    }
}

?>

<div class="page-heading">
    <div>
        <span class="eyebrow">CONTROLE DE ESTACIONAMENTO</span>
        <h1>Registro de Entrada</h1>
        <p>Registre a entrada de veículos no estacionamento.</p>
    </div>
</div>

<?php if (!empty($mensagem)): ?>

    <div class="<?= $tipoMensagem === 'sucesso' ? 'alert-success' : 'alert-error' ?>">
        <?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?>
    </div>

<?php endif; ?>


<section class="panel entrada-panel">

    <div class="panel-header">
        <div>
            <h2>Entrada de veículo</h2>
            <p>Informe a placa para iniciar uma nova movimentação.</p>
        </div>
    </div>

    <form method="POST" action="index.php?page=entrada" class="entrada-form">

        <div class="input-group">
            <label for="placa">Placa do veículo</label>

            <input
                type="text"
                id="placa"
                name="placa"
                placeholder="Ex.: ABC1D23"
                maxlength="10"
                required
                autofocus
                autocomplete="off"
                value="<?= htmlspecialchars($_POST['placa'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

        <div class="entrada-acoes">

            <button type="submit" class="btn-primary">
                Registrar entrada
            </button>

            <button type="reset" class="btn-secondary">
                Limpar
            </button>

        </div>

    </form>

</section>

