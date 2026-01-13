<?php

include "conexao.php";
include "sqls.php";

$id_membro = $_GET['id'] ?? null;

$result_usuario = mysqli_execute_query($conect, $query_dados_membro, [$id_membro]);
$dados_usuario = mysqli_fetch_assoc($result_usuario);

switch ($dados_usuario['status_membro']) {
    case "Ativo":
        $classe = "success";
        break;
    case "Desligado":
        $classe = "danger";
        break;
    case "Afastado":
        $classe = "warning";
        break;
    case "Convidado":
        $classe = "secondary";
        break;
    default:
        $classe = "light";
        break;
}

if($dados_usuario['troca_senha'] == 's'){
	$trocar_senha = "checked";
}else{
	$trocar_senha = "";
}

$cargos = explode(";", $dados_usuario['cargos']);

?>
<form name="edita_membro" id="edita_membro" method="post">
    <input type="hidden" name="id_pessoa" id="id_pessoa" value="<?php print $id_membro; ?>">
    <div class="row">
        <div class="col-md-6">
            <div class="form-floating mb-3">
                <input type="text" class="form-control teste" id="nome" name="nome" placeholder="Nome Completo" autocomplete="off" value="<?php print $dados_usuario['nome']; ?>">
                <label for="nome">Nome Completo</label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-floating mb-3">
                <input type="email" class="form-control teste" id="email" name="email" placeholder="nome@email.com.br" autocomplete="off" value="<?php print $dados_usuario['email']; ?>">
                <label for="email">E-mail</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating mb-3">
                <input type="date" class="form-control teste" id="data_nascimento" name="data_nascimento" placeholder="Data de Nascimento" autocomplete="off" max="<?php print date("Y-m-d"); ?>" value="<?php print  date("Y-m-d", strtotime($dados_usuario['dt_nascimento'])); ?>">
                <label for="data_nascimento">Data de Nascimento</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating mb-3">
                <select class="form-select teste" id="sexo" aria-label="Sexo" name="sexo">
                    <option value="m" <?= $dados_usuario['sexo'] == "m" ? "selected" : "" ?>>Masculino</option>
                    <option value="f" <?= $dados_usuario['sexo'] == "f" ? "selected" : "" ?>>Feminino</option>
                </select>
                <label for="sexo">Sexo</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating mb-3">
                <select class="form-select teste" id="status" aria-label="Status" name="status">
                    <option value="a" <?= $dados_usuario['status'] == "a" ? "selected" : "" ?>>Ativo(a)</option>
                    <option value="d" <?= $dados_usuario['status'] == "d" ? "selected" : "" ?>>Desligado(a)</option>
                    <option value="f" <?= $dados_usuario['status'] == "f" ? "selected" : "" ?>>Afastado(a)</option>
                    <option value="c" <?= $dados_usuario['status'] == "c" ? "selected" : "" ?>>Convidado(a)</option>
                </select>
                <label for="status">Status</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating mb-3">
                <select class="form-select teste" id="tipo_pagamento" aria-label="Tipo de Pagamento" name="tipo_pagamento">
                    <option value="a" <?= $dados_usuario['tipo_pagamento'] == "a" ? "selected" : "" ?>>Anual</option>
                    <option value="m" <?= $dados_usuario['tipo_pagamento'] == "m" ? "selected" : "" ?>>Mensal</option>
                    <option value="i" <?= $dados_usuario['tipo_pagamento'] == "i" ? "selected" : "" ?>>Isento</option>
                </select>
                <label for="tipo_pagamento">Tipo de Pagamento</label>
            </div>
        </div>
		
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="senha" name="senha" placeholder="Nova Senha" autocomplete="off">
                                <label for="senha">Nova Senha</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="confirma_senha" name="confirma_senha" placeholder="Nova Senha" autocomplete="off">
                                <label for="confirma_senha">Nova Senha</label>
                            </div>
                        </div>
						<div class="col-md-4 d-flex justify-content-center align-items-center mb-3">
							<div class="form-check">
							  <input class="form-check-input" type="checkbox" value="s" id="troca_senha" name="troca_senha" <?= $trocar_senha ?>>
							  <label class="form-check-label" for="troca_senha">
								Alterar senha no próximo acesso.
							  </label>
							</div>						
						</div>	
	
        <div class="col-md-12 text-center">
            <button type="button" class="btn btn-primary" onclick="atualizarPessoa()" id="btn-cadastro">Atualizar Dados</button>
        </div>
    </div>
</form>

<script>
    $(".teste").on("input", function() {
        if ($(this).hasClass("is-invalid")) {
            $(this).removeClass("is-invalid");
        }
    });
</script>