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
        exit();
    }

    $result_verifica_cargo = mysqli_execute_query($conect, $query_verifica_cargo, [$cargo]);
    $num_cargo = mysqli_num_rows($result_verifica_cargo);

    if ($num_cargo != 0) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Cargo já cadastrado.'
        ]);
        exit();
    }

    $result_insert = mysqli_execute_query($conect, $insere_cargo, [$cargo, $ativo, $multiusuario]);

    if (!$result_insert) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao cadastrar cargo'
        ]);
        exit();
    }

    echo json_encode([
        'status' => 'success',
        'mensagens' => 'Cargo cadastrado com sucesso !'
    ]);
    exit();
}

if ($acao == "deletar") {
    $result = mysqli_execute_query($conect, $deleta_cargo, [$id_cargo]);

    if ($result) {
        if (mysqli_affected_rows($conect) > 0) {
            echo json_encode([
                'status' => 'success',
                'mensagens' => 'Cargo excluido com sucesso !'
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

    $result_update = mysqli_execute_query($conect, $query_atualiza_cargo, [$cargo, $ativo, $multiusuario, $id_cargo]);

    if (!$result_update) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao atualizar cargo'
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'mensagens' => 'Cargo atualizado com sucesso !'
    ]);
    exit;
}


if ($acao == "permissao_cargo") {

    $result_permissao_cargo = mysqli_execute_query($conect, $query_permissao_cargo, [$id_cargo, $id_permissao]);
    $quant_permissao_cargo = mysqli_num_rows($result_permissao_cargo);

    if ($quant_permissao_cargo >= 1) {
        $permissao_cargo = mysqli_execute_query($conect, $deleta_permissao_cargo, [$id_cargo, $id_permissao]);
    } else {
        $permissao_cargo = mysqli_execute_query($conect, $insere_permissao_cargo, [$id_cargo, $id_permissao]);
    }

    if (!$permissao_cargo) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao vincular permissão ao cargo'
        ]);
        exit;
    } else {
        echo json_encode([
            'status' => 'success',
        ]);
        exit();
    }
}
