<form name="cadastro_mensalidade" id="cadastro_mensalidade">
    <div class="row">
        <div class="col-md-12 mb-3">
            <select class="form-select" aria-label="Default select example" id="select-membros" name="membro">
            </select>
        </div>
        <div class="col-md-6">
            <select class="form-select" id="ano_recebimento_cadastro" name="ano_recebimento_cadastro">
                <option></option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" aria-label="Default select example" id="mes_referencia" name="mes_referencia">
                <option value="">Mês de Referência</option>
                <option value="1">Janeiro</option>
                <option value="2">Fevereiro</option>
                <option value="3">Março</option>
                <option value="4">Abril</option>
                <option value="5">Maio</option>
                <option value="6">Junho</option>
                <option value="7">Julho</option>
                <option value="8">Agosto</option>
                <option value="9">Setembro</option>
                <option value="10">Outubro</option>
                <option value="11">Novembro</option>
                <option value="12">Dezembro</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control money" id="valor_mensalidade" name="valor_mensalidade" placeholder="Valor">
        </div>
        <div class="col-md-12 text-center mt-3">
            <button type="button" class="btn btn-primary" onclick="gerarMensalidade()" id="btn-cadastro">Cadastrar Mensalidade</button>
        </div>
    </div>
</form>

<script>
    $('.money').mask('#.##0.00', {
        reverse: true
    });

    $("#select-membros").select2({
        theme: "bootstrap-5",
        dropdownParent: $("#select-membros").parent(),
        placeholder: "Associado",
        allowClear: true,
        ajax: {
            url: "includes/busca_membros.php",
            dataType: "json",
            processResults: function(data) {
                return {
                    results: $.map(data.data, function(item) {
                        return {
                            id: item.id,
                            text: item.nome
                        };
                    }),
                };
            },
        },
    });

    $("#ano_recebimento_cadastro").select2({
        theme: "bootstrap-5",
        dropdownParent: $("#ano_recebimento_cadastro").parent(),
        placeholder: "Ano rotário",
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

    $("#mes_referencia").select2({
        theme: "bootstrap-5",
        placeholder: "Mês",
    });
</script>