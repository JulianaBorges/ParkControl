

<?php

$resultadoSaida = $_GET["resultado"] ?? "";

$mensagensSaida = [
    "sucesso" => [
        "tipo" => "sucesso",
        "texto" => "Saída registrada com sucesso! O veículo foi liberado do estacionamento."
    ],
    "nao_encontrado" => [
        "tipo" => "erro",
        "texto" => "Não foi possível registrar a saída. O veículo pode já ter sido liberado."
    ],
    "id_invalido" => [
        "tipo" => "erro",
        "texto" => "Movimentação inválida."
    ],
    "erro" => [
        "tipo" => "erro",
        "texto" => "Ocorreu um erro ao registrar a saída. Tente novamente."
    ]
];

?>

<div class="page-heading">

    <div>
        <p class="eyebrow">MOVIMENTAÇÕES <span>•</span> REGISTRO DE SAÍDA</p>

        <h1>Registro de saída</h1>

        <p class="page-description">
            Localize o veículo pela placa para registrar sua saída do estacionamento.
        </p>
    </div>

    <div class="heading-date">
        <span class="date-icon">▣</span>
        <?= date('d/m/Y') ?>
    </div>

</div>

<?php if (isset($mensagensSaida[$resultadoSaida])): ?>

    <?php $retorno = $mensagensSaida[$resultadoSaida]; ?>

    <div class="<?= $retorno["tipo"] === "sucesso" ? "alert-success" : "alert-error" ?>">
        <?= htmlspecialchars($retorno["texto"], ENT_QUOTES, "UTF-8") ?>
    </div>

<?php endif; ?>


<!-- INDICADORES -->
<div class="stats-grid stats-grid-two">

    <article class="stat-card">

        <div class="stat-top">
            <span class="stat-label">Operação</span>
            <span class="stat-icon blue">⌕</span>
        </div>

        <div class="stat-value stat-text">
            Consultar veículo
        </div>

        <div class="stat-foot muted">
            Pesquisa por placa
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
            Registro de movimentação
        </div>

    </article>

</div>


<!-- FORMULÁRIO DE PESQUISA -->
<section class="panel">

    <div class="panel-header">

        <div>
            <h2>Localizar veículo</h2>

            <p>
                Informe a placa para consultar os dados do veículo estacionado.
            </p>
        </div>

        <span class="count-pill">
            Consulta por placa
        </span>

    </div>


    <div style="padding: 0 21px 24px;">

        <form action="index.php" method="GET">

            <input type="hidden" name="page" value="saida">

            <div class="form-grid" style="grid-template-columns: 1fr;">

                <div class="input-group">

                    <label for="placa">
                        Placa do veículo
                    </label>

                    <input
                        type="text"
                        id="placa"
                        name="placa"
                        placeholder="Ex: ABC1D23"
                        maxlength="10"
                        required
                        autocomplete="off"
                        style="text-transform: uppercase;"
                        value="<?= htmlspecialchars($_GET['placa'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >

                </div>

            </div>


            <div class="form-actions">

                <button type="submit" class="btn-primary">
                    Pesquisar veículo
                </button>

            </div>

        </form>

    </div>

</section>

<!-- // Se houver uma placa na URL, carrega o resultado da pesquisa. -->

        <?php
        if (isset($_GET["placa"]) && trim($_GET["placa"]) !== "") {
            require __DIR__ . "/../dados/buscar.php";
        }
        ?>


<!-- INFORMAÇÃO -->
<section class="panel" style="margin-top: 22px;">

    <div class="panel-header">

        <div>
            <h2>Como funciona?</h2>

            <p>
                Siga as etapas para realizar o registro de saída.
            </p>
        </div>

    </div>

    <div style="padding: 0 21px 21px;">

        <div class="stat-foot muted" style="font-size: 11px; line-height: 2;">

            <p>01. Informe a placa do veículo.</p>

            <p>02. Clique em pesquisar veículo.</p>

            <p>03. Confira os dados apresentados.</p>

            <p>04. Confirme o registro de saída.</p>

        </div>

    </div>

</section>
