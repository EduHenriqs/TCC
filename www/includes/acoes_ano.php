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
            if (trim($valor) === '' and $campo != 'calendario_ano') {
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

    $result_insert = mysqli_execute_query($conect, $insere_ano, [$ano, $lema, $valor_mensalidade, $calendario, $ativo]);
    $ultimo_id = mysqli_insert_id($conect);

    if (!$result_insert) {

        $erro = mysqli_error($conect);
        if (strpos($erro, 'unico_ativo') !== false) {
            echo json_encode([
                'status' => 'erro',
                'mensagens' => 'Erro ao cadastrar, só pode haver um Ano Rotário ativo.'
            ]);
            exit;
        }
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao cadastrar Ano Rotário'
        ]);
        exit;
    }
    if ($ativo == 's') {
        $result_membros_ativos = mysqli_execute_query($conect, $query_membros_ativos);
        while ($dados_membros_ativos = mysqli_fetch_array($result_membros_ativos)) {
            if ($dados_membros_ativos['tipo_pagamento'] == 'a') {

                $total = 0;
                for ($i = 1; $i <= 12; $i++) {
                    $total = $total + $valor_mensalidade;
                }
                $result_insert_mensalidade = mysqli_execute_query($conect, $insere_pagamento_mensalidade, [$dados_membros_ativos['id'], 12, $ultimo_id, $total, 'a']);

                if (!$result_insert_mensalidade) {
                    $erros_mensalidade = 1;
                }
            } else if ($dados_membros_ativos['tipo_pagamento'] == 'm') {

                for ($i = 1; $i < 13; $i++) {
                    $result_insert_mensalidade = mysqli_execute_query($conect, $insere_pagamento_mensalidade, [$dados_membros_ativos['id'], $i, $ultimo_id, $valor_mensalidade, 'a']);
                }
                if (!$result_insert_mensalidade) {
                    $erros_mensalidade = 1;
                }
            } else if ($dados_membros_ativos['tipo_pagamento'] == 'i') {
                for ($i = 1; $i < 13; $i++) {

                    $result_insert_mensalidade = mysqli_execute_query($conect, $insere_pagamento_mensalidade, [$dados_membros_ativos['id'], $i, $ultimo_id, 0, 'i']);
                }
                if (!$result_insert_mensalidade) {
                    $erros_mensalidade = 1;
                }
            }
        }

        if ($erros_mensalidade >= 1) {
            echo json_encode([
                'status' => 'erro',
                'mensagens' => 'Ano Rotário cadastrado com sucesso, mas houve um erro ao gerar as mensalidades do membros.'
            ]);
            exit;
        }
    }
    echo json_encode([
        'status' => 'success',
        'mensagens' => 'Ano Rotário cadastrado com sucesso !'
    ]);
    exit;
}

if ($acao == "deletar") {

    $result = mysqli_execute_query($conect, $deleta_ano, [$id_ano]);

    if ($result) {
        if (mysqli_affected_rows($conect) > 0) {
            echo json_encode([
                'status' => 'success',
                'mensagens' => 'Ano excluido com sucesso !'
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
            if (trim($valor) === '' and $campo != 'calendario_ano') {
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

    $result_update = mysqli_execute_query($conect, $query_atualiza_ano, [$ano, $lema, $ativo, $calendario, $id_ano]);

    $erro = mysqli_error($conect);

    if (strpos($erro, 'unico_ativo') !== false) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao atualizar, só pode haver um Ano Rotário ativo.'
        ]);
        exit;
    }

    if (!$result_update) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao atualizar Ano'
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'mensagens' => 'Ano atualizado com sucesso !'
    ]);
    exit;
}
