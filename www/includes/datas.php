<?php

include "conexao.php";
include "sqls.php";
error_reporting(0);
ini_set('display_errors', 0);
$id_data = $_GET['id'] ?? null;

if ($_GET['acao'] == 'cadastrar'){
    $acao = "cadastro";
}

if ($_GET['acao'] == 'editar'){
    $acao = "atualizar";
}

if ($id_data != null) {
    $result_data = mysqli_execute_query($conect, $query_data, [$id_data]);
    $dados_data = mysqli_fetch_assoc($result_data);
}

?>
<form name="dados_data" id="dados_data">
    <input type="hidden" name="id_data" id="id_data" value="<?php print $id_data; ?>">
    <input type="hidden" name="acao" id="acao" value="<?php print $acao; ?>">
    <div class="row">
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <input type="number" class="form-control teste" id="dia" name="dia" placeholder="dia" autocomplete="off" value="<?php print $dados_data['dia']; ?>" max="31" min="1">
                <label for="data">Dia</label>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <select class="form-select teste" id="mes" aria-label="Mês" name="mes">
                    <option value="" selected>Selecione</option>
                    <option value="1" <?= $dados_data['mes'] == "1" ? "selected" : "" ?>>Janeiro</option>
                    <option value="2" <?= $dados_data['mes'] == "2" ? "selected" : "" ?>>Fevereito</option>
                    <option value="3" <?= $dados_data['mes'] == "3" ? "selected" : "" ?>>Março</option>
                    <option value="4" <?= $dados_data['mes'] == "4" ? "selected" : "" ?>>Abril</option>
                    <option value="5" <?= $dados_data['mes'] == "5" ? "selected" : "" ?>>Maio</option>
                    <option value="6" <?= $dados_data['mes'] == "6" ? "selected" : "" ?>>Junho</option>
                    <option value="7" <?= $dados_data['mes'] == "7" ? "selected" : "" ?>>Julho</option>
                    <option value="8" <?= $dados_data['mes'] == "8" ? "selected" : "" ?>>Agosto</option>
                    <option value="9" <?= $dados_data['mes'] == "9" ? "selected" : "" ?>>Setembro</option>
                    <option value="10" <?= $dados_data['mes'] == "10" ? "selected" : "" ?>>Outubro</option>
                    <option value="11" <?= $dados_data['mes'] == "11" ? "selected" : "" ?>>Novembro</option>
                    <option value="12" <?= $dados_data['mes'] == "12" ? "selected" : "" ?>>Dezembro</option>
                </select>
                <label for="mes">Mês</label>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <input type="text" class="form-control teste" id="descricao" name="descricao" placeholder="Descrição" autocomplete="off" value="<?php print $dados_data['descricao']; ?>">
                <label for="descricao">Descrição</label>
            </div>
        </div>
        <div class="col-md-12 text-center">
            <button type="button" class="btn btn-primary" onclick="acaoData()" id="btn-cadastro"><?php print ucfirst($_GET['acao']); ?> Data</button>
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