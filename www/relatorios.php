<?php
include("includes/cabecalho.php");
?>

<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Relatórios</h3>
    </div>
</div>
<div class="row mb-5" id="relatorios">

</div>

<div class="modal fade" id="modalRelatorio" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Emitir Relatório</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="parametros-area"></div>
                <div id="resultado-area" class="mt-3"></div>
            </div>
            <div class="modal-footer">
                <button id="btnConfirmar" class="btn btn-success d-none">Gerar</button>
            </div>
        </div>
    </div>
</div>
<?php include("includes/rodape.php"); ?>

<script>
    $(document).ready(function() {

        buscaRelatorios()

    });
</script>