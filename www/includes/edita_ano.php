<?php

include "conexao.php";
include "sqls.php";

$id_ano = $_GET['id'] ?? null;

$result_ano = mysqli_execute_query($conect, $query_ano, [$id_ano]);
$dados_ano = mysqli_fetch_assoc($result_ano);


?>
<form name="edita_ano" id="edita_ano">
    <input type="hidden" name="id_ano" id="id_ano" value="<?php print $id_ano; ?>">
    <div class="row">
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <input type="text" class="form-control teste" id="ano" name="ano" placeholder="Ano" autocomplete="off" value="<?php print $dados_ano['ano']; ?>">
                <label for="ano">Título do Ano</label>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <input type="text" class="form-control teste" id="lema" name="lema" placeholder="Lema" autocomplete="off" value="<?php print $dados_ano['lema']; ?>">
                <label for="lema">Lema</label>
            </div>
        </div>
        <div class="col-md-12 mb-3">
            <div class="input-group mb-3">
                <span class="input-group-text">R$</span>
                <div class="form-floating">
                    <input type="text" class="form-control money" id="valor_mensalidade" placeholder="Username" name="valor_mensalidade" value="<?= $dados_ano['valor_mensalidade'] ?>">
                    <label for="valor_mensalidade">Valor Mensalidade</label>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <select class="form-select teste" id="ativo" aria-label="Ativo" name="ativo">
                    <option value="" selected>Selecione</option>
                    <option value="s" <?= $dados_ano['ativo'] == "s" ? "selected" : "" ?>>Sim</option>
                    <option value="n" <?= $dados_ano['ativo'] == "n" ? "selected" : "" ?>>Não</option>
                </select>
                <label for="ativo">Ativo</label>
            </div>
        </div>
        <div class="col-md-12 mb-3">
            <div class="input-group mb-3">
                <div class="form-floating">
                    <input type="text" class="form-control teste" id="calendario" name="calendario" placeholder="ID Calendário" autocomplete="off" value="<?= $dados_ano['calendario_ano'] ?>">
                    <label for="nome">ID Calendário</label>
                </div>
                <span class="input-group-text" data-bs-toggle="tooltip" title="Como encontrar o ID do Calendário">
                    <a href="documentos/buscando_calendario.mp4" target="_blank">
                        <i class="fa-regular fa-circle-question"></i>
                    </a>
                </span>
            </div>
        </div>
        <div class="col-md-12 text-center">
            <button type="button" class="btn btn-primary" onclick="atualizarAno()" id="btn-cadastro">Atualizar Dados</button>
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