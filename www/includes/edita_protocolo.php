<?php

include "conexao.php";
include "sqls.php";

$id_protocolo = $_GET['id'] ?? null;
$result_protocolo = mysqli_execute_query($conect, $query_protocolo, [$id_protocolo]);
$dados_protocolo = mysqli_fetch_array($result_protocolo);
?>

<form name="form_protocolo" id="form_protocolo" method="post">
    <input type="hidden" id="id_protocolo" name="id_protocolo" value="<?php print $dados_protocolo['id']; ?>">
    <div class="row">
        <div class="col-md-8">
            <div class="form-floating mb-3">
                <input type="text" class="form-control teste" id="titulo" name="titulo" placeholder="Título do documento" autocomplete="off" value="<?php print $dados_protocolo['titulo']; ?>">
                <label for="documento">Título do documento</label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-floating mb-3">
                <input type="date" class="form-control teste" id="data_evento" name="data_evento" placeholder="Data do evento" autocomplete="off" value="<?php print $dados_protocolo['data_evento']; ?>">
                <label for="data_evento">Data do evento</label>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <textarea name="editor" id="editor" class="editor"><?php print $dados_protocolo['conteudo']; ?></textarea>
        </div>
        <div class="col-md-12 text-center">
            <button type="button" class="btn btn-primary" onclick="atualizaProtocolo()" id="btn-cadastro">Atualizar</button>
        </div>
    </div>
</form>


<script>
    $(".teste").on("input", function() {
        if ($(this).hasClass("is-invalid")) {
            $(this).removeClass("is-invalid");
        }
    });
    $(document).ready(function() {
        montarCkeditor();
    });
</script>