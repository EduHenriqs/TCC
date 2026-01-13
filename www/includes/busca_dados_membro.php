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
        $classe = "secondary";
        break;
    case "Convidado":
        $classe = "info";
        break;
    default:
        $classe = "light";
        break;
}
$cargos = explode(";", $dados_usuario['cargos']);

?>

<div class="row">
    <div class="col-md-12 text-center mb-3">
        <h4 class="mb-1"><?php print $dados_usuario['nome']; ?></h4>
        <span class="badge text-bg-<?php print $classe; ?>"><?php print $dados_usuario['status_membro']; ?></span>
    </div>

    <div class="col-md-6 mb-3">
        <div class="form-floating">
            <input type="text" class="form-control" disabled value="<?php print $dados_usuario['email']; ?>">
            <label for="floatingInput">E-mail</label>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="form-floating">
            <input type="text" class="form-control" disabled value="<?php print $dados_usuario['sexo']; ?>">
            <label for="floatingInput">Sexo</label>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="form-floating">
            <input type="date" class="form-control" disabled value="<?php print $dados_usuario['dt_nascimento']; ?>">
            <label for="floatingInput">Data de Nascimento</label>
        </div>
    </div>
    <?php if (isset($cargos) && $cargos[0] != "") { ?>

        <h4 class="mb-3">Cargos</h4>

        <?php foreach ($cargos as $key) {

            $result_cargos = mysqli_execute_query($conect, $query_cargo_pessoa, [$key, $id_membro]);
            $dados_cargo = mysqli_fetch_assoc($result_cargos);

        ?>

            <div class="col-md-12 mb-3">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <h5 class="card-title text-primary"><?php print ucfirst($dados_cargo['cargo']); ?></h5>
                    </div>
                </div>
            </div>


    <?php
        };
    }
    ?>

</div>