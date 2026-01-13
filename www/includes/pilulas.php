<?php

include "conexao.php";
include "sqls.php";
error_reporting(0);
ini_set('display_errors', 0);
$id_pilula = $_GET['id'] ?? null;

if ($_GET['acao'] == 'cadastrar'){
    $acao = "cadastro";
}

if ($_GET['acao'] == 'editar'){
    $acao = "atualizar";
}

if ($id_pilula != null) {
    $result_pilula = mysqli_execute_query($conect, $query_pilula, [$id_pilula]);
    $dados_pilula = mysqli_fetch_assoc($result_pilula);
}

?>
<form name="dados_pilula" id="dados_pilula">
    <input type="hidden" name="id_pilula" id="id_pilula" value="<?php print $id_pilula; ?>">
    <input type="hidden" name="acao" id="acao" value="<?php print $acao; ?>">
    <div class="row">
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <input type="text" class="form-control teste" id="titulo" name="titulo" placeholder="Titulo" autocomplete="off" value="<?php print $dados_pilula['titulo']; ?>">
                <label for="titulo">Titulo</label>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <input type="text" class="form-control teste" id="semana" name="semana" placeholder="Semana" autocomplete="off" value="<?php print $dados_pilula['semana']; ?>">
                <label for="semana">Semana</label>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-floating mb-3">
                <textarea class="form-control teste" id="descricao" name="descricao" placeholder="Descrição" autocomplete="off" style="height: 20em;"><?php print $dados_pilula['descricao']; ?></textarea>
                <label for="descricao">Descrição</label>
            </div>
        </div>
        <div class="col-md-12 text-center">
            <button type="button" class="btn btn-primary" onclick="acaoPilula()" id="btn-cadastro"><?php print ucfirst($_GET['acao']); ?> Pilula</button>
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