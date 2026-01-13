<?php
header('Content-Type: application/json');
include "sqls.php";
include "conexao.php";

$result_modelos_documento = mysqli_query($conect, $query_modelos_documento);


$dados = [];

while ($dados_modelos_documento = mysqli_fetch_assoc($result_modelos_documento)) {
    $dados[] = $dados_modelos_documento;
}

echo json_encode(['data' => $dados]);

exit();
