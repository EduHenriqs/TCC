<?php
include("includes/cabecalho.php");
?>

<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Reuniões</h3>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-12">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 text-start mb-3 d-grid d-md-block">
                        <button type="button" class="btn btn-primary" onclick="inicioCadastrarReuniao();"><i class="fa-solid fa-plus"></i> Cadastrar Reunião</button>
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="dados_reunioes" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Título</th>
                                        <th>Data</th>
                                        <th>Horário</th>
                                        <th>Local</th>
                                        <th>Periodicidade</th>
                                        <th>Ações</th>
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

<div class="modal fade" id="meuModal" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meuModalLabel">Ano Rotário</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body" id="conteudoModal">
                Carregando...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<?php include("includes/rodape.php"); ?>