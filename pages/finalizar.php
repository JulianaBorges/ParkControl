
<?php

require_once __DIR__ . "/../conexao.php";

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php?page=resultado");
    exit;
}

// Recebe e valida o ID da movimentação
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: ../index.php?page=resultado&resultado=id_invalido");
    exit;
}

try {

    // Registra a saída e calcula o tempo de permanência em minutos
    $sql = "UPDATE movimentacoes
            SET
                data_saida = NOW(),
                status = 'FINALIZADO',
                tempo_permanencia_minutos =
                    GREATEST(0, TIMESTAMPDIFF(MINUTE, data_entrada, NOW()))
            WHERE id = ?
            AND data_saida IS NULL
            AND UPPER(status) = 'ESTACIONADO'";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows === 1) {

        $stmt->close();

        header("Location: ../index.php?page=resultado&resultado=sucesso");
        exit;

    }

    $stmt->close();

    header("Location: ../index.php?page=resultado&resultado=nao_encontrado");
    exit;

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    header("Location: ../index.php?page=resultado&resultado=erro");
    exit;
}
