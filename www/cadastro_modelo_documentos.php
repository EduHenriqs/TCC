<?php include("includes/cabecalho.php"); ?>


<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Cadastro de Modelo de Documento</h3>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-12">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-secondary mb-3" onclick="window.location.href='documentos.php'"><i class="fa-solid fa-chevron-left"></i></button>
                    </div>
                </div>
                <form name="form_modelo_documento" id="form_modelo_documento" method="post">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control teste" id="documento" name="documento" placeholder="Título do documento" autocomplete="off">
                                <label for="documento">Título do documento</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-floating mb-3">
                                <select class="form-select teste" id="ativo" aria-label="Ativo" name="ativo">
                                    <option value="s" selected>Sim</option>
                                    <option value="n">Não</option>
                                </select>
                                <label for="ativo">Ativo</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-floating mb-3">
                                <select class="form-select teste" id="tipo" aria-label="Tipo de Documento" name="tipo">
                                    <option value="a" selected>Ata</option>
                                    <option value="p">Protocolo</option>
                                    <option value="m">Recibo de Mensalidade</option>
                                    <option value="o">Outros</option>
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
                            <textarea name="editor" id="editor" class="editor"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h6>Modelo de Folha Timbrada</h6>
                                    <div class="border border-dashed border-2 border-primary rounded bg-primary-subtle text-primary-emphasis p-4 h-100 d-flex align-items-center justify-content-center position-relative text-center">
                                        <input type="file" id="arquivo" name="arquivo" accept=".pdf" onchange="mostrarArquivo(this)" class="position-absolute top-0 left-0 w-100 h-100 opacity-0 cursor-pointer">
                                        <div>
                                            <i class="fa-solid fa-upload fs-1 mb-1"></i>
                                            <p class="mb-1">Clique ou arraste um arquivo para fazer o upload</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12" id="arquivo-preview"></div>
                        <div class="col-md-12 text-start mb-3 d-grid d-md-block">
                            <button type="button" class="btn btn-primary" onclick="cadastraModeloDocumento()" id="btn-cadastro">Cadastrar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("includes/rodape.php"); ?>

<script>
    $(document).ready(function() {
        montarCkeditor();
        buscaTagsCargos()
    });
</script>