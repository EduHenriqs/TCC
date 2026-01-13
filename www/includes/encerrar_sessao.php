<?php
session_name('sistema');
session_start();

session_unset();
session_destroy();

$msg = urlencode("Sessão Encerrada");

header("Location: ../index.php?msg=$msg");
exit();