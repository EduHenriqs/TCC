<?php
include("includes/cabecalho.php");

?>

<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Pagamentos</h3>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-12">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" id="ano_mensalidade" name="ano_mensalidade">
                                <option></option>
                            </select>

                        </div>
                        <input type="hidden" name="membro_mensalidade" id="membro_mensalidade" value="<?= $_SESSION['usuario_id'];?>">
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="pagamento_mensalidade" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-start">N° Pagamento</th>
                                        <th class="text-start">Mês</th>
                                        <th class="text-start">Data de Pagamento</th>
                                        <th class="text-start">Valor</th>
                                        <th class="text-start">Status</th>
                                        <th class="text-start">Ações</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="meuModalXl" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meuModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body" id="conteudoModalXl">
                Carregando...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<?php include("includes/rodape.php"); ?>