<?php
include "conexao.php";
include "sqls.php";

$id_pagamento = $_GET['id'] ?? null;

?>

<form name="form_cadastrar_pagamento" id="form_cadastrar_pagamento">
    <input type="hidden" name="id_pagamento" id="id_pagamento" value="<?php print $id_pagamento; ?>">
    <div class="col-md-12">
        <div class="form-floating mb-3">
            <input type="date" class="form-control" id="data_pagamento" name="data_pagamento" placeholder="Data do Pagamento">
            <label for="data_pagamento">Data do Pagamento</label>
        </div>
    </div>
    <div class="col-md-12 mb-3">
        <div class="border border-dashed border-2 border-primary rounded bg-primary-subtle text-primary-emphasis p-4 h-100 d-flex align-items-center justify-content-center position-relative text-center">
            <input type="file" id="arquivo" name="arquivo" accept=".pdf, .png, .jpg, .jpeg" onchange="mostrarArquivo(this)" class="position-absolute top-0 left-0 w-100 h-100 opacity-0 cursor-pointer">
            <div>
                <i class="fa-solid fa-upload fs-1 mb-1"></i>
                <p class="mb-1">Clique ou arraste um arquivo para fazer o upload</p>
            </div>
        </div>
    </div>
    <div class="col-md-12" id="arquivo-preview"></div>
    <div class="col-md-12 text-center">
        <button type="button" class="btn btn-primary" onclick="enviarPagamento()" id="btn-cadastro">Enviar Pagamento</button>
    </div>
</form>