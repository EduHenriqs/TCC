<?php
include("includes/cabecalho.php");


$result_total = mysqli_execute_query($conect, $query_quantidade_status, ['a', 'd', 'f', 'c']);
$dados_total = mysqli_fetch_assoc($result_total);

$result_total_ativos = mysqli_execute_query($conect, $query_quantidade_status, ['a', '', '', '']);
$dados_total_ativos = mysqli_fetch_assoc($result_total_ativos);

$result_total_afastados = mysqli_execute_query($conect, $query_quantidade_status, ['d', 'f', '', '']);
$dados_total_afastados = mysqli_fetch_assoc($result_total_afastados);

?>

<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Membros</h3>
    </div>
</div>

<div class="row">
    <div class="col-sm-4 mb-3">
        <div class="card border-0 shadow widget-flat ">
            <div class="card-body">
                <div class="row d-flex align-items-center">
                    <div class="col">
                        <p class="card-text">Associados</p>
                        <h3 class="card-title text-primary"><?php print $dados_total['total']; ?></h3>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4 mb-3">
        <div class="card border-0 shadow widget-flat">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <p class="card-text">Associados Ativos</p>
                        <h3 class="card-title text-success"><?php print $dados_total_ativos['total']; ?></h3>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-user-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4 mb-3">
        <div class="card border-0 shadow widget-flat">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <p class="card-text">Associados Afastados/Desligados</p>
                        <h3 class="card-title text-danger"><?php print $dados_total_afastados['total']; ?></h3>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-user-lock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-12">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 text-start mb-3 d-grid d-md-block">
                        <button type="button" class="btn btn-primary" onclick="cadastrarMembro();"><i class="fa-solid fa-user-plus"></i> Cadastrar Membro</button>
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="membros" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nome</th>
                                        <th>E-mail</th>
                                        <th>Status</th>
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
                <h5 class="modal-title" id="meuModalLabel">Informações</h5>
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

<div class="modal fade" id="meuModalSm" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meuModalLabel">Cargos</h5>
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

<?php include("includes/rodape.php"); ?>