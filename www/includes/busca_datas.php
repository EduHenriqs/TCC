<?php
header('Content-Type: application/json');
include "sqls.php";
include "conexao.php";

$result_datas = mysqli_query($conect, $query_datas);


$dados = [];

while ($dados_datas = mysqli_fetch_assoc($result_datas)) {
    $dados[] = $dados_datas;
}

echo json_encode(['data' => $dados]);

exit();
