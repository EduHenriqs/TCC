<?php 

include "includes/conexao.php";
include "includes/sqls.php";

$pessoa = base64_decode($_GET['1']);

$result_pessoa = mysqli_execute_query($conect, $query_dados_membro, [$pessoa]);
$dados_pessoa = mysqli_fetch_array($result_pessoa);

if($dados_pessoa['id'] == ""){
	$msg = urlencode("Erro ao realizar a troca de senha.");
    header("Location: ../index.php?msg=" . $msg);
    exit();	
}

if(!password_verify("trocar_senha", $_GET['2'])){
	$msg = urlencode("Erro ao realizar a troca de senha.");
    header("Location: ../index.php?msg=" . $msg);
    exit();		
}

?>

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
                            <form id="resetar_senha" name="resetar_senha">
								<input type="hidden" name="id_membro" id="id_membro" value="<?= $pessoa ?>">
                                <div class="mb-md-5 mt-md-4">
                                    <img src="images/cranberry_simplificado.png" alt="Logo Rotaract" class="img-fluid pb-3 w-75">
                                    <h2 class="fw-bold mb-1 text-uppercase">Troca de Senha</h2>
                                    <p class="mb-5">Digite abaixo sua nova senha de acesso</p>

                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control" id="senha" placeholder="Senha" name="senha">
                                        <label for="senha">Senha</label>
                                    </div>
                                    <div class="input-group">
                                        <div class="form-floating">
                                            <input type="password" class="form-control" id="senha-confirma" placeholder="Confirmação de Senha" name="senha-confirma" value="">
                                            <label for="senha-confirma">Confirmação de Senha</label>
                                        </div>
                                    </div>
                                    

                                    <button type="button" class="btn btn-primary btn-lg px-5 mt-3" id="btn-enviar" onclick="trocarSenha();">Alterar</button>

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

<script src="js/jquery.min.js"></script>
<script src="js/sweetalert2.all.min.js"></script>
<script src="js/scripts.js"></script>

<script>
    $('#senha').keydown(function(event) {
        if (event.keyCode === 13) {
            event.preventDefault();
            $('#btn-enviar').click();
        }
    })
</script>