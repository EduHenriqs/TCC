<?php

include "conexao.php";
include "sqls.php";

extract($_GET);
$result_pagamento = mysqli_execute_query($conect, $query_mensalidade_validar, [$id]);
$dados_pagamento = mysqli_fetch_array($result_pagamento);


?>
<div class="container">
    <div class="row">
        <div class="col-md-12 text-center">
            <h3><?= $dados_pagamento['nome'] ?></h3>
        </div>
        <div class="col-md-12 text-center mb-3">
            <h6>Dados da Mensalidade</h6>
        </div>
        <div class="col-sm-6 mb-3">
            <div class="card border-0 shadow widget-flat ">
                <div class="card-body">
                    <div class="row d-flex align-items-center">
                        <div class="col">
                            <p class="card-text">Valor à Pagar</p>
                            <h5 class="card-title text-primary">R$ <?= number_format($dados_pagamento['valor'], 2, ',', '.'); ?></h5>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-money-bill fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 mb-3">
            <div class="card border-0 shadow widget-flat ">
                <div class="card-body">
                    <div class="row d-flex align-items-center">
                        <div class="col">
                            <p class="card-text">Mês de Referência</p>
                            <h5 class="card-title text-primary"> <?= $dados_pagamento['mes_referencia']; ?></h5>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-calendar-week fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 mb-3">
            <div class="card border-0 shadow widget-flat ">
                <div class="card-body">
                    <div class="row d-flex align-items-center">
                        <div class="col">
                            <p class="card-text">Ano</p>
                            <h5 class="card-title text-primary"> <?= $dados_pagamento['ano']; ?></h5>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-calendar fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 mb-3">
            <div class="card border-0 shadow widget-flat">
                <div class="card-body">
                    <div class="row d-flex align-items-center">
                        <div class="col">
                            <p class="card-text">Data do Pagamento</p>
                            <h5 class="card-title text-primary"><?= $dados_pagamento['data_pagamento']; ?></h5>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-calendar-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12 text-center mb-2 mt-3">
            <h6>Comprovante de Pagamento</h6>
        </div>
        <div class="col-md-12">
            <object data="<?= $dados_pagamento['comprovante'] ?>" width="100%" height="600px">
                <p>Seu navegador não suporta visualização de PDF. <a href="uploads/documento.pdf">Clique aqui para baixar</a>.</p>
            </object>
        </div>
        <div class="col-md-12 mt-2 mb-2 d-none" id="div-observacao">
            <div class="form-floating">
                <textarea class="form-control" placeholder="Observações" id="observacao" name="observacao" style="height: 100px"></textarea>
                <label for="observacao">Justificativa da recusa</label>
            </div>
        </div>        
        <div class="col-md-12">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" type="button" id="btn-aceitar" onclick="aprovarPagamento('<?= $id ?>')">Aceitar <i class="fa-solid fa-thumbs-up"></i></button>
                <button class="btn btn-danger" type="button" id="btn-recusar" onclick="recusarPagamento('<?= $id ?>')">Recusar <i class="fa-solid fa-thumbs-down"></i></button>
            </div>
        </div>
    </div>
</div>