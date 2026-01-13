<?php

session_name('sistema');
session_start();

if ($_SESSION['usuario_id'] == "") {
    header("Location: index");
}
if (time() > $_SESSION['expira_em']) {
    session_unset();
    session_destroy();
    header("Location: login.php?expirado=Sessão+expirada");
    exit();
}
$_SESSION['expira_em'] = time() + (4 * 60 * 60);