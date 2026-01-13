<?php
require '../vendor/autoload.php';

use Mpdf\Mpdf;

$html = $_POST['html'] ?? '';

if (empty($html)) {
    die('Nenhum conteúdo recebido');
}

$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 15,
    'margin_bottom' => 15,
]);


$bootstrap = file_get_contents('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');

$mpdf->WriteHTML($bootstrap, \Mpdf\HTMLParserMode::HEADER_CSS);
$mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

$pdf = $mpdf->Output('', 'S');

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="relatorio_faltas.pdf"');
echo $pdf;
exit;
