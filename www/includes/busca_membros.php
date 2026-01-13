<?php
header('Content-Type: application/json');
include "sqls.php";
include "conexao.php";

$result_usuario = mysqli_query($conect, $query_membros_geral);


$dados = [];

while ($dados_usuario = mysqli_fetch_assoc($result_usuario)) {
    $dados[] = $dados_usuario;
}

echo json_encode(['data' => $dados]);

exit();
