<?php include("includes/cabecalho.php"); ?>

<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Protocolos</h3>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-12">
        <div class="card border-0 shadow">

            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-cadastro" data-bs-toggle="tab" data-bs-target="#tab-cadastro-pane" type="button" role="tab" aria-controls="tab-cadastro-pane" aria-selected="true">Protocolos</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="datas-tab" data-bs-toggle="tab" data-bs-target="#datas-tab-pane" type="button" role="tab" aria-controls="datas-tab-pane" aria-selected="false">Datas Comemorativas</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pilulas-tab" data-bs-toggle="tab" data-bs-target="#pilulas-tab-pane" type="button" role="tab" aria-controls="pilulas-tab-pane" aria-selected="false">Pilulas Rotárias</button>
                </li>
            </ul>
            <div class="card-body">
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab-cadastro-pane" role="tabpanel" aria-labelledby="tab-cadastro" tabindex="0">

                        <div class="row">
                            <div class="col-md-12 text-start mb-3 d-grid d-md-block">
                                <button type="button" class="btn btn-primary" onclick="inicioCadastrarProtocolo();"><i class="fa-solid fa-plus"></i> Cadastrar Protocolo</button>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table id="dados_protocolo" class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Titulo</th>
                                                <th>Conteudo</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="datas-tab-pane" role="tabpanel" aria-labelledby="datas-tab" tabindex="0">
                        <div class="row">
                            <div class="col-md-12 text-start mb-3 d-grid d-md-block">
                                <button type="button" class="btn btn-primary" onclick="cadastrarData();"><i class="fa-solid fa-plus"></i> Cadastrar Data</button>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table id="dados_datas" class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Dia</th>
                                                <th>Mês</th>
                                                <th>Descrição</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pilulas-tab-pane" role="tabpanel" aria-labelledby="pilulas-tab" tabindex="0">
                        <div class="row">
                            <div class="col-md-12 text-start mb-3 d-grid d-md-block">
                                <button type="button" class="btn btn-primary" onclick="cadastrarPilula();"><i class="fa-solid fa-plus"></i> Cadastrar Pilulas Rortárias</button>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table id="dados_pilulas" class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Título</th>
                                                <th>Semana</th>
                                                <th>Descrição</th>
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
    </div>
</div>

<div class="modal fade" id="meuModalSm" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meuModalLabel">Dados Protocolos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body" id="conteudoModalSm">
                Carregando...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="meuModalXl" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meuModalLabel">Dados Protocolos</h5>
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