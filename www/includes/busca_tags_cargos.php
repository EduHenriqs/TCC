<?php

include "sqls.php";
include "conexao.php";

$result_cargos = mysqli_query($conect, $query_cargos_multiosuario);

while ($dados_cargos = mysqli_fetch_array($result_cargos)) {

    $cargo_upper = strtoupper($dados_cargos['cargo']);
    $cargo_uc_first = ucfirst(strtolower($dados_cargos['cargo']));
?>
    <div class="col-md-6">
        <div class="card mb-3 border border-0 shadow">
            <div class="card-body">
                <h6><?= $cargo_uc_first ?></h6>
                <button type="button" class="btn btn-primary m-1" onclick="inserirTag('{{<?= $cargo_upper ?>_NOME}}')">Nome <?= $cargo_uc_first ?></button>
                <button type="button" class="btn btn-primary m-1" onclick="inserirTag('{{<?= $cargo_upper ?>_EMAIL}}')">Email <?= $cargo_uc_first ?></button>
                <button type="button" class="btn btn-primary m-1" onclick="inserirTag('{{<?= $cargo_upper ?>_DT_NASCIMENTO}}')">Data de Nascimento <?= $cargo_uc_first ?></button>
            </div>
        </div>
    </div>
<?php } ?>