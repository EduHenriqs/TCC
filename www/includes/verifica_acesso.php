<?php
$libera_acesso = false;
$recurso = '';


if (strpos($pagina, "cargo") !== false) {
    $recurso = "%cargo%";
} elseif (strpos($pagina, "protocolo") !== false) {
    $recurso = "%protocolo%";
} elseif (strpos($pagina, "ano") !== false) {
    $recurso = "%ano%";
} elseif (strpos($pagina, "membro") !== false) {
    $recurso = "%membro%";
} elseif (strpos($pagina, "documento") !== false) {
    $recurso = "%documento%";
}elseif (strpos($pagina, "reunioes") !== false) {
    $recurso = "%reunioes%";
} else {
    $recurso = $pagina;
}

$resultado_permissao_pessoa = mysqli_execute_query($conect, $query_permissao_pessoa, [$_SESSION['usuario_id'], $recurso]);

if (mysqli_num_rows($resultado_permissao_pessoa) > 0) {
    $libera_acesso = true;
} else {
    $libera_acesso = false;
}
