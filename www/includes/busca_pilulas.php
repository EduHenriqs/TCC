<?php
header('Content-Type: application/json');
include "sqls.php";
include "conexao.php";

$result_pilulas = mysqli_query($conect, $query_pilulas);


$dados = [];

while ($dados_pilulas = mysqli_fetch_assoc($result_pilulas)) {
    $dados[] = $dados_pilulas;
}

echo json_encode(['data' => $dados], JSON_UNESCAPED_UNICODE);

exit();
