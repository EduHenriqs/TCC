<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="light">

<head>
    <link rel="icon" type="image/png" href="images/icone.png">
    <link rel="shortcut icon" href="images/icone.ico">    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rotaract</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/fontawesome-all.min.css">
    <link rel="stylesheet" href="font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/sweetalert2.min.css">
</head>

<body>
    <section class="vh-100 bg-body-tertiary">
        <div class="position-fixed top-0 end-0 p-3 z-3">
            <i class="fs-4 bi bi-brightness-high-fill cursor-pointer me-3 text-secondary-emphasis" id="icone-tema" onclick="mudaTema();"></i>
        </div>
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                    <div class="card border-0 shadow" style="border-radius: 1rem;">
                        <div class="card-body pe-5 ps-5 text-center">
                            <form action="includes/validar.php" name="login" id="login" method="POST">
                                <div class="mb-md-5 mt-md-4">
                                    <img src="images/cranberry_simplificado.png" alt="Logo Rotaract" class="img-fluid pb-3 w-75">
                                    <h2 class="fw-bold mb-1 text-uppercase">Login</h2>
                                    <p class="mb-5">Entre com o seu Usuário e Senha</p>

                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control" id="usuario" placeholder="name@example.com" name="usuario">
                                        <label for="usuario">Usuário</label>
                                    </div>
                                    <div class="input-group">
                                        <div class="form-floating">
                                            <input type="password" class="form-control" id="senha" placeholder="Senha" name="senha" value="">
                                            <label for="senha">Senha</label>
                                        </div>
                                        <span class="input-group-text"><i class="fa fa-eye" id="eye-icon" onclick="showPass()" style="cursor: pointer"></i></span>
                                    </div>
                                    

                                    <button type="button" class="btn btn-primary btn-lg px-5 mt-3" id="btn-enviar" onclick="validar();">Acessar</button>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>

<script src="js/scripts.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/sweetalert2.all.min.js"></script>

<script>
    $('#senha').keydown(function(event) {
        if (event.keyCode === 13) {
            event.preventDefault();
            $('#btn-enviar').click();
        }
    })

    <?php if ($_GET['msg'] != "") {

        $msg = urldecode($_GET['msg']); ?>
        Swal.fire('', '<?php print $msg ?>', "warning");

    <?php } ?>
</script>