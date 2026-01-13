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

    $result_insert = mysqli_execute_query($conect, $insere_modelo_documento, [$documento, $editor, $tipo, $ativo]);
    $ultimo_id = mysqli_insert_id($conect);

    $erros_arquivo = 0;
    if ($_FILES['arquivo']['error'] == '0') {
        $arquivo_exp = pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION);
        $modelo = "documentos/modelo_documento/" . $ultimo_id . '.' . $arquivo_exp;
        $result_arquivo = mysqli_execute_query($conect, $update_arquivo, [$modelo, $ultimo_id]);
        if (!move_uploaded_file($_FILES['arquivo']['tmp_name'], '../' . $modelo)) {
            $erros_arquivo = 1;
        }
    }
    if ($erros_arquivo >= 1) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Modelo de documento cadastrado com sucesso, mas houve um erro ao salvar o modelo de folha timbrada'
        ]);
        exit;
    }

    if ($result_insert) {
        echo json_encode([
            'status' => 'success',
            'mensagens' => 'Modelo de documento cadastrada com sucesso !'
        ]);
        exit;
    }
    echo json_encode([
        'status' => 'erro',
        'mensagens' => 'Erro ao cadastrar modelo de documento !'
    ]);
    exit;
}

if ($acao == "deletar") {
    $result = mysqli_execute_query($conect, $deleta_modelo, [$id_modelo]);

    if ($result) {
        if (mysqli_affected_rows($conect) > 0) {
            echo json_encode([
                'status' => 'success',
                'mensagens' => 'Modelo de documento excluido com sucesso !'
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
    if ($_FILES['arquivo']['error'] == '0') {
        $arquivo_exp = pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION);
        $modelo = "documentos/modelo_documento/" . $id_modelo . '.' . $arquivo_exp;
        $result_arquivo = mysqli_execute_query($conect, $update_arquivo, [$modelo, $id_modelo]);
        move_uploaded_file($_FILES['arquivo']['tmp_name'], '../' . $modelo);
    }
    $result_update = mysqli_execute_query($conect, $query_atualiza_modelo, [$documento, $editor, $tipo, $ativo, $id_modelo]);

    if (!$result_update) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao atualizar Modelo de Documento'
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'mensagens' => 'Modelo de Documento atualizado com sucesso !'
    ]);
    exit;
}
