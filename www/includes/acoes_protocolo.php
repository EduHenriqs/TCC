<?php

error_reporting(1);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');

require '../vendor/autoload.php';
include "sqls.php";
include "conexao.php";

use Mpdf\Mpdf;

$erros = [];
extract($_POST);

if ($acao == "cadastro") {

    foreach ($_POST as $campo => $valor) {
        if (!is_array($valor)) {
            if (trim($valor) === '' and $campo != 'pilula') {
                $erros[] = "O campo '$campo' está vazio.";
            }
        }
    }

    if (!empty($erros)) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => $erros
        ]);
        exit;
    }

    $result_insert = mysqli_execute_query($conect, $insere_protocolo, [$titulo, $editor, $modelo_documento, $data_evento]);
    $ultimo_id = mysqli_insert_id($conect);

    if ($result_insert and $ultimo_id != "") {

        $result_modelo = mysqli_execute_query($conect, $query_modelo_documento, [$modelo_documento]);
        $dados_modelo = mysqli_fetch_array($result_modelo);
        $diretorio = "../documentos/protocolo";
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0755, true);
        }
        $folhaTimbrada = "../" . $dados_modelo['folha_modelo'];
        $mpdf = new Mpdf([
            'margin_left'   => 25,
            'margin_right'  => 25,
            'margin_top'    => 40,
            'margin_bottom' => 30,
        ]);

        $mpdf->SetDocTemplate($folhaTimbrada, true);

        $mpdf->WriteHTML($editor);
        $filePath = "../documentos/protocolo/" . $ultimo_id . ".pdf";
        $mpdf->Output($filePath, \Mpdf\Output\Destination::FILE);

        echo json_encode([
            'status' => 'success',
            'mensagens' => 'Protocolo cadastrada com sucesso !'
        ]);
        exit;
    }
    echo json_encode([
        'status' => 'erro',
        'mensagens' => 'Erro ao cadastrar protocolo !'
    ]);
    exit;
}

if ($acao == "deletar") {
    $result = mysqli_execute_query($conect, $deleta_protocolo, [$id_protcolo]);

    if ($result) {
        if (mysqli_affected_rows($conect) > 0) {

            $caminho = "../documentos/protocolo/" . $id_protcolo . ".pdf";
            $remove_arquivo = unlink($caminho);

            if (!$remove_arquivo) {
                echo json_encode([
                    'status' => 'erro',
                    'mensagens' => 'Protocolo excluido com sucesso, porém erro ao excluir arquivo !'
                ]);
                exit;
            }

            echo json_encode([
                'status' => 'success',
                'mensagens' => 'Protocolo Rotária excluido com sucesso !'
            ]);
            exit;
        } else {
            echo json_encode([
                'status' => 'erro',
                'mensagens' => 'Nenhum registro encontrado para excluir.'
            ]);
            exit;
        }
    } else {
        $erro = mysqli_error($conect);

        if (strpos($erro, 'foreign key constraint fails') !== false) {
            echo json_encode([
                'status' => 'erro',
                'mensagens' => 'Não é possível excluir: este registro está vinculado a outros dados.'
            ]);
            exit;
        } else {
            $mensagem = "Erro ao excluir: " . $erro;
            echo json_encode([
                'status' => 'erro',
                'mensagens' => $mensagem
            ]);
            exit;
        }
    }
}


if ($acao == "atualizar") {

    foreach ($_POST as $campo => $valor) {
        if (!is_array($valor)) {
            if (trim($valor) === '') {
                $erros[] = "O campo '$campo' está vazio.";
            }
        }
    }

    if (!empty($erros)) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => $erros
        ]);
        exit;
    }

    $result_update = mysqli_execute_query($conect, $query_atualiza_protocolo, [$titulo, $editor, $data_evento, $id_protocolo]);

    if (!$result_update) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao atualizar Protocolo'
        ]);
        exit;
    }

    $result_modelo = mysqli_execute_query($conect, $query_protocolo, [$id_protocolo]);
    $dados_modelo = mysqli_fetch_array($result_modelo);

    $diretorio = "../documentos/protocolo";
    if (!is_dir($diretorio)) {
        mkdir($diretorio, 0755, true);
    }
    $folhaTimbrada = "../documentos/modelo_documento/" . $dados_modelo['tipo'] . ".pdf";
    $mpdf = new Mpdf([
        'margin_left'   => 25,
        'margin_right'  => 25,
        'margin_top'    => 40,
        'margin_bottom' => 30,
    ]);

    $pagecount = $mpdf->setSourceFile($folhaTimbrada);
    $templateId = $mpdf->importPage(1);
    $mpdf->useTemplate($templateId);

    $mpdf->WriteHTML($editor);
    $filePath = "../documentos/protocolo/" . $id_protocolo . ".pdf";
    $mpdf->Output($filePath, \Mpdf\Output\Destination::FILE);

    echo json_encode([
        'status' => 'success',
        'mensagens' => 'Protocolo atualizado com sucesso !'
    ]);
    exit;
}
