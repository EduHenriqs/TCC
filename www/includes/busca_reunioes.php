<?php
header('Content-Type: application/json');
include "sqls.php";
include "conexao.php";

$result_reunioes = mysqli_query($conect, $query_reunioes);


$dados = [];

while ($dados_reunioes = mysqli_fetch_assoc($result_reunioes)) {
    $dados[] = $dados_reunioes;
}

echo json_encode(['data' => $dados]);

exit();
