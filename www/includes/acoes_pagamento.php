<?php

error_reporting(1);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');

include "sqls.php";
include "conexao.php";

$erros = [];
extract($_POST);

if ($acao == "cadastrar_pagamento") {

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
        $caminho_comprovante = "documentos/comprovantes_pagamento/" . $id_pagamento . '.' . $arquivo_exp;
        $result_pagamento = mysqli_execute_query($conect, $insere_pagamento_membro, [$data_pagamento, 'e', $caminho_comprovante, $id_pagamento]);
        if (move_uploaded_file($_FILES['arquivo']['tmp_name'], '../' . $caminho_comprovante) and $result_pagamento) {
            echo json_encode([
                'status' => 'success',
                'mensagens' => 'Pagamento cadastrado com sucesso !'
            ]);
            exit;
        } else {
            echo json_encode([
                'status' => 'erro',
                'mensagens' => 'Erro ao cadastrar pagamento.'
            ]);
            exit;
        }
    }
    echo json_encode([
        'status' => 'erro',
        'mensagens' => 'Erro ao cadastrar pagamento.'
    ]);
    exit;
}

if ($acao == "deletar") {

    $result = mysqli_execute_query($conect, $deleta_mensalidade, [$id_pagamento]);

    if ($result) {
        if (mysqli_affected_rows($conect) > 0) {
            echo json_encode([
                'status' => 'success',
                'mensagens' => 'Mensalidade excluida com sucesso !'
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

if ($acao == "gerar_mensalidade") {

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


    $result_verifica = mysqli_execute_query($conect, $query_mensalidade_membro, [$membro, $ano_recebimento_cadastro, $mes_referencia]);
    $dados_verifica = mysqli_fetch_array($result_verifica);

    if ($dados_verifica['total'] != 0) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Já existe uma mensalidade para este membro no mês selecionado.'
        ]);
        exit;
    }

    $result = mysqli_execute_query($conect, $insere_pagamento_mensalidade, [$membro, $mes_referencia, $ano_recebimento_cadastro, $valor_mensalidade, 'a']);

    if ($result) {
        echo json_encode([
            'status' => 'success',
            'mensagens' => 'Mensalidade criada com sucesso !'
        ]);
        exit;
    }
    echo json_encode([
        'status' => 'erro',
        'mensagens' => 'Erro ao criar mensalidade.'
    ]);
    exit;
}

if ($acao == "aceitar_pagamento") {
    $observacao = "";
    $result = mysqli_execute_query($conect, $update_mensalidade, ['p', $observacao, $id_pagamento]);

    if ($result) {

        $result_dados = mysqli_execute_query($conect, $query_mensalidade_validar, [$id_pagamento]);
        $dados_pagamento = mysqli_fetch_array($result_dados);


        echo json_encode([
            'status' => 'success',
            'mensagens' => 'Pagamento aceito com sucesso !'
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'erro',
        'mensagens' => 'Ocorreu um erro ao aprovar o pagamento.'
    ]);
    exit;
}

if ($acao == "recusar_pagamento") {

    $result = mysqli_execute_query($conect, $update_mensalidade, ['r', $observacao, $id_pagamento]);

    if ($result) {
        echo json_encode([
            'status' => 'success',
            'mensagens' => 'Pagamento recusado !'
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'erro',
        'mensagens' => 'Ocorreu um erro ao reprovar o pagamento.'
    ]);
    exit;
}
