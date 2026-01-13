<?php

include "conexao.php";
include "sqls.php";

if ($_POST['usuario'] != "" and $_POST['senha'] != "") {

    $senha_entrada = trim($_POST['senha']);
    $usuario_entrada = trim($_POST['usuario']);

    $result_usuario = mysqli_execute_query($conect, $query_login, [$usuario_entrada]);
    $dados_usuario = mysqli_fetch_assoc($result_usuario);
    $num_usuario = mysqli_num_rows($result_usuario);

    if ($num_usuario > 0) {

        $senha_banco = $dados_usuario['senha'];
		
        if (password_verify($senha_entrada, $senha_banco)) {
			
			if($dados_usuario['troca_senha'] == 's'){
                $usr = base64_encode($dados_usuario['id']);
				$verificador = password_hash("trocar_senha", PASSWORD_DEFAULT);
                header("Location: ../resetar_senha.php?1=" . $usr . "&2=" . $verificador);
                exit();				
			}

            if ($dados_usuario['status'] == "a") {

                $cargos = explode(",", $dados_usuario['cargos']);

                session_name('sistema');
                session_start();

                $_SESSION['usuario_id'] = $dados_usuario['id'];
                $_SESSION['usuario_nome'] = $dados_usuario['nome'];
                $_SESSION['usuario_email'] = $dados_usuario['email'];
                $_SESSION['usuario_sexo'] = $dados_usuario['sexo'];
                $_SESSION['usuario_dt_nascimento'] = $dados_usuario['dt_nascimento'];
                $_SESSION['usuario_status'] = $dados_usuario['status'];
                $_SESSION['usuario_cargos'] = $cargos;
                $_SESSION['logado'] = 'true';
				$_SESSION['ultimo_acesso'] = time(); 
				$_SESSION['expira_em'] = time() + (4 * 60 * 60);

                header("Location: ../inicio.php");

            } else {

                $msg = urlencode("Usuário desligado ou em afastamento.");
                header("Location: ../index.php?msg=" . $msg);
                exit();
            }
        } else {

            $msg = urlencode("Usuário ou senha incorretos.");
            header("Location: ../index.php?msg=" . $msg);
            exit();
        }
    } else {

        $msg = urlencode("Usuário não encontrado.");
        header("Location: ../index.php?msg=" . $msg);
        exit();
    }
}
