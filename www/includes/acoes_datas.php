<?php

error_reporting(1);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');

include "sqls.php";
include "conexao.php";

$erros = [];
extract($_POST);

if ($acao == "cadastro") {

    foreach ($_POST as $campo => $valor) {
        if (!is_array($valor) and $campo != 'id_data') {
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

    if (strlen($mes) < 2) {
        str_pad($mes, 2, "0", STR_PAD_LEFT);
    }
    if (strlen($dia) < 2) {
        str_pad($dia, 2, "0", STR_PAD_LEFT);
    }

    $data = date('Y') . "/" . $mes . "/" . $dia;
    $result_insert = mysqli_execute_query($conect, $insere_data, [$data, $descricao]);
    $ultimo_id = mysqli_insert_id($conect);

    if ($result_insert and $ultimo_id != "") {
        echo json_encode([
            'status' => 'success',
            'mensagens' => 'Data cadastrada com sucesso'
        ]);
        exit;
    }
    echo json_encode([
        'status' => 'erro',
        'mensagens' => 'Erro ao cadastrar Data'
    ]);
    exit;
}

if ($acao == "deletar") {

    $result = mysqli_execute_query($conect, $deleta_data, [$id_data]);

    if ($result) {
        if (mysqli_affected_rows($conect) > 0) {
            echo json_encode([
                'status' => 'success',
                'mensagens' => 'Data excluido com sucesso !'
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

    if (strlen($mes) < 2) {
        str_pad($mes, 2, "0", STR_PAD_LEFT);
    }
    if (strlen($dia) < 2) {
        str_pad($dia, 2, "0", STR_PAD_LEFT);
    }
    $data = date('Y') . "/" . $mes . "/" . $dia;
    $result_update = mysqli_execute_query($conect, $query_atualiza_data, [$data, $descricao, $id_data]);

    if (!$result_update) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao atualizar Data'
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'mensagens' => 'Data atualizado com sucesso !'
    ]);
    exit;
}
