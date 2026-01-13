<?php include("includes/cabecalho.php"); ?>


<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Cadastro de Protocolo</h3>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-12">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-secondary mb-3" onclick="window.location.href='protocolos.php'"><i class="fa-solid fa-chevron-left"></i></button>
                    </div>
                </div>
                <form name="protocolo" id="protocolo" method="post">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control teste" id="titulo" name="titulo" placeholder="Título do Documento" autocomplete="off">
                                <label for="titulo">Título do Documento</label>
                            </div>                            
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="modelo_documento" name="modelo_documento" onchange="mudaModelo(this.value)">
                                    <option></option>
                                </select>

                            </div>
                        </div>                            
                       
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="select-pilula" name="pilula" >
                                    <option></option>
                                </select>

                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control teste" id="data_evento" name="data_evento" placeholder="Data do Evento" autocomplete="off">
                                <label for="data_evento">Data do Evento</label>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <textarea name="editor" id="editor" class="editor"></textarea>
                        </div>
                        <div class="col-md-12 text-start d-grid d-md-block">
                            <button type="button" class="btn btn-primary" onclick="cadastraProtocolo()" id="btn-cadastro">Cadastrar</button>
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
    });
</script>