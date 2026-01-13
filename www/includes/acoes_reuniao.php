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

if ($acao == "cadastrar") {
    $libera_vazio = ['pauta_reuniao', 'ata_reuniao', 'modelo_documento', 'ata', 'pauta'];
    foreach ($_POST as $campo => $valor) {
        if (!is_array($valor) and  !in_array($campo, $libera_vazio)) {
            if (trim($valor) === '') {
                $erros = "O campo '$campo' está vazio.";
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

    $result_insert = mysqli_execute_query($conect, $insere_reuniao, [$numero_reuniao, $tema_reuniao, $data_reuniao, $horario_reuniao, $ano_reuniao, $local_reuniao, $periodicidade_reuniao, $pauta, $modelo_documento, $ata]);
    $ultimo_id = mysqli_insert_id($conect);

    if ($result_insert) {

        if ($ata != "" and $modelo_documento != "") {
            $result_modelo = mysqli_execute_query($conect, $query_modelo_documento, [$modelo_documento]);
            $dados_modelo = mysqli_fetch_array($result_modelo);
            $diretorio = "../documentos/ata";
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

            $mpdf->WriteHTML($ata);
            $filePath = "../documentos/ata/" . $ultimo_id . ".pdf";
            $mpdf->Output($filePath, \Mpdf\Output\Destination::FILE);

            if (!$mpdf) {
                echo json_encode([
                    'status' => 'warning',
                    'mensagens' => 'Reunião cadastrada com sucesso, porém houve um erro ao gerar a Ata da Reunião.'
                ]);
                exit;
            }
        }

        if (is_array($presentes)) {
            $erros_presenca = 0;
            $result_membros = mysqli_query($conect, $query_membros_geral);
            while ($dados_membros = mysqli_fetch_array($result_membros)) {
                if ($dados_membros['status'] == "Ativo" or $dados_membros['status'] == "Convidado") {
                    if (in_array($dados_membros['id'], $presentes)) {
                        $presente = 's';
                    } else {
                        $presente = 'n';
                    }
                    $result_presenca = mysqli_execute_query($conect, $insere_presenca, [$ultimo_id, $dados_membros['id'], $presente]);
                    if (!$result_presenca) {
                        $erros_presenca++;
                    }
                }
            }

            if ($erros_presenca >= 1) {
                echo json_encode([
                    'status' => 'warning',
                    'mensagens' => 'Reunião cadastrada com sucesso, porém houve um erro ao salvar a frequência dos membros.'
                ]);
                exit;
            }
        }
        echo json_encode([
            'status' => 'success',
            'mensagens' => 'Reunião cadastrada com sucesso !'
        ]);
        exit;
    } else {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao cadastrar Reunião'
        ]);
        exit;
    }
    echo json_encode([
        'status' => 'erro',
        'mensagens' => 'Erro ao cadastrar Reunião'
    ]);
    exit;
}

if ($acao == "deletar") {
    $result = mysqli_execute_query($conect, $deleta_reuniao, [$id_reuniao]);

    if ($result) {
        if (mysqli_affected_rows($conect) > 0) {

            $caminho = "../documentos/ata/" . $id_reuniao . ".pdf";
            $remove_arquivo = unlink($caminho);

            if (!$remove_arquivo) {
                echo json_encode([
                    'status' => 'erro',
                    'mensagens' => 'Reunião excluido com sucesso, porém erro ao excluir arquivo !'
                ]);
                exit;
            }

            echo json_encode([
                'status' => 'success',
                'mensagens' => 'Reunião excluido com sucesso !'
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
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao exluir Reunião'
        ]);
        exit;
    }
}


if ($acao == "atualizar") {

    $libera_vazio = ['pauta_reuniao', 'ata_reuniao', 'modelo_documento', 'ata', 'pauta'];
    foreach ($_POST as $campo => $valor) {
        if (!is_array($valor) and  !in_array($campo, $libera_vazio)) {
            if (trim($valor) === '') {
                $erros = "O campo '$campo' está vazio.";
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
    $result_update = mysqli_execute_query($conect, $update_reuniao, [$numero_reuniao, $tema_reuniao, $data_reuniao, $horario_reuniao, $ano_reuniao, $local_reuniao, $periodicidade_reuniao, $pauta, $modelo_documento, $ata, $id_reuniao]);

    if ($result_update) {
        if ($ata != "" and $modelo_documento != "") {
            $result_modelo = mysqli_execute_query($conect, $query_modelo_documento, [$modelo_documento]);
            $dados_modelo = mysqli_fetch_array($result_modelo);
            $diretorio = "../documentos/ata";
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

            $mpdf->WriteHTML($ata);
            $filePath = "../documentos/ata/" . $id_reuniao . ".pdf";
            $mpdf->Output($filePath, \Mpdf\Output\Destination::FILE);

            if (!$mpdf) {
                echo json_encode([
                    'status' => 'warning',
                    'mensagens' => 'Reunião atualizada com sucesso, porém houve um erro ao gerar a Ata da Reunião.'
                ]);
                exit;
            }
        }
        if (is_array($presentes)) {
            $erros_presenca = 0;
            $result_membros = mysqli_query($conect, $query_membros_geral);
            while ($dados_membros = mysqli_fetch_array($result_membros)) {
                if ($dados_membros['status'] == "Ativo" or $dados_membros['status'] == "Convidado") {
                    if (in_array($dados_membros['id'], $presentes)) {
                        $presente = 's';
                    } else {
                        $presente = 'n';
                    }

                    $result_membro_reuniao = mysqli_execute_query($conect, $query_membro_reuniao, [$dados_membros['id'], $id_reuniao]);
                    $num_membros_reuniao = mysqli_num_rows($result_membro_reuniao);

                    if($num_membros_reuniao >= 1){
                        $result_presenca = mysqli_execute_query($conect, $update_presenca, [$presente, $dados_membros['id'], $id_reuniao]);
                    }else{
                        $result_presenca = mysqli_execute_query($conect, $insere_presenca, [$id_reuniao, $dados_membros['id'],$presente]);
                    }

                    if (!$result_presenca) {
                        $erros_presenca++;
                    }
                }
            }

            if ($erros_presenca >= 1) {
                echo json_encode([
                    'status' => 'warning',
                    'mensagens' => 'Reunião atualizada com sucesso, porém houve um erro ao salvar a frequência dos membros.'
                ]);
                exit;
            }
        }
        echo json_encode([
            'status' => 'success',
            'mensagens' => 'Reunião atualizada com sucesso !'
        ]);
        exit;
    }
}
