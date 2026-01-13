<?php
include("sessao.php");
include("conexao.php");
include("sqls.php");


$nome = explode(" ", $_SESSION['usuario_nome']);
$pagina = explode("/", $_SERVER['REQUEST_URI']);
$pagina = end($pagina);

include("verifica_acesso.php");
?>


<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="light">

<head>

    <script>
        (function() {
            const savedTheme = localStorage.getItem("theme") || "light";
            document.documentElement.setAttribute("data-bs-theme", savedTheme);
        })();
    </script>

    <meta charset="iso-8859-1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/icone.png">
    <link rel="shortcut icon" href="images/icone.ico">
    <title>ConnectRC</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/fontawesome-all.min.css">
    <link rel="stylesheet" href="css/sweetalert2.min.css">
    <link rel="stylesheet" href="font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/datatables.min.css">
    <link rel="stylesheet" href="css/select2.min.css">
    <link rel="stylesheet" href="css/select2-bootstrap-5-theme.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<header>
    <nav id="main-navbar" class="navbar navbar-expand-lg fixed-top bg-body-secondary">
        <div class="container-fluid">

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <ul class="navbar-nav ms-auto d-flex align-items-center flex-row">
                <li class="nav-item dropdown ">
                    <i class="fs-4 bi bi-brightness-high-fill cursor-pointer me-3 text-secondary-emphasis" id="icone-tema" onclick="mudaTema();"></i>
                </li>
                <li class="nav-item dropdown">
                    <a class="dropdown-toggle text-secondary-emphasis" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none;">
                        <i class="fa fa-user fs-4"></i> <?php print $nome[0]; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                        <li>
                            <a class="dropdown-item" href="includes/encerrar_sessao.php">Sair</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <nav id="sidebarMenu" class="collapse d-lg-block sidebar bg-body-tertiary">
        <div class="position-sticky">
            <div class="list-group list-group-flush mx-3 mt-4 bg-body-tertiary">
                <div class="text-center mb-2">
                    <a class="navbar-brand" href="inicio.php">
                        <img src="images/cranberry_simplificado.png" height="75" alt="Rotaract Club Erechim Paiol Grande Logo">
                    </a>
                </div>
                <?php
                $result_permissoes = mysqli_execute_query($conect, $query_permissoes, [$_SESSION['usuario_id']]);
                $num_permissoes = mysqli_num_rows($result_permissoes);
                while ($dados_permissoes = mysqli_fetch_assoc($result_permissoes)) {

                    if ($pagina == $dados_permissoes['pagina_acesso']) {
                        $class = "active";
                    } else {
                        $class = "bg-transparent";
                    }

                ?>

                    <a href="<?php print $dados_permissoes['pagina_acesso']; ?>" class="list-group-item list-group-item-action py-2 ripple <?php print $class; ?>">
                        <i class="<?php print $dados_permissoes['icone']; ?> fa-fw me-3"></i>
                        <span><?php print $dados_permissoes['nome_pagina']; ?></span>
                    </a>

                <?php } ?>
            </div>
        </div>
    </nav>
</header>

<body class="bg-dark-subtle" data-bs-spy="scroll" data-bs-target="#list-example" data-bs-smooth-scroll="true" tabindex="0">
    <main style="margin-top: 50px;">
        <div class="container-fluid">

<?php

            if (!$libera_acesso and $pagina != "inicio.php") {
                include "acesso_negado.php";
                include "rodape.php";
                exit();
            }

            ?>