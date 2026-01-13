<?php

include "conexao.php";
include "sqls.php";

$id_membro = $_GET['id'] ?? null;

$result_usuario = mysqli_execute_query($conect, $query_dados_membro, [$id_membro]);
$dados_usuario = mysqli_fetch_assoc($result_usuario);

switch ($dados_usuario['status_membro']) {
    case "Ativo":
        $classe = "success";
        break;
    case "Desligado":
        $classe = "danger";
        break;
    case "Afastado":
        $classe = "warning";
        break;
    case "Convidado":
        $classe = "secondary";
        break;
    default:
        $classe = "light";
        break;
}
$cargos = explode(";", $dados_usuario['cargos']);

?>
<form name="cargos" id="cargos">
    <input type="hidden" name="pessoa_cargo_editar" id="pessoa_cargo_editar" value="<?php print $id_membro; ?>">
    <div class="col-md-12 mb-3">

        <div class="table-responsive card-body">
            <table class="table">
                <tbody>
                    <?php

                    $result_cargos = mysqli_execute_query($conect, $query_cargo_ativo_pessoa, [$id_membro]);
                    while ($dados_cargos = mysqli_fetch_assoc($result_cargos)) {
                        if ($dados_cargos['vinculado'] == 'S') {
                            $ativo = "checked";
                        } else {
                            $ativo = "";
                        }
                    ?>
                        <tr>
                            <th><?php print ucfirst($dados_cargos['cargo']) ?></th>
                            <td class="text-end">
                                <div class="form-check form-switch d-flex justify-content-end">
                                    <input class="form-check-input teste" type="checkbox" role="switch" value="<?php print $dados_cargos['id'] ?>" name="cargo" style="width:50px; height:25px;" onclick="atualizaCargoMembro($(this))" <?php print $ativo; ?>>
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