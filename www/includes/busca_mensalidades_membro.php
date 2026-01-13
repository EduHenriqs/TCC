<?php
header('Content-Type: application/json');
include "sqls.php";
include "conexao.php";

$membro = $_POST['membro'] ?? '';
$ano = $_POST['ano'] ?? '';


$result_mensalidades = mysqli_execute_query($conect, $query_mensalidades_membro, [$membro, $ano]);


$dados = [];

while ($dados_mensalidades = mysqli_fetch_assoc($result_mensalidades)) {
    $dados[] = $dados_mensalidades;
}

echo json_encode(['data' => $dados]);

exit();
