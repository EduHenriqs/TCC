<?php include("includes/cabecalho.php"); ?>


<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Cadastro de Reunião</h3>
    </div>
</div>


<div class="row mb-5">
    <div class="col-md-12">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-secondary mb-3" onclick="window.location.href='reunioes.php'"><i class="fa-solid fa-chevron-left"></i></button>
                    </div>
                </div>
                <form name="form_reuniao" id="form_reuniao" method="post">
                    <div class="row">
                        <div class="col-md-1">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="numero_reuniao" name="numero_reuniao" placeholder="Tema/Título">
                                <label for="numero_reuniao">N° Reunião</label>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="tema_reuniao" name="tema_reuniao" placeholder="Tema/Título">
                                <label for="tema_reuniao">Tema/Título</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="data_reuniao" name="data_reuniao" placeholder="Data">
                                <label for="tema_reuniao">Data</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control hora" id="horario_reuniao" name="horario_reuniao" placeholder="Horário">
                                <label for="horario_reuniao">Horário</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="local_reuniao" name="local_reuniao" placeholder="Local">
                                <label for="local_reuniao">Local</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="periodicidade_reuniao" name="periodicidade_reuniao" aria-label="Periodicidade">
                                    <option value="" selected>Selecione</option>
                                    <option value="s">Semanal</option>
                                    <option value="m">Mensal</option>
                                    <option value="t">Trimestral</option>
                                </select>
                                <label for="periodicidade_reuniao">Periodicidade</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="ano_reuniao" name="ano_reuniao">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Pauta/Observações</label>
                            <textarea name="pauta_reuniao" id="pauta_reuniao" class="editor"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Modelo de Documento</label>
                            <select class="form-select" id="modelo_documento" name="modelo_documento" onchange="mudaModeloAta(this.value)">
                                <option></option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Ata</label>
                            <textarea name="ata_reuniao" id="ata_reuniao" class="editor"></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5>Lista de Presença</h5>
                                    <div class="table-responsive">
                                        <table id="presentes_reuniao" class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Associado</th>
                                                    <th>Status</th>
                                                    <th>Presente</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 text-start mb-3 d-grid d-md-block">
                            <button type="button" class="btn btn-primary" onclick="cadastraReuniao()" id="btn-cadastro">Cadastrar</button>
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

        montarCkeditorPauta();
        montarCkeditorAta();

    });
</script>