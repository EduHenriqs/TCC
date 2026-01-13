<?php
header('Content-Type: application/json');
include "sqls.php";
include "conexao.php";


$result_ano = mysqli_query($conect, $query_ano_geral);


$dados = [];

while ($dados_ano = mysqli_fetch_assoc($result_ano)) {
    $dados[] = $dados_ano;
}

echo json_encode(['data' => $dados]);

exit();
