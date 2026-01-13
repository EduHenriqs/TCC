<?php

include "conexao.php";
include "sqls.php";

$id_cargo = $_GET['id'] ?? null;

$result_cargo = mysqli_execute_query($conect, $query_cargo, [$id_cargo]);
$dados_cargo = mysqli_fetch_assoc($result_cargo);


?>
<form name="edita_cargo" id="edita_cargo">
    <input type="hidden" name="id_cargo" id="id_cargo" value="<?php print $id_cargo; ?>">
    <div class="row">
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <input type="text" class="form-control teste" id="cargo" name="cargo" placeholder="Cargo" autocomplete="off" value="<?php print $dados_cargo['cargo'];?>">
                <label for="nome">Cargo</label>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <select class="form-select teste" id="ativo" aria-label="Ativo" name="ativo">
                    <option value="" selected>Selecione</option>
                    <option value="s" <?= $dados_cargo['ativo'] == "s" ? "selected" : "" ?>>Sim</option>
                    <option value="n" <?= $dados_cargo['ativo'] == "n" ? "selected" : "" ?>>Não</option>
                </select>
                <label for="ativo">Ativo</label>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <select class="form-select teste" id="multiusuario" aria-label="Multiusuário" name="multiusuario">
                    <option value="" selected>Selecione</option>
                    <option value="s" <?= $dados_cargo['multiusuario'] == "s" ? "selected" : "" ?>>Sim</option>
                    <option value="n" <?= $dados_cargo['multiusuario'] == "n" ? "selected" : "" ?>>Não</option>
                </select>
                <label for="multiusuario">Multiusuário</label>
            </div>
        </div>
        <div class="col-md-12 text-center">
            <button type="button" class="btn btn-primary" onclick="atualizarCargo()" id="btn-cadastro">Atualizar Dados</button>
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