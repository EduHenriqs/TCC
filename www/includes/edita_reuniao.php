<?php

include "conexao.php";
include "sqls.php";

$id_reuniao = $_GET['id'] ?? null;
$result_reuniao = mysqli_execute_query($conect, $query_reuniao, [$id_reuniao]);
$dados_reuniao = mysqli_fetch_array($result_reuniao);

?>

<form name="form_reuniao" id="form_reuniao" method="post">
    <input type="hidden" id="id_reuniao" name="id_reuniao" value="<?php print $dados_reuniao['id']; ?>">
    <div class="row">
        <div class="col-md-1">
            <div class="form-floating mb-3">
                <input type="number" class="form-control" id="numero_reuniao" name="numero_reuniao" placeholder="Tema/Título" value="<?=$dados_reuniao['numero_reuniao']?>">
                <label for="numero_reuniao">N° Reunião</label>
            </div>
        </div>
        <div class="col-md-5">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="tema_reuniao" name="tema_reuniao" placeholder="Tema/Título" value="<?= $dados_reuniao['titulo'] ?>">
                <label for="tema_reuniao">Tema/Título</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating mb-3">
                <input type="date" class="form-control" id="data_reuniao" name="data_reuniao" placeholder="Data" value="<?= $dados_reuniao['data_reuniao'] ?>">
                <label for="tema_reuniao">Data</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating mb-3">
                <input type="text" class="form-control hora" id="horario_reuniao" name="horario_reuniao" placeholder="Horário" value="<?= $dados_reuniao['horario_reuniao'] ?>">
                <label for="horario_reuniao">Horário</label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="local_reuniao" name="local_reuniao" placeholder="Local" value="<?= $dados_reuniao['local'] ?>">
                <label for="local_reuniao">Local</label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-floating">
                <select class="form-select" id="periodicidade_reuniao" name="periodicidade_reuniao" aria-label="Periodicidade">
                    <option value="s" <?= $dados_reuniao['periodicidade'] == "s" ? "selected" : "" ?>>Semanal</option>
                    <option value="m" <?= $dados_reuniao['periodicidade'] == "m" ? "selected" : "" ?>>Mensal</option>
                    <option value="t" <?= $dados_reuniao['periodicidade'] == "t" ? "selected" : "" ?>>Trimestral</option>
                </select>
                <label for="periodicidade_reuniao">Periodicidade</label>
            </div>
        </div>
        <div class="col-md-12 mb-3">
            <select class="form-select" id="ano_reuniao" name="ano_reuniao">
                <option value="<?= $dados_reuniao['id_ano_rotario'] ?>" selected><?= $dados_reuniao['ano'] ?></option>
            </select>
        </div>
        <div class="col-md-12 mb-3">
            <label class="form-label">Pauta/Observações</label>
            <textarea name="pauta_reuniao" id="pauta_reuniao" class="editor"><?= $dados_reuniao['pauta'] ?></textarea>
        </div>
        <div class="col-md-12 mb-3">

            <label class="form-label">Modelo de Documento</label>
            <select class="form-select" id="modelo_documento" name="modelo_documento" onchange="mudaModeloAta(this.value)">
                <option value="<?= $dados_reuniao['id_modelo'] ?>" selected><?= $dados_reuniao['documento'] ?></option>
            </select>

        </div>
        <div class="col-md-12 mb-3">
            <label class="form-label">Ata</label>
            <textarea name="ata_reuniao" id="ata_reuniao" class="editor"><?= $dados_reuniao['ata'] ?></textarea>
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
        <div class="col-md-12 text-center">
            <button type="button" class="btn btn-primary" onclick="atualizarReuniao()" id="btn-cadastro">Atualizar</button>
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

        montarCkeditorPauta();
        montarCkeditorAta();

        $("#ano_reuniao").select2({
            theme: "bootstrap-5",
            dropdownParent: $("#ano_reuniao").parent(),
            placeholder: "Selecione o Ano rotário desejado",
            allowClear: true,
            ajax: {
                url: "includes/busca_ano.php",
                dataType: "json",
                processResults: function(data) {
                    return {
                        results: $.map(data.data, function(item) {
                            return {
                                id: item.id,
                                text: item.ano
                            };
                        }),
                    };
                },
            },
        });

        $("#modelo_documento").select2({
            theme: "bootstrap-5",
            dropdownParent: $("#modelo_documento").parent(),
            placeholder: "Selecione um modelo de documento",
            allowClear: true,
            ajax: {
                url: "includes/busca_modelos_documentos.php",
                dataType: "json",
                processResults: function(data) {
                    return {
                        results: $.map(data.data, function(item) {
                            return {
                                id: item.id,
                                text: item.documento,
                            };
                        }),
                    };
                },
            },
        });

        $("#presentes_reuniao").DataTable({
            ajax: {
                url: "includes/busca_presenca_reuniao.php",
                type: "POST",
                data: function(d) {
                    d.id_reuniao = $('#id_reuniao').val();
                }
            },
            columns: [{
                    data: "nome",
                },
                {
                    data: "status",
                    render: function(data, type, row) {
                        let classe = "";
                        let texto = "";

                        switch (data) {
                            case "a":
                                texto = "Ativo";
                                classe = "success";
                                break;
                            case "f":
                                texto = "Afastado";
                                classe = "secondary";
                                break;
                            case "c":
                                texto = "Convidado";
                                classe = "info";
                                break;
                            case "d":
                                texto = "Desligado";
                                classe = "danger";
                                break;
                            default:
                                classe = "light";
                        }

                        return `<span class="badge text-bg-${classe}">${texto}</span>`;
                    },
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        let btn = ``;

                        if (row.presente == 's') {
                            btn = `<div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="presentes[]" style="width:50px; height:25px;" value="${row.id}" checked>
          </div>`;
                        } else {
                            btn = `<div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" name="presentes[]" style="width:50px; height:25px;" value="${row.id}">
                                    </div>`;
                        }

                        return btn;
                    },
                },
            ],
            language: {
                sProcessing: "Processando...",
                sLengthMenu: "Mostrar _MENU_ registros",
                sZeroRecords: "Não foram encontrados resultados",
                sEmptyTable: "Sem dados disponíveis nesta tabela",
                sInfo: "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
                sInfoEmpty: "Mostrando registros de 0 a 0 de um total de 0 registros",
                sInfoFiltered: "(filtrado de um total de _MAX_ registros)",
                sInfoPostFix: "",
                sSearch: "Buscar:",
                sUrl: "",
                sInfoThousands: ",",
                sLoadingRecords: "Carregando...",
                oPaginate: {
                    sFirst: "Primeiro",
                    sLast: "Último",
                    sNext: "Seguinte",
                    sPrevious: "Anterior",
                },
                oAria: {
                    sSortAscending: ": Ordenar de forma crescente",
                    sSortDescending: ": Ordenar de forma decrescente",
                },
            },
        });

    });
</script>