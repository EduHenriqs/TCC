<?php
header('Content-Type: application/json');
include "sqls.php";
include "conexao.php";

$id_reuniao = $_POST['id_reuniao'];
$result_usuario = mysqli_execute_query($conect, $query_presenca_reuniao, [$id_reuniao]);


$dados = [];

while ($dados_usuario = mysqli_fetch_assoc($result_usuario)) {
    $dados[] = $dados_usuario;
}

echo json_encode(['data' => $dados]);

exit();
