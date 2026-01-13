<?php

include "conexao.php";
include "sqls.php";

$id_cargo = $_GET['id'] ?? null;

?>
<form name="cargos" id="cargos">
    <input type="hidden" name="id_cargo" id="id_cargo" value="<?php print $id_cargo; ?>">
    <div class="col-md-12 mb-3">

        <div class="table-responsive card-body">
            <table class="table">
                <tbody>
                    <?php

                    $result_permissoes = mysqli_execute_query($conect, $query_permissoes_cargo, [$id_cargo]);
                    while ($dados_permissoes = mysqli_fetch_assoc($result_permissoes)) {
                        if($dados_permissoes['vinculado'] == 's'){
                            $ativo = "checked";
                        }else{
                            $ativo = "";
                        }
                    ?>
                        <tr>
                            <th><?php print ucfirst($dados_permissoes['nome_pagina']) ?></th>
                            <td class="text-end">
                                <div class="form-check form-switch d-flex justify-content-end">
                                    <input class="form-check-input teste" type="checkbox" role="switch" value="<?php print $dados_permissoes['id'] ?>" name="permissao" style="width:50px; height:25px;" onclick="atualizaPermissaoCargo($(this))" <?php print $ativo;?>>
                                </div>
                            </td>
                        </tr>

                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</form>

<script>
    $(".teste").on("input", function() {
        if ($(this).hasClass("is-invalid")) {
            $(this).removeClass("is-invalid");
        }
    });
</script>