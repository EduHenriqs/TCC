<?php
header('Content-Type: application/json');
include "sqls.php";
include "conexao.php";

$result_protocolos = mysqli_query($conect, $query_protocolos);


$dados = [];

while ($dados_protocolos = mysqli_fetch_assoc($result_protocolos)) {
    $dados[] = $dados_protocolos;
}

echo json_encode(['data' => $dados]);

exit();
