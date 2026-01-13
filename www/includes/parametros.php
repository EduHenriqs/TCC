<?php
$id = $_POST['id'] ?? 0;

switch ($id) {
    case 1:
        echo '
      <form id="formParametros">
      <div class="mb-3">
        <select class="form-select" id="ano_relatorio" name="ano_relatorio">
            <option></option>
        </select>
      </div>
        <div class="mb-3">
          <select name="mes" class="form-select">
          <option value=""disabled selected>Selecione o mês desejado</option>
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
      </form>
    ';
        break;

    case 2:
        echo '
      <form id="formParametros">
      <div class="mb-3">
        <select class="form-select" id="ano_relatorio" name="ano_relatorio">
            <option></option>
        </select>
      </div>
      </form>
    ';
        break;
    case 3:
        echo '
      <form id="formParametros">
      <div class="mb-3">
        <select class="form-select" id="ano_relatorio" name="ano_relatorio">
            <option></option>
        </select>
      </div>
      </form>
    ';
        break;
    case 4:
        echo '
      <form id="formParametros">
      <div class="mb-3">
        <select class="form-select" id="ano_relatorio" name="ano_relatorio">
            <option></option>
        </select>
      </div>
      </form>
    ';
        break;
    case 5:
        echo '
      <form id="formParametros">
      <div class="mb-3">
        <select class="form-select" id="associado_relatorio" name="associado_relatorio">
            <option></option>
        </select>
      </div>
      </form>
    ';
        break;
    case 6:
        echo '
      <form id="formParametros">
      <div class="mb-3">
        <select class="form-select" id="ano_relatorio" name="ano_relatorio">
            <option></option>
        </select>
      </div>
        <div class="mb-3">
          <select name="mes" class="form-select">
          <option value=""disabled selected>Selecione o mês desejado</option>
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
      </form>
    ';
        break;
    case 7:
        echo '
      <form id="formParametros">
        <div class="mb-3">
          <select name="status" class="form-select">
          <option value=""disabled selected>Selecione o status desejado</option>
            <option value="a">Ativo(a)</option>
            <option value="d">Desligado(a)</option>
            <option value="f">Afastado(a)</option>
            <option value="c">Desligado(a)</option>
          </select>
        </div>
      </form>
    ';
        break;

    default:
        echo '<p>Sem parâmetros adicionais.</p>';
}
