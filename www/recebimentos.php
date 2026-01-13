<?php
include("includes/cabecalho.php");

$mes = date('m');

$result_total = mysqli_execute_query($conect, $query_mensalidade_status, ['p', 'a', 'i', 'e', $mes]);
$dados_total = mysqli_fetch_assoc($result_total);
$total = $dados_total['total'] ?? 0;

$result_total_recebido = mysqli_execute_query($conect, $query_mensalidade_status, ['p', 'i', '', '', $mes]);
$dados_total_recebido = mysqli_fetch_assoc($result_total_recebido);
$total_recebido = $dados_total_recebido['total'] ?? 0;

$result_total_pendente = mysqli_execute_query($conect, $query_mensalidade_status, ['a', 'e', '', '', $mes]);
$dados_total_pendente = mysqli_fetch_assoc($result_total_pendente);
$total_pendente = $dados_total_pendente['total'] ?? 0;

?>

<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Recebimentos</h3>
    </div>
</div>
<div class="row">
    <div class="col-sm-4 mb-3">
        <div class="card border-0 shadow widget-flat ">
            <div class="card-body">
                <div class="row d-flex align-items-center">
                    <div class="col">
                        <p class="card-text">Total a Receber no Mês</p>
                        <h3 class="card-title text-primary">R$ <?php print number_format($total, 2, ',', '.'); ?></h3>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-money-bill fa-2x"></i>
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
                        <p class="card-text">Recebido do Mês</p>
                        <h3 class="card-title text-success">R$ <?php print number_format($total_recebido, 2, ',', '.'); ?></h3>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-money-bill-trend-up fa-2x"></i>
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
                        <p class="card-text">Pendente do Mês</p>
                        <h3 class="card-title text-danger">R$ <?php print number_format($total_pendente, 2, ',', '.'); ?></h3>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-sack-xmark fa-2x"></i>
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
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <select class="form-select" id="ano_recebimento" name="ano_recebimento">
                                <option></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <select class="form-select select-2" aria-label="Default select example" id="status_mensalidade" name="status_mensalidade">
                            <option></option>
                            <option value="t">Todos</option>
                            <option value="p">Pagos</option>
                            <option value="e">Análise</option>
                            <option value="a">Em Aberto</option>
                            <option value="i">Isentas</option>
                            <option value="r">Recusadas</option>
                        </select>
                    </div>
                    <div class="col-md-12 text-start mb-3 d-grid d-md-block">
                        <button type="button" class="btn btn-primary" onclick="cadastrarMensalidade();"><i class="fa-solid fa-plus"></i> Nova Mensalidade</button>
                    </div>                    
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="recebimento_mensalidades" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-start">N° Pagamento</th>
                                        <th class="text-start">Pessoa</th>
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