<?php
header('Content-Type: application/json');
include "sqls.php";
include "conexao.php";

$pilula = $_POST['id_pilula'];

$result_pilulas = mysqli_execute_query($conect, $query_pilula, [$pilula]);


$dados = [];

while ($dados_pilulas = mysqli_fetch_assoc($result_pilulas)) {
    $dados[] = $dados_pilulas;
}

echo json_encode(['data' => $dados], JSON_UNESCAPED_UNICODE);

exit();
