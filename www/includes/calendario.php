<?php

include "sqls.php";
include "conexao.php";

$result_calendario = mysqli_query($conect, $query_calendario);
$dados_calendario = mysqli_fetch_array($result_calendario);

if ($dados_calendario['calendario_ano'] != null) {
    $calendario = "https://calendar.google.com/calendar/embed?src=" . $dados_calendario['calendario_ano'] . "&ctz=America%2FSao_Paulo&wkst=2"
?>

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card border border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <h5>Calendário de Compromissos Rotaract Club Erechim Paiol Grande</h5>
                        </div>
                        <div class="ratio ratio-16x9">
                            <iframe src="<?= $calendario ?>" style="border: 0" width="800" height="600" frameborder="0" scrolling="no"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php } ?>