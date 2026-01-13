<?php
header('Content-Type: application/json; charset=utf-8');
require '../vendor/autoload.php';
include "sqls.php";
include "conexao.php";

use Mpdf\Mpdf;

extract($_POST);

$result_dados = mysqli_execute_query($conect, $query_mensalidade_validar, [$id_pagamento]);
$dados_pagamento = mysqli_fetch_array($result_dados);

$result_modelo = mysqli_query($conect, $query_recibo_ativo);
$dados_modelo = mysqli_fetch_array($result_modelo);

$valor = number_format($dados_pagamento['valor'], 2, ',', '.');
$hoje = date("d/m/Y");

$mes_nome = match ($dados_pagamento['mes_referencia']) {
    1 => "Janeiro",
    2 => "Fevereiro",
    3 => "Março",
    4 => "Abril",
    5 => "Maio",
    6 => "Junho",
    7 => "Julho",
    8 => "Agosto",
    9 => "Setembro",
    10 => "Outubro",
    11 => "Novembro",
    12 => "Dezembro",
};

$conteudo = "<div style='text-align:center;'>
        <h3 style='text-decoration: underline;'>Recibo de Mensalidade</h3>
        <br>
        <p>Recebemos de</p> 
        <span style='font-weight: bold;'>" . $dados_pagamento['nome'] . "</span>
        <p>O valor de R$ " . $valor . " referente ao pagamento da mensalidade do mês de " . $mes_nome . " do Rotaract Club Erechim Paiol Grande do " . $dados_pagamento['ano'] . ".</p> <br>
        <p>Erechim, " . $hoje . "</p>
        </div>";

$folhaTimbrada = "../" . $dados_modelo['folha_modelo'];

$mpdf = new Mpdf([
    'format' => [150, 200],
    'margin_left'   => 25,
    'margin_right'  => 25,
    'margin_top'    => 40,
    'margin_bottom' => 30,
]);

$mpdf->SetDocTemplate($folhaTimbrada, true);

$mpdf->WriteHTML($conteudo);
$filePath = "../documentos/recibos_mensalidades/" . $id_pagamento . ".pdf";
$mpdf->Output($filePath, \Mpdf\Output\Destination::FILE);

if ($mpdf) {
    echo json_encode([
        'status' => 'success',
    ]);
    exit();
}

echo json_encode([
    'status' => 'erro',
    'mensagens' => 'Ocorreu um erro ao visualizar o comprovante.'
]);
exit();
