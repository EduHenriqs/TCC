<?php

error_reporting(1);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');

include "sqls.php";
include "conexao.php";

$erros = [];
extract($_POST);
$troca_senha = $troca_senha ?? 'n';

if ($acao == "cadastro_cargo") {

    $result_cargo_pessoa = mysqli_execute_query($conect, $query_cargo_pessoa, [$id_cargo, $id_membro]);
    $quant_cargo_pessoa = mysqli_num_rows($result_cargo_pessoa);



    if ($quant_cargo_pessoa >= 1) {
        $cargo_pessoa = mysqli_execute_query($conect, $deleta_cargo_pessoa, [$id_membro, $id_cargo]);
    } else {

        $result_vinculo_cargo = mysqli_execute_query($conect, $query_vinculo_cargo, [$id_cargo]);
        $dados_vinculo_cargo = mysqli_fetch_array($result_vinculo_cargo);

        if ($dados_vinculo_cargo['multiusuario'] == 'n' and $dados_vinculo_cargo['possui_vinculo'] == 's') {
            echo json_encode([
                'status' => 'erro',
                'mensagens' => 'Já existe uma pessoa vinculada a este cargo.'
            ]);
            exit;
        }
        $cargo_pessoa = mysqli_execute_query($conect, $insere_cargo_pessoa, [$id_membro, $id_cargo]);
    }

    if (!$cargo_pessoa) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao vincular cargo a pessoa'
        ]);
        exit;
    } else {
        echo json_encode([
            'status' => 'success'
        ]);
        exit();
    }
}

if ($acao == "atualizar") {

    foreach ($_POST as $campo => $valor) {
        if (!is_array($valor)) {
            if (trim($valor) === '' and $campo != "senha" and $campo != "confirma_senha") {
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
		if($senha != "" and $confirma_senha != ""){
			
			if($senha != $confirma_senha){
				echo json_encode([
					'status' => 'erro',
					'mensagens' => 'As senhas não são iguais, favor revisar.'
				]);
				exit;				
			}
			
			$senha_encriptada = password_hash($senha, PASSWORD_DEFAULT);
			$result_update = mysqli_execute_query($conect, $query_atualiza_pessoa_senha, [$nome, $email, $sexo, $data_nascimento, $status, $senha_encriptada, $troca_senha, $id_pessoa]);
		}else{
			$result_update = mysqli_execute_query($conect, $query_atualiza_pessoa, [$nome, $email, $sexo, $data_nascimento, $status, $troca_senha, $id_pessoa]);
		}
    

    if (!$result_update) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao atualizar membro'
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'mensagens' => 'Membro atualizado com sucesso !'
    ]);
    exit;
}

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

    $result_membro = mysqli_execute_query($conect, $query_verifica_membro, [$nome, $email]);
    $num_membro = mysqli_num_rows($result_membro);

    if ($num_membro != 0) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Nome ou E-mail já cadastrado.'
        ]);
        exit;
    }

    if ($senha != $confirma_senha) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'As senhas não coincidem.'
        ]);
        exit;
    }

    $senha_encriptada = password_hash($senha, PASSWORD_DEFAULT);

    $result_insert = mysqli_execute_query($conect, $insere_membro, [$nome, $email, $senha_encriptada, $troca_senha, $sexo, $data_nascimento, $status, $tipo_pagamento]);
    $ultimo_id = mysqli_insert_id($conect);

    if (!$result_insert) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Erro ao cadastrar membro'
        ]);
        exit;
    }
    $erros_mensalidade = 0;
    $mes_atual = date("n");
    $mes_alvo = 7;

    if ($mes_atual <= $mes_alvo) {
        $faltam = $mes_alvo - $mes_atual;
    } else {
        $faltam = (12 - $mes_atual) + $mes_alvo;
    }

    $result_ano = mysqli_execute_query($conect, $query_ano_ativo);
    $dados_ano = mysqli_fetch_array($result_ano);

    if ($tipo_pagamento == 'a') {

        $total = 0;
        for ($i = 0; $i < $faltam; $i++) {
            $total = $total + $dados_ano['valor_mensalidade'];
        }
        $result_insert_mensalidade = mysqli_execute_query($conect, $insere_pagamento_mensalidade, [$ultimo_id, $mes_atual, $dados_ano['id'], $total, 'a']);

        if (!$result_insert_mensalidade) {
            $erros_mensalidade = 1;
        }
    } else if ($tipo_pagamento == 'm') {
        $mes_mensalidade = $mes_atual;
        for ($i = 0; $i < $faltam; $i++) {

            $result_insert_mensalidade = mysqli_execute_query($conect, $insere_pagamento_mensalidade, [$ultimo_id, $mes_mensalidade, $dados_ano['id'], $dados_ano['valor_mensalidade'], 'a']);

            if ($mes_mensalidade == 12) {
                $mes_mensalidade = 1;
            } else {
                $mes_mensalidade++;
            }
            if (!$result_insert_mensalidade) {
                $erros_mensalidade = 1;
            }
        }
    } else if ($tipo_pagamento == 'i') {
        $mes_mensalidade = $mes_atual;
        for ($i = 0; $i < $faltam; $i++) {

            $result_insert_mensalidade = mysqli_execute_query($conect, $insere_pagamento_mensalidade, [$ultimo_id, $mes_mensalidade, $dados_ano['id'], 0, 'i']);

            if ($mes_mensalidade == 12) {
                $mes_mensalidade = 1;
            } else {
                $mes_mensalidade++;
            }
            if (!$result_insert_mensalidade) {
                $erros_mensalidade = 1;
            }
        }
    }

    if ($erros_mensalidade > 0) {
        echo json_encode([
            'status' => 'erro',
            'mensagens' => 'Membro cadastrado com sucesso, porém ocorreu um erro ao gerar as mensalidades.'
        ]);
        exit;
    }



    echo json_encode([
        'status' => 'success',
        'mensagens' => 'Membro cadastrado com sucesso !'
    ]);
    exit;
}

if ($acao == "deletar") {

    $result = mysqli_execute_query($conect, $query_deleta_membro, [$id_pessoa]);

    if ($result) {
        if (mysqli_affected_rows($conect) > 0) {
            echo json_encode([
                'status' => 'success',
                'mensagens' => 'Membro excluido com sucesso !'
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

if ($acao == "resetar_senha") {

	$senha_encriptada = password_hash($senha, PASSWORD_DEFAULT);
    $result_update_senha = mysqli_execute_query($conect, $update_senha, [$senha_encriptada, $id_membro]);

	if($result_update_senha){
        echo json_encode([
            'status' => 'success'
        ]);
        exit();		
	}else{
        echo json_encode([
            'status' => 'erro',
			'mensagens' => 'Ocorreu um erro ao alterar sua senha, tente novamente.'
        ]);
        exit();				
	}
        echo json_encode([
            'status' => 'erro',
			'mensagens' => 'Ocorreu um erro ao alterar sua senha, tente novamente.'
        ]);
        exit();		
}