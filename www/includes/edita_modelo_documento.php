<?php

include "conexao.php";
include "sqls.php";

$id_modelo = $_GET['id'] ?? null;
$result_modelo = mysqli_execute_query($conect, $query_modelo_documento, [$id_modelo]);
$dados_modelo = mysqli_fetch_array($result_modelo);
?>

<form name="form_modelo_documento" id="form_modelo_documento" method="post">
    <input type="hidden" id="id_modelo" name="id_modelo" value="<?php print $dados_modelo['id']; ?>">
    <div class="row">
        <div class="col-md-6">
            <div class="form-floating mb-3">
                <input type="text" class="form-control teste" id="documento" name="documento" placeholder="Título do documento" autocomplete="off" value="<?php print $dados_modelo['documento']; ?>">
                <label for="documento">Título do documento</label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-floating mb-3">
                <select class="form-select teste" id="ativo" aria-label="Ativo" name="ativo">
                    <option value="s" <?= $dados_modelo['ativo'] == "s" ? "selected" : "" ?>>Sim</option>
                    <option value="n" <?= $dados_modelo['ativo'] == "n" ? "selected" : "" ?>>Não</option>
                </select>
                <label for="ativo">Ativo</label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-floating mb-3">
                <select class="form-select teste" id="tipo" aria-label="Tipo de Documento" name="tipo">
                    <option value="a" <?= $dados_modelo['tipo'] == "a" ? "selected" : "" ?>>Ata</option>
                    <option value="p" <?= $dados_modelo['tipo'] == "p" ? "selected" : "" ?>>Protocolo</option>
                    <option value="p" <?= $dados_modelo['tipo'] == "m" ? "selected" : "" ?>>Recibo de Mensalidade</option>
                    <option value="o" <?= $dados_modelo['tipo'] == "o" ? "selected" : "" ?>>Outros</option>
                </select>
                <label for="tipo">Tipo de documento</label>
            </div>
        </div>
        <div class="col-md-12 mb-3">
            <div class="accordion" id="accordionExample">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Tags Disponíveis
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="row" id="tags_cargos">
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card border border-0 shadow">
                                        <div class="card-body">
                                            <h6>Gerais</h6>
                                            <button type="button" class="btn btn-primary m-1" onclick="inserirTag('{{PILULA}}')">Pílula Rotária</button>
                                            <button type="button" class="btn btn-primary m-1" onclick="inserirTag('{{DATAS_COMEMORATIVAS}}')">Datas Comemorativas da Semana</button>
                                            <button type="button" class="btn btn-primary m-1" onclick="inserirTag('{{ANO_ROTARIO}}')">Ano Rotário Atual</button>
                                            <button type="button" class="btn btn-primary m-1" onclick="inserirTag('{{REUNIAO_ATUAL}}')">Número da Atual Reunião</button>
                                            <button type="button" class="btn btn-primary m-1" onclick="inserirTag('{{PROXIMA_REUNIAO}}')">Número da Próxima Reunião</button>
                                        </div>
                                    </div>
                                </div>

                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12 mb-3">
            <textarea name="editor" id="editor" class="editor"><?php print $dados_modelo['conteudo']; ?></textarea>
        </div>
        <div class="col-md-12 mb-3">
            <div class="border border-dashed border-2 border-primary rounded bg-primary-subtle text-primary-emphasis p-4 h-100 d-flex align-items-center justify-content-center position-relative text-center">
                <input type="file" id="arquivo" name="arquivo" accept=".pdf, .docx, .doc" onchange="mostrarArquivo(this)" class="position-absolute top-0 left-0 w-100 h-100 opacity-0 cursor-pointer">
                <div>
                    <i class="fa-solid fa-upload fs-1 mb-1"></i>
                    <p class="mb-1">Clique ou arraste um arquivo para fazer o upload</p>
                </div>
            </div>
        </div>
        <div class="col-md-12" id="arquivo-preview"></div>
        <div class="col-md-12">
            <a href="<?php print $dados_modelo['folha_modelo']; ?>" target="_blank" class="link-offset-2 link-underline link-underline-opacity-0">
                <div class="alert alert-info" role="alert">
                    <i class="fa fa-file"></i> Documento Atual
                </div>
            </a>
        </div>
        <div class="col-md-12 text-center">
            <button type="button" class="btn btn-primary" onclick="atualizaModeloDocumento()" id="btn-cadastro">Atualizar</button>
        </div>
    </div>
</form>


<script>
    $(".teste").on("input", function() {
        if ($(this).hasClass("is-invalid")) {
            $(this).removeClass("is-invalid");
        }
    });
    $(document).ready(function() {
        montarCkeditor();
        buscaTagsCargos()
    });
</script>