<?php
header('Content-Type: application/json');
include "sqls.php";
include "conexao.php";

$status = $_POST['status'] ?? '';
$ano = $_POST['ano'] ?? '';

if ($status == 't') {
    $result_mensalidades = mysqli_execute_query($conect, $query_mensalidades_ano, [$ano]);
} else {
    $result_mensalidades = mysqli_execute_query($conect, $query_mensalidades_status, [$status, $ano]);
}

$dados = [];

while ($dados_mensalidades = mysqli_fetch_assoc($result_mensalidades)) {
    $dados[] = $dados_mensalidades;
}

echo json_encode(['data' => $dados]);

exit();
