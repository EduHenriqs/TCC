<?php

include "sqls.php";
include "conexao.php";


$result_relatorios = mysqli_query($conect, $query_relatorios);

while ($dados_relatorios = mysqli_fetch_array($result_relatorios)) { ?>
    <div class="col-md-12 mb-3">
        <div class="card border-0 shadow widget-flat">
            <div class="card-body">
                <div class="row d-flex align-items-center">
                    <div class="col">
                        <h6 class="card-title"><?= $dados_relatorios['titulo']; ?></h6>
                        <p class="card-text"><?= $dados_relatorios['descricao']; ?></p>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-info" data-id="<?= $dados_relatorios['id'] ?>"
                            data-param="<?= $dados_relatorios['parametros'] ?>" onclick="gerarRelatorio(this)"><i class="fa-solid fa-rotate"></i> Gerar Relatório</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>