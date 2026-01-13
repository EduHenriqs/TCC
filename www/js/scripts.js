
validar = () => {
  let erros = false;
  $('input:not([type="checkbox"]').each(function () {
    console.log($(this).val());
    if ($(this).val().trim() == "") {
      Swal.fire(
        "",
        "O campo " +
        $(this).attr("name").charAt(0).toUpperCase() +
        $(this).attr("name").slice(1) +
        " não pode estar vazio",
        "warning"
      );
      erros = true;
      return false;
    }
  });
  if (erros) {
    return false;
  }
  $("form").submit();
};

showPass = () => {
  var campo = document.querySelector('input[name="senha"]');
  var icone = $("#eye-icon");

  var tipo = campo.type;
  if (tipo == "password") {
    campo.type = "text";
  } else {
    campo.type = "password";
  }

  icone.toggleClass("fa-eye");
  icone.toggleClass("fa-eye-slash");
};

trocarSenha = () => {

  var senha = $('#senha').val();
  var senhaConfirma = $('#senha-confirma').val();

  if (senha != senhaConfirma) {
    Swal.fire("", "As senhas não são iguais, favor revisar as senhas.", "warning");
    return false;
  }

  const form = document.getElementById("resetar_senha");
  const formData = new FormData(form);

  formData.append("acao", "resetar_senha");

  $.ajax({
    url: "includes/acoes_membro.php",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function (resposta) {
      console.log(resposta);
      if (resposta.status === "erro") {
        $("#btn-enviar").attr("disabled", false);
        $("#btn-enviar").html("Alterar");
        Swal.fire("", resposta.mensagens, "warning");
        return false;
      } else if (resposta.status === "success") {
        Swal.fire("", "Senha alterada com sucesso.", "success").then(
          function () {
            window.location = "index.php";
          }
        );
      } else {
        $("#btn-enviar").attr("disabled", false);
        $("#btn-enviar").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      }
    },
    error: function (xhr, status, error) {
      $("#btn-enviar").attr("disabled", false);
      $("#btn-enviar").html("Cadastrar");
      Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
      return false;
    },
  });
}

mudaTema = () => {
  const html = document.documentElement;
  const icone = document.getElementById("icone-tema");

  const temaAtual = html.getAttribute("data-bs-theme");
  const novoTema = temaAtual === "light" ? "dark" : "light";

  html.setAttribute("data-bs-theme", novoTema);
  mudaTemaSelect2();

  if (novoTema === "dark") {
    icone.classList.remove("bi-brightness-high-fill");
    icone.classList.add("bi-moon-stars-fill");
  } else {
    icone.classList.remove("bi-moon-stars-fill");
    icone.classList.add("bi-brightness-high-fill");
  }

  localStorage.setItem("theme", novoTema);
};

mudaTemaSelect2 = () => {
  $(".select2-container--open").each(function () {
    const $select = $(this).prev("select");
    if ($select.length) {
      $select.select2("close");
      setTimeout(() => $select.select2("open"), 0);
    }
  });
};

document.addEventListener("DOMContentLoaded", () => {
  const html = document.documentElement;
  const icone = document.getElementById("icone-tema");

  const TemaSalvo = localStorage.getItem("theme") || "light";
  html.setAttribute("data-bs-theme", TemaSalvo);

  if (TemaSalvo === "dark") {
    icone.classList.remove("bi-brightness-high-fill");
    icone.classList.add("bi-moon-stars-fill");
  } else {
    icone.classList.remove("bi-moon-stars-fill");
    icone.classList.add("bi-brightness-high-fill");
  }
});

$(document).ready(function () {
  let TemaSalvo = localStorage.getItem("theme") || "light";
  $("html").attr("data-bs-theme", TemaSalvo);
});

$("#dados").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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

validarCadastro = () => {
  let erros = false;
  $(".teste").each(function () {
    if ($(this).val().trim() == "" && !$(this).parent().hasClass("d-none")) {
      $(this).addClass("is-invalid");
      erros = true;
    }
  });
  if (erros) {
    return false;
  }
  return true;
};

$(".teste").on("input", function () {
  if ($(this).hasClass("is-invalid")) {
    $(this).removeClass("is-invalid");
  }
});

$('.money').mask('#.##0.00', { reverse: true });
$('.hora').mask('00:00', { reverse: true });

//#############################################################
//*************************************************************
//*************************************************************
//*************************************************************
//***********          INÍCIO     MEMBROS            **********
//*************************************************************
//*************************************************************
//*************************************************************
//#############################################################

$("#membros").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  ajax: "includes/busca_membros.php",
  columns: [
    {
      data: "id",
    },
    {
      data: "nome",
    },
    {
      data: "email",
    },
    {
      data: "status",
      render: function (data, type, row) {
        let classe = "";

        switch (data) {
          case "Ativo":
            classe = "success";
            break;
          case "Desligado":
            classe = "danger";
            break;
          case "Afastado":
            classe = "secondary";
            break;
          case "Convidado":
            classe = "info";
            break;
          default:
            classe = "light";
        }

        return `<span class="badge text-bg-${classe}">${data}</span>`;
      },
    },
    {
      data: null,
      orderable: false,
      searchable: false,
      render: function (data, type, row) {
        return `
            <button class="btn btn-sm btn-warning m-1" onclick="editaMembro('${row.id}')">
              <i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-secondary m-1" onclick="verMembro('${row.id}')">
              <i class="fa fa-eye"></i></button>
            <button class="btn btn-sm btn-danger m-1" onclick="deletaMembro('${row.id}')">
              <i class="fa fa-trash-can"></i></button>
            <button class="btn btn-sm btn-info m-1" onclick="editaCargoMembro('${row.id}')">
              <i class="fa fa-user-tie"></i></button>                   
          `;
      },
    },
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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

cadastrarMembro = () => {
  window.location = "cadastro_membro.php";
};

cadastraPessoa = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("membro");
    const formData = new FormData(form);

    formData.append("acao", "cadastro");
    $.ajax({
      url: "includes/acoes_membro.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", "Membro cadastrado com sucesso", "success").then(
            function () {
              window.location = "membros.php";
            }
          );
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
};

atualizarPessoa = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("edita_membro");
    const formData = new FormData(form);

    formData.append("acao", "atualizar");
    $.ajax({
      url: "includes/acoes_membro.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", "Membro atualizado com sucesso", "success").then(
            function () {
              window.location = "membros.php";
            }
          );
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
};

verMembro = (id_membro) => {
  $("#conteudoModal").html("Carregando...");
  var url = "includes/busca_dados_membro.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModal"));
  modal.show();

  $.get(url + "?id=" + encodeURIComponent(id_membro), function (data) {
    $("#conteudoModal").html(data);
  }).fail(function () {
    $("#conteudoModal").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
};

editaMembro = (id_membro) => {
  $("#conteudoModal").html("Carregando...");
  var url = "includes/edita_membro.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModal"));
  modal.show();

  $.get(url + "?id=" + encodeURIComponent(id_membro), function (data) {
    $("#conteudoModal").html(data);
  }).fail(function () {
    $("#conteudoModal").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
};

deletaMembro = (id_pessoa) => {
  Swal.fire({
    title: "Deseja excluir membro ?",
    showCancelButton: true,
    confirmButtonText: "Excluir",
    denyButtonText: `Don't save`,
    confirmButtonColor: "#dc3545",
    icon: "question",
  }).then((result) => {
    const formData = new FormData();
    formData.append("acao", "deletar");
    formData.append("id_pessoa", id_pessoa);

    if (result.isConfirmed) {
      $.ajax({
        url: "includes/acoes_membro.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resposta) {
          if (resposta.status === "erro") {
            Swal.fire("", resposta.mensagens, "warning");
            return false;
          } else if (resposta.status === "success") {
            Swal.fire("", resposta.mensagens, "success").then(function () {
              window.location = "membros.php";
            });
          } else {
            Swal.fire(
              "",
              "Ocorreu um erro na execução do processo.",
              "warning"
            );
            return false;
          }
        },
        error: function (xhr, status, error) {
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        },
      });
    }
  });
};

editaCargoMembro = (id_membro) => {
  $("#conteudoModalSm").html("Carregando...");
  var url = "includes/edita_cargo_membro.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalSm"));
  modal.show();

  $.get(url + "?id=" + encodeURIComponent(id_membro), function (data) {
    $("#conteudoModalSm").html(data);
  }).fail(function () {
    $("#conteudoModalSm").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
};

atualizaCargoMembro = (cargo) => {
  var id_membro = $("#pessoa_cargo_editar").val();
  var id_cargo = $(cargo).val();

  $.ajax({
    url: "includes/acoes_membro.php",
    type: "POST",
    data:
      "&id_cargo=" +
      id_cargo +
      "&id_membro=" +
      id_membro +
      "&acao=cadastro_cargo",
    dataType: "json",
    success: function (response) {
      if (response.status == "erro") {
        Swal.fire("", response.mensagens, "warning");
        $(cargo).prop("checked", false);
      }
    },
    error: function (xhr, status, error) {
      Swal.fire("", "Erro ao vincular pessoa ao cargo !", "warning");
    },
  });
};

//#############################################################
//*************************************************************
//*************************************************************
//*************************************************************
//***********          INÍCIO     CARGOS             **********
//*************************************************************
//*************************************************************
//*************************************************************
//#############################################################

$("#cargos").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  ajax: "includes/busca_cargos.php",
  columns: [
    {
      data: "id",
    },
    {
      data: "cargo",
    },
    {
      data: "multiusuario",
    },
    {
      data: "status_cargo",
      render: function (data, type, row) {
        let classe = "";

        switch (data) {
          case "Ativo":
            classe = "success";
            break;
          case "Inativo":
            classe = "danger";
            break;
          default:
            classe = "light";
        }

        return `<span class="badge text-bg-${classe}">${data}</span>`;
      },
    },
    {
      data: null,
      orderable: false,
      searchable: false,
      render: function (data, type, row) {
        return `
            <button class="btn btn-sm btn-warning m-1" onclick="editarCargo('${row.id}')">
              <i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-danger m-1" onclick="deletarCargo('${row.id}')">
              <i class="fa fa-trash-can"></i></button>                  
            <button class="btn btn-sm btn-info m-1" onclick="editaPermissaoCargo('${row.id}')">
              <i class="fa-solid fa-gear"></i></button>                  
          `;
      },
    },
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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

inicioCadastrarCargo = () => {
  window.location = "cadastro_cargo.php";
};

cadastraCargo = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("cargo");
    const formData = new FormData(form);

    formData.append("acao", "cadastro");
    $.ajax({
      url: "includes/acoes_cargo.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", "Cargo cadastrado com sucesso", "success").then(
            function () {
              window.location = "cargos.php";
            }
          );
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        console.log(error);
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
};

deletarCargo = (id_cargo) => {
  Swal.fire({
    title: "Deseja excluir cargo ?",
    showCancelButton: true,
    confirmButtonText: "Excluir",
    denyButtonText: `Don't save`,
    confirmButtonColor: "#dc3545",
    icon: "question",
  }).then((result) => {
    const formData = new FormData();
    formData.append("acao", "deletar");
    formData.append("id_cargo", id_cargo);

    if (result.isConfirmed) {
      $.ajax({
        url: "includes/acoes_cargo.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resposta) {
          if (resposta.status === "erro") {
            Swal.fire("", resposta.mensagens, "warning");
            return false;
          } else if (resposta.status === "success") {
            Swal.fire("", resposta.mensagens, "success").then(function () {
              window.location = "cargos.php";
            });
          } else {
            Swal.fire(
              "",
              "Ocorreu um erro na execução do processo.",
              "warning"
            );
            return false;
          }
        },
        error: function (xhr, status, error) {
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        },
      });
    }
  });
};

editarCargo = (id_cargo) => {
  $("#conteudoModalSm").html("Carregando...");
  var url = "includes/edita_cargo.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalSm"));
  modal.show();

  $.get(url + "?id=" + encodeURIComponent(id_cargo), function (data) {
    $("#conteudoModalSm").html(data);
  }).fail(function () {
    $("#conteudoModalSm").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
};

atualizarCargo = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("edita_cargo");
    const formData = new FormData(form);

    formData.append("acao", "atualizar");
    $.ajax({
      url: "includes/acoes_cargo.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "cargos.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
};

editaPermissaoCargo = (id_cargo) => {
  $("#conteudoModalSm").html("Carregando...");
  var url = "includes/edita_permissao_cargo.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalSm"));
  modal.show();

  $.get(url + "?id=" + encodeURIComponent(id_cargo), function (data) {
    $("#conteudoModalSm").html(data);
  }).fail(function () {
    $("#conteudoModalSm").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
};

atualizaPermissaoCargo = (permissao) => {
  var id_cargo = $("#id_cargo").val();
  var id_permissao = $(permissao).val();

  $.ajax({
    url: "includes/acoes_cargo.php",
    type: "POST",
    data:
      "&id_cargo=" +
      id_cargo +
      "&id_permissao=" +
      id_permissao +
      "&acao=permissao_cargo",
    dataType: "json",
    success: function (response) {
      console.log(response);
      if (response.status == "erro") {
        Swal.fire("", response.mensagens, "warning");
        $(permissao).prop("checked", false);
      }
    },
    error: function (xhr, status, error) {
      Swal.fire("", "Erro ao vincular pessoa ao cargo !", "warning");
    },
  });
};

//#############################################################
//*************************************************************
//*************************************************************
//*************************************************************
//***********          INÍCIO     ANO             *************
//*************************************************************
//*************************************************************
//*************************************************************
//#############################################################

$("#dados_ano").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  ajax: "includes/busca_ano.php",
  columns: [
    {
      data: "id",
    },
    {
      data: "ano",
    },
    {
      data: "lema",
    },
    {
      data: "valor_mensalidade",
    },
    {
      data: "status_ano",
      render: function (data, type, row) {
        let classe = "";

        switch (data) {
          case "Ativo":
            classe = "success";
            break;
          case "Inativo":
            classe = "danger";
            break;
          default:
            classe = "light";
        }

        return `<span class="badge text-bg-${classe}">${data}</span>`;
      },
    },
    {
      data: null,
      orderable: false,
      searchable: false,
      render: function (data, type, row) {
        return `
            <button class="btn btn-sm btn-warning m-1" onclick="editarAno('${row.id}')">
              <i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-danger m-1" onclick="deletarAno('${row.id}')">
              <i class="fa fa-trash-can"></i></button>                                   
          `;
      },
    },
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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

inicioCadastrarAno = () => {
  window.location = "cadastro_ano.php";
};

mostrarArquivo = (input) => {
  const preview = document.getElementById("arquivo-preview");
  preview.innerHTML = "";

  if (input.files.length > 0) {
    const file = input.files[0];
    const fileDiv = document.createElement("div");
    fileDiv.className =
      "alert alert-secondary d-flex justify-content-between align-items-center mt-2";

    const fileInfo = document.createElement("div");
    fileInfo.className = "d-flex align-items-center gap-2";

    const fileIcon = document.createElement("i");
    fileIcon.className = "fa-solid fa-file text-primary";

    const fileName = document.createElement("span");
    fileName.textContent = file.name;

    fileInfo.appendChild(fileIcon);
    fileInfo.appendChild(fileName);

    const removeBtn = document.createElement("button");
    removeBtn.className = "btn-close";
    removeBtn.type = "button";

    removeBtn.onclick = function () {
      input.value = "";
      preview.innerHTML = "";
    };

    fileDiv.appendChild(fileInfo);
    fileDiv.appendChild(removeBtn);

    preview.appendChild(fileDiv);
  }
};
cadastraAno = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("form_ano");
    const formData = new FormData(form);
    formData.append("acao", "cadastro");

    $.ajax({
      url: "includes/acoes_ano.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", "Ano Rotário cadastrado com sucesso", "success").then(
            function () {
              window.location = "ano.php";
            }
          );
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        console.log(error);
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
};

editarAno = (id_ano) => {
  $("#conteudoModalSm").html("Carregando...");
  var url = "includes/edita_ano.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalSm"));
  modal.show();

  $.get(url + "?id=" + encodeURIComponent(id_ano), function (data) {
    $("#conteudoModalSm").html(data);
  }).fail(function () {
    $("#conteudoModalSm").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
};

atualizarAno = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("edita_ano");
    const formData = new FormData(form);

    formData.append("acao", "atualizar");
    $.ajax({
      url: "includes/acoes_ano.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "ano.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
};

deletarAno = (id_ano) => {
  Swal.fire({
    title: "Deseja excluir Ano Rotário ?",
    showCancelButton: true,
    confirmButtonText: "Excluir",
    denyButtonText: `Don't save`,
    confirmButtonColor: "#dc3545",
    icon: "question",
  }).then((result) => {
    const formData = new FormData();
    formData.append("acao", "deletar");
    formData.append("id_ano", id_ano);

    if (result.isConfirmed) {
      $.ajax({
        url: "includes/acoes_ano.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resposta) {
          if (resposta.status === "erro") {
            Swal.fire("", resposta.mensagens, "warning");
            return false;
          } else if (resposta.status === "success") {
            Swal.fire("", resposta.mensagens, "success").then(function () {
              window.location = "ano.php";
            });
          } else {
            Swal.fire(
              "",
              "Ocorreu um erro na execução do processo.",
              "warning"
            );
            return false;
          }
        },
        error: function (xhr, status, error) {
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        },
      });
    }
  });
};

//#############################################################
//*************************************************************
//*************************************************************
//*************************************************************
//***********          INÍCIO     PROTOCOLOS         **********
//*************************************************************
//*************************************************************
//*************************************************************
//#############################################################

$("#dados_protocolo").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  ajax: "includes/busca_protocolo.php",
  columns: [
    {
      data: "id",
    },
    {
      data: "titulo",
    },
    {
      data: "conteudo",
      render: function (data, type, row) {
        if (type === "display" && data.length > 100) {
          return `<span data-bs-toggle="tooltip" title="${data.replace(/<[^>]*>?/gm, '')}">
                    ${data.replace(/<[^>]*>?/gm, '').substr(0, 100)}...
                  </span>`;
        }
        return data.replace(/<[^>]*>?/gm, '');
      },
    },
    {
      data: null,
      orderable: false,
      searchable: false,
      render: function (data, type, row) {
        return `
            <button class="btn btn-sm btn-warning m-1" onclick="editarProtocolo('${row.id}')">
              <i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-danger m-1" onclick="deletarProtocolo('${row.id}')">
              <i class="fa fa-trash-can"></i></button>                                   
            <button class="btn btn-sm btn-info m-1" onclick="baixarProtocolo('${row.id}')">
              <i class="fa-solid fa-file-arrow-down"></i></button>                                   
          `;
      },
    },
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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

$("#dados_datas").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  ajax: "includes/busca_datas.php",
  columns: [
    {
      data: "id",
    },
    {
      data: "dia",
    },
    {
      data: "mes",
    },
    {
      data: "descricao",
    },
    {
      data: null,
      orderable: false,
      searchable: false,
      render: function (data, type, row) {
        return `
            <button class="btn btn-sm btn-warning m-1" onclick="editarData('${row.id}')">
              <i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-danger m-1" onclick="deletarData('${row.id}')">
              <i class="fa fa-trash-can"></i></button>                                   
          `;
      },
    },
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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

$("#dados_pilulas").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  ajax: "includes/busca_pilulas.php",
  columns: [
    {
      data: "id",
    },
    {
      data: "titulo",
    },
    {
      data: "semana",
    },
    {
      data: "descricao",
      render: function (data, type, row) {
        if (type === "display" && data.length > 200) {
          return `<span data-bs-toggle="tooltip" title="${data}">
                    ${data.substr(0, 200)}...
                  </span>`;
        }
        return data;
      },
    },
    {
      data: null,
      orderable: false,
      searchable: false,
      render: function (data, type, row) {
        return `
            <button class="btn btn-sm btn-warning m-1" onclick="editarPilula('${row.id}')">
              <i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-danger m-1" onclick="deletarPilula('${row.id}')">
              <i class="fa fa-trash-can"></i></button>                                   
          `;
      },
    },
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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

cadastrarData = () => {
  $("#conteudoModalSm").html("Carregando...");
  var url = "includes/datas.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalSm"));
  modal.show();

  $.get(url + "?acao=cadastrar", function (data) {
    $("#conteudoModalSm").html(data);
  }).fail(function () {
    $("#conteudoModalSm").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
};

editarData = (id_data) => {
  $("#conteudoModalSm").html("Carregando...");
  var url = "includes/datas.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalSm"));
  modal.show();

  $.get(
    url + "?id=" + encodeURIComponent(id_data) + "&acao=editar",
    function (data) {
      $("#conteudoModalSm").html(data);
    }
  ).fail(function () {
    $("#conteudoModalSm").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
};

acaoData = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("dados_data");
    const formData = new FormData(form);

    $.ajax({
      url: "includes/acoes_datas.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "protocolos.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
};

deletarData = (id_data) => {
  Swal.fire({
    title: "Deseja excluir essa Data ?",
    showCancelButton: true,
    confirmButtonText: "Excluir",
    denyButtonText: `Don't save`,
    confirmButtonColor: "#dc3545",
    icon: "question",
  }).then((result) => {
    const formData = new FormData();
    formData.append("acao", "deletar");
    formData.append("id_data", id_data);

    if (result.isConfirmed) {
      $.ajax({
        url: "includes/acoes_datas.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resposta) {
          if (resposta.status === "erro") {
            Swal.fire("", resposta.mensagens, "warning");
            return false;
          } else if (resposta.status === "success") {
            Swal.fire("", resposta.mensagens, "success").then(function () {
              window.location = "protocolos.php";
            });
          } else {
            Swal.fire(
              "",
              "Ocorreu um erro na execução do processo.",
              "warning"
            );
            return false;
          }
        },
        error: function (xhr, status, error) {
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        },
      });
    }
  });
};

cadastrarPilula = () => {
  $("#conteudoModalSm").html("Carregando...");
  var url = "includes/pilulas.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalSm"));
  modal.show();

  $.get(url + "?acao=cadastrar", function (data) {
    $("#conteudoModalSm").html(data);
  }).fail(function () {
    $("#conteudoModalSm").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
};

editarPilula = (id_pilula) => {
  $("#conteudoModalSm").html("Carregando...");
  var url = "includes/pilulas.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalSm"));
  modal.show();

  $.get(
    url + "?id=" + encodeURIComponent(id_pilula) + "&acao=editar",
    function (data) {
      $("#conteudoModalSm").html(data);
    }
  ).fail(function () {
    $("#conteudoModalSm").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
};

acaoPilula = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("dados_pilula");
    const formData = new FormData(form);

    $.ajax({
      url: "includes/acoes_pilulas.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "protocolos.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
};

deletarPilula = (id_pilula) => {
  Swal.fire({
    title: "Deseja excluir essa Pilula ?",
    showCancelButton: true,
    confirmButtonText: "Excluir",
    denyButtonText: `Don't save`,
    confirmButtonColor: "#dc3545",
    icon: "question",
  }).then((result) => {
    const formData = new FormData();
    formData.append("acao", "deletar");
    formData.append("id_pilula", id_pilula);

    if (result.isConfirmed) {
      $.ajax({
        url: "includes/acoes_pilulas.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resposta) {
          if (resposta.status === "erro") {
            Swal.fire("", resposta.mensagens, "warning");
            return false;
          } else if (resposta.status === "success") {
            Swal.fire("", resposta.mensagens, "success").then(function () {
              window.location = "protocolos.php";
            });
          } else {
            Swal.fire(
              "",
              "Ocorreu um erro na execução do processo.",
              "warning"
            );
            return false;
          }
        },
        error: function (xhr, status, error) {
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        },
      });
    }
  });
};

inicioCadastrarProtocolo = () => {
  window.location.href = "cadastro_protocolo.php";
};

$("#select-pilula").select2({
  theme: "bootstrap-5",
  dropdownParent: $("#select-pilula").parent(),
  placeholder: "Selecione uma pílula",
  allowClear: true,
  ajax: {
    url: "includes/busca_pilulas.php",
    dataType: "json",
    processResults: function (data) {
      return {
        results: $.map(data.data, function (item) {
          return {
            id: item.id,
            text: item.semana + " - " + item.titulo,
            descricao: item.descricao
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
    processResults: function (data) {
      return {
        results: $.map(data.data, function (item) {
          return {
            id: item.id,
            text: item.documento,
          };
        }),
      };
    },
  },
});

montarCkeditor = () => {
  const watchdog = new CKSource.EditorWatchdog();

  window.watchdog = watchdog;

  watchdog.setCreator((element, config) => {
    config = {
      removePlugins: ["Title"],
      mediaEmbed: {
        previewsInData: true,
      },
    };

    return CKSource.Editor.create(element, config).then((editor) => {
      return editor;
    });
  });

  watchdog.setDestructor((editor) => {
    return editor.destroy();
  });

  watchdog.on("error", handleSampleError);

  watchdog
    .create(document.querySelector(".editor"), {})
    .catch(handleSampleError);

  function handleSampleError(error) {
    const issueUrl = "https://github.com/ckeditor/ckeditor5/issues";

    const message = [
      "Oops, something went wrong!",
      `Please, report the following error on ${issueUrl} with the build id "plpig672r1fz-348pvlteylan" and the error stack trace:`,
    ].join("\n");

    console.error(message);
    console.error(error);
  }
};

mudaModelo = (id) => {
  $.ajax({
    url: "includes/busca_modelo_documento.php?id=" + id + "",
    type: "GET",
    processData: false,
    contentType: false,
    success: function (resposta) {

      const editor = window.watchdog.editor;

      if (!editor) {
        console.warn("Editor ainda não está pronto.");
        return;
      }
      editor.setData('');
      editor.model.change(writer => {
        const viewFragment = editor.data.processor.toView(resposta);
        const modelFragment = editor.data.toModel(viewFragment);
        editor.model.insertContent(modelFragment, editor.model.document.selection);
      });

    },
    error: function (xhr, status, error) {
      Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
      return false;
    },
  });
};

$("#select-pilula").on("select2:select", function (e) {
  var data = e.params.data;
  var descricao = data.descricao;
  const editor = window.watchdog.editor;

  if (editor) {
    let content = editor.getData();
    content = content.replace("{{PILULA}}", descricao);
    editor.setData(content);
  }
});


cadastraProtocolo = () => {

  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("protocolo");
    const editor = watchdog.editor;
    const conteudo = editor.getData();

    const formData = new FormData(form);

    formData.append("acao", "cadastro");
    formData.append("editor", conteudo);

    $.ajax({
      url: "includes/acoes_protocolo.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens[0], "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "protocolos.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }

}

baixarProtocolo = (id) => {
  var $link = $('<a>')
    .attr('href', 'documentos/protocolo/' + id + '.pdf')
    .attr('download', 'Protocolo.pdf')
    .appendTo('body');

  $link[0].click();

  $link.remove();
}

deletarProtocolo = (id_protcolo) => {
  Swal.fire({
    title: "Deseja excluir esse Protocolo ?",
    showCancelButton: true,
    confirmButtonText: "Excluir",
    denyButtonText: `Don't save`,
    confirmButtonColor: "#dc3545",
    icon: "question",
  }).then((result) => {
    const formData = new FormData();
    formData.append("acao", "deletar");
    formData.append("id_protcolo", id_protcolo);

    if (result.isConfirmed) {
      $.ajax({
        url: "includes/acoes_protocolo.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resposta) {
          if (resposta.status === "erro") {
            Swal.fire("", resposta.mensagens, "warning");
            return false;
          } else if (resposta.status === "success") {
            Swal.fire("", resposta.mensagens, "success").then(function () {
              window.location = "protocolos.php";
            });
          } else {
            Swal.fire(
              "",
              "Ocorreu um erro na execução do processo.",
              "warning"
            );
            return false;
          }
        },
        error: function (xhr, status, error) {
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        },
      });
    }
  });
}

editarProtocolo = (id_protocolo) => {
  $("#conteudoModalXl").html("Carregando...");
  var url = "includes/edita_protocolo.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalXl"));
  modal.show();

  $.get(url + "?id=" + encodeURIComponent(id_protocolo), function (data) {
    $("#conteudoModalXl").html(data);
  }).fail(function () {
    $("#conteudoModalXl").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
}

atualizaProtocolo = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );
    const editor = watchdog.editor;
    const conteudo = editor.getData();


    const form = document.getElementById("form_protocolo");
    const formData = new FormData(form);
    formData.append("editor", conteudo);

    formData.append("acao", "atualizar");
    $.ajax({
      url: "includes/acoes_protocolo.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "protocolos.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
}
//#############################################################
//*************************************************************
//*************************************************************
//*************************************************************
//***********   INÍCIO     MODELO      DOCUMENTOS  ************
//*************************************************************
//*************************************************************
//*************************************************************
//#############################################################

$("#modelos_documentos").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  ajax: "includes/busca_modelos_documentos.php",
  columns: [
    {
      data: "id",
    },
    {
      data: "documento",
    },
    {
      data: "conteudo",
      render: function (data, type, row) {
        if (type === "display" && data.length > 100) {
          return `<span data-bs-toggle="tooltip" title="${data.replace(/<[^>]*>?/gm, '')}">
                    ${data.replace(/<[^>]*>?/gm, '').substr(0, 100)}...
                  </span>`;
        }
        return data.replace(/<[^>]*>?/gm, '');
      },
    },
    {
      data: "tipo",
      render: function (data, type, row) {
        let nome = "";

        switch (data) {
          case "a":
            nome = "Ata";
            break;
          case "p":
            nome = "Protocolo";
            break;
          case "o":
            nome = "Outros";
            break;
          case "m":
            nome = "Recibo de Mensalidade";
            break;
          default:
            nome = "Sem Tipo";
        }

        return nome;
      },
    },
    {
      data: "ativo",
      render: function (data, type, row) {
        let classe = "";
        let status = "";

        switch (data) {
          case "s":
            classe = "success";
            status = "Ativo";
            break;
          case "n":
            classe = "danger";
            status = "Inativo";
            break;
          default:
            classe = "light";
        }

        return `<span class="badge text-bg-${classe}">${status}</span>`;
      },
    },
    {
      data: null,
      orderable: false,
      searchable: false,
      render: function (data, type, row) {
        return `
            <button class="btn btn-sm btn-warning m-1" onclick="editarModeloDocumento('${row.id}')">
              <i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-danger m-1" onclick="deletarModeloDocumento('${row.id}')">
              <i class="fa fa-trash-can"></i></button>                                   
          `;
      },
    },
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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

inicioCadastrarDocumento = () => {
  window.location.href = "cadastro_modelo_documentos.php";
};

cadastraModeloDocumento = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("form_modelo_documento");
    const editor = watchdog.editor;
    const conteudo = editor.getData();

    const formData = new FormData(form);

    formData.append("acao", "cadastro");
    formData.append("editor", conteudo);

    $.ajax({
      url: "includes/acoes_modelo_documento.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens[0], "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "documentos.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
};

function inserirTag(tag) {
  const editor = window.watchdog.editor;

  if (!editor) {
    console.warn("Editor ainda não está pronto.");
    return;
  }

  editor.model.change((writer) => {
    const insertPosition = editor.model.document.selection.getFirstPosition();
    writer.insertText(tag, insertPosition);
  });
}

deletarModeloDocumento = (id_modelo) => {
  Swal.fire({
    title: "Deseja excluir essa modelo ?",
    showCancelButton: true,
    confirmButtonText: "Excluir",
    denyButtonText: `Don't save`,
    confirmButtonColor: "#dc3545",
    icon: "question",
  }).then((result) => {
    const formData = new FormData();
    formData.append("acao", "deletar");
    formData.append("id_modelo", id_modelo);

    if (result.isConfirmed) {
      $.ajax({
        url: "includes/acoes_modelo_documento.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resposta) {
          if (resposta.status === "erro") {
            Swal.fire("", resposta.mensagens, "warning");
            return false;
          } else if (resposta.status === "success") {
            Swal.fire("", resposta.mensagens, "success").then(function () {
              window.location = "documentos.php";
            });
          } else {
            Swal.fire(
              "",
              "Ocorreu um erro na execução do processo.",
              "warning"
            );
            return false;
          }
        },
        error: function (xhr, status, error) {
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        },
      });
    }
  });
};


editarModeloDocumento = (id_modelo) => {
  $("#conteudoModalXl").html("Carregando...");
  var url = "includes/edita_modelo_documento.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalXl"));
  modal.show();

  $.get(url + "?id=" + encodeURIComponent(id_modelo), function (data) {
    $("#conteudoModalXl").html(data);
  }).fail(function () {
    $("#conteudoModalXl").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
}

atualizaModeloDocumento = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );
    const editor = watchdog.editor;
    const conteudo = editor.getData();


    const form = document.getElementById("form_modelo_documento");
    const formData = new FormData(form);
    formData.append("editor", conteudo);

    formData.append("acao", "atualizar");
    $.ajax({
      url: "includes/acoes_modelo_documento.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "documentos.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
}

buscaTagsCargos = () => {
  $.ajax({
    url: "includes/busca_tags_cargos.php",
    type: "GET",
    success: function (response) {
      $("#tags_cargos").html(response);
    },
    error: function (xhr, status, error) {
      console.error("Erro ao carregar conteúdo:", error);
      $("#tags_cargos").html("<p class='text-danger'>Erro ao carregar conteúdo!</p>");
    },
  });
}
//#############################################################
//*************************************************************
//*************************************************************
//*************************************************************
//***********          INÍCIO     PAGAMENTOS       ************
//*************************************************************
//*************************************************************
//*************************************************************
//#############################################################

$("#ano_mensalidade").select2({
  theme: "bootstrap-5",
  dropdownParent: $("#ano_mensalidade").parent(),
  placeholder: "Selecione o Ano rotário desejado",
  allowClear: true,
  ajax: {
    url: "includes/busca_ano.php",
    dataType: "json",
    processResults: function (data) {
      return {
        results: $.map(data.data, function (item) {
          return {
            id: item.id,
            text: item.ano
          };
        }),
      };
    },
  },
});


let tabela_mensalidades = $("#pagamento_mensalidade").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  processing: true,
  ajax: {
    url: 'includes/busca_mensalidades_membro.php',
    type: 'POST',
    data: function (d) {
      d.membro = $('#membro_mensalidade').val();
      d.ano = $('#ano_mensalidade').val();
    }
  },
  columns: [
    {
      data: "id_pagamento",
    },
    {
      data: "mes_referencia",
    },
    {
      data: "data_pagamento",
    },
    {
      data: "valor",
      render: function (data, type, row) {
        let valor = parseFloat(data);
        if (isNaN(valor)) return data;
        return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
      }
    },
    {
      data: "status",
      render: function (data, type, row) {
        let classe = "";
        let texto = "";

        switch (data) {
          case "p":
            texto = "Pago";
            classe = "success";
            break;
          case "a":
            texto = "Em aberto"
            classe = "warning";
            break;
          case "i":
            texto = "Isento"
            classe = "secondary";
            break;
          case "e":
            texto = "Em análise"
            classe = "primary";
            break;
          case "r":
            texto = "Recusado"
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
      render: function (data, type, row) {
        let botoes = ``;
        if (row.status === "a") {
          botoes += `
        <button class="btn btn-sm btn-success m-1" onclick="realizarPagamento('${row.id_pagamento}')">
          <i class="fa fa-dollar-sign"></i>
        </button>
      `;
        } else if (row.status === "p" || row.status === "i") {
          botoes += `
        <button class="btn btn-sm btn-primary m-1" onclick="verComprovante('${row.id_pagamento}')">
          <i class="fa fa-file-invoice"></i>
        </button>
      `;
        } else if (row.status === "r") {
          botoes += `
        <button class="btn btn-sm btn-danger m-1" onclick="verRecusa('${row.observacao}')">
          <i class="fa fa-eye"></i>
        </button>
      `;
        }
        return botoes;
      },
    },
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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

$('#ano_mensalidade').on('change', function () {
  tabela_mensalidades.ajax.reload();
});

realizarPagamento = (id_pagamento) => {
  $('#meuModalLabel').html('Realizar Pagamento');
  $("#conteudoModalXl").html("Carregando...");
  var url = "includes/enviar_pagamento.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalXl"));
  modal.show();

  $.get(url + "?id=" + encodeURIComponent(id_pagamento), function (data) {
    $("#conteudoModalXl").html(data);
  }).fail(function () {
    $("#conteudoModalXl").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
}

enviarPagamento = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("form_cadastrar_pagamento");
    const formData = new FormData(form);

    formData.append("acao", "cadastrar_pagamento");
    $.ajax({
      url: "includes/acoes_pagamento.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "pagamentos.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
}

//#############################################################
//*************************************************************
//*************************************************************
//*************************************************************
//***********          INÍCIO     RECEBIMENTOS     ************
//*************************************************************
//*************************************************************
//*************************************************************
//#############################################################


$(".select-2").select2({
  theme: "bootstrap-5",
  placeholder: "Mensalidades",
});

$("#ano_recebimento").select2({
  theme: "bootstrap-5",
  dropdownParent: $("#ano_recebimento").parent(),
  placeholder: "Selecione o Ano rotário desejado",
  allowClear: true,
  ajax: {
    url: "includes/busca_ano.php",
    dataType: "json",
    processResults: function (data) {
      return {
        results: $.map(data.data, function (item) {
          return {
            id: item.id,
            text: item.ano
          };
        }),
      };
    },
  },
});

let tabela_recebimentos = $("#recebimento_mensalidades").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  processing: true,
  ajax: {
    url: 'includes/busca_mensalidades_recebimento.php',
    type: 'POST',
    data: function (d) {
      d.status = $('#status_mensalidade').val();
      d.ano = $('#ano_recebimento').val();
    }
  },
  columns: [
    {
      data: "id_pagamento",
    },
    {
      data: "nome",
    },
    {
      data: "mes_referencia",
    },
    {
      data: "data_pagamento",
    },
    {
      data: "valor",
      render: function (data, type, row) {
        let valor = parseFloat(data);
        if (isNaN(valor)) return data;
        return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
      }
    },
    {
      data: "status",
      render: function (data, type, row) {
        let classe = "";
        let texto = "";

        switch (data) {
          case "p":
            texto = "Pago";
            classe = "success";
            break;
          case "a":
            texto = "Em aberto"
            classe = "warning";
            break;
          case "i":
            texto = "Isento"
            classe = "secondary";
            break;
          case "e":
            texto = "Em análise"
            classe = "primary";
            break;
          case "r":
            texto = "Recusado"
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
      render: function (data, type, row) {
        let botoes = ``;
        if (row.status === "e") {
          botoes += `
        <button class="btn btn-sm btn-info m-1" onclick="varificarPagamento('${row.id_pagamento}')">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <button class="btn btn-sm btn-danger m-1" onclick="excluirMensalidade('${row.id_pagamento}')">
          <i class="fa-solid fa-trash-can"></i>
        </button>
      `;
        } else if (row.status === "p") {
          botoes += `
        <button class="btn btn-sm btn-primary m-1" onclick="verComprovante('${row.id_pagamento}')">
          <i class="fa fa-file-invoice"></i>
        </button>
      `;
        } else if (row.status === "i" || row.status === "a") {
          botoes += `
        <button class="btn btn-sm btn-danger m-1" onclick="excluirMensalidade('${row.id_pagamento}')">
          <i class="fa-solid fa-trash-can"></i>
        </button>
      `;
        }
        return botoes;
      },
    },
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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



$('#ano_recebimento').on('change', function () {
  if ($('#ano_recebimento').val() != "" || $('#status_mensalidade').val() != "") {
    tabela_recebimentos.ajax.reload();
  }
});
$('#status_mensalidade').on('change', function () {
  if ($('#ano_recebimento').val() != "" || $('#status_mensalidade').val() != "") {
    tabela_recebimentos.ajax.reload();
  }
});

excluirMensalidade = (id_pagamento) => {
  Swal.fire({
    title: "Deseja excluir essa mensalidade ?",
    showCancelButton: true,
    confirmButtonText: "Excluir",
    denyButtonText: `Don't save`,
    confirmButtonColor: "#dc3545",
    icon: "question",
  }).then((result) => {
    const formData = new FormData();
    formData.append("acao", "deletar");
    formData.append("id_pagamento", id_pagamento);

    if (result.isConfirmed) {
      $.ajax({
        url: "includes/acoes_pagamento.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resposta) {
          if (resposta.status === "erro") {
            Swal.fire("", resposta.mensagens, "warning");
            return false;
          } else if (resposta.status === "success") {
            Swal.fire("", resposta.mensagens, "success").then(function () {
              window.location = "recebimentos.php";
            });
          } else {
            Swal.fire(
              "",
              "Ocorreu um erro na execução do processo.",
              "warning"
            );
            return false;
          }
        },
        error: function (xhr, status, error) {
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        },
      });
    }
  });
}

cadastrarMensalidade = () => {
  $('#meuModalLabel').html('Criar Mensalidade');
  $("#conteudoModalXl").html("Carregando...");
  var url = "includes/criar_mensalidade.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalXl"));
  modal.show();

  $.get(url, function (data) {
    $("#conteudoModalXl").html(data);
  }).fail(function () {
    $("#conteudoModalXl").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
}

gerarMensalidade = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("cadastro_mensalidade");
    const formData = new FormData(form);

    formData.append("acao", "gerar_mensalidade");
    $.ajax({
      url: "includes/acoes_pagamento.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "recebimentos.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        console.log(error)
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  }
}

varificarPagamento = (id_pagamento) => {
  $('#meuModalLabel').html('Pagamento N° ' + id_pagamento);
  $("#conteudoModalXl").html("Carregando...");
  var url = "includes/verificar_pagamento.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModalXl"));
  modal.show();

  $.get(url + "?id=" + encodeURIComponent(id_pagamento), function (data) {
    $("#conteudoModalXl").html(data);
  }).fail(function () {
    $("#conteudoModalXl").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
}

aprovarPagamento = (id_pagamento) => {
  const formData = new FormData();
  formData.append("acao", "aceitar_pagamento");
  formData.append("id_pagamento", id_pagamento);

  $.ajax({
    url: "includes/acoes_pagamento.php",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function (resposta) {
      if (resposta.status === "erro") {
        Swal.fire("", resposta.mensagens, "warning");
        return false;
      } else if (resposta.status === "success") {
        Swal.fire("", resposta.mensagens, "success").then(function () {
          window.location = "recebimentos.php";
        });
      } else {
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      }
    },
    error: function (xhr, status, error) {
      Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
      return false;
    },
  });
}

recusarPagamento = (id_pagamento) => {
  const divObs = $('#div-observacao');

  if (divObs.hasClass('d-none')) {
    divObs.removeClass('d-none');
    $('#btn-aceitar').addClass('d-none');
    $('#btn-recusar').html('Confirmar Recusa');
    return;
  }

  if (!divObs.hasClass('d-none') && $('#observacao').val() != "") {


    var obs = $('#observacao').val();
    const formData = new FormData();
    formData.append("acao", "recusar_pagamento");
    formData.append("observacao", obs);
    formData.append("id_pagamento", id_pagamento);

    $.ajax({
      url: "includes/acoes_pagamento.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        if (resposta.status === "erro") {
          Swal.fire("", resposta.mensagens, "warning");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "recebimentos.php";
          });
        } else {
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        }
      },
      error: function (xhr, status, error) {
        Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
        return false;
      },
    });
  } else {
    Swal.fire("", "Favor preencher a Justificativa da Recusa.", "warning");
  }
}


verComprovante = (id) => {

  const formData = new FormData();
  formData.append("id_pagamento", id);

  $.ajax({
    url: "includes/gerar_comprovante.php",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function (resposta) {
      console.log(resposta);
      if (resposta.status === "erro") {
        Swal.fire("", resposta.mensagens, "warning");
        return false;
      } else if (resposta.status === "success") {
        var $link = $('<a>')
          .attr('href', 'documentos/recibos_mensalidades/' + id + '.pdf')
          .attr('download', 'Recibo.pdf')
          .appendTo('body');

        $link[0].click();

        $link.remove();
      } else {
        Swal.fire("", "Ocorreu um erro ao visualizar o comprovante.", "warning");
        return false;
      }
    },
    error: function (xhr, status, error) {
      Swal.fire("", "Ocorreu um erro ao visualizar o comprovante.", "warning");
      return false;
    },
  });

}

verRecusa = (recusa) => {
  Swal.fire("", "Pagamento recusado justificativa: " + recusa, "warning");
}

//#############################################################
//*************************************************************
//*************************************************************
//*************************************************************
//***********          INÍCIO     REUNIÕES         ************
//*************************************************************
//*************************************************************
//*************************************************************
//#############################################################

$("#dados_reunioes").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  ajax: {
    url: "includes/busca_reunioes.php",
    type: "POST"
  },
  columns: [
    {
      data: "titulo",
    },
    {
      data: "data_reuniao",
    },
    {
      data: "horario_reuniao",
    },
    {
      data: "local",
    },
    {
      data: "periodicidade",
    },
    {
      data: null,
      orderable: false,
      searchable: false,
      render: function (data, type, row) {
        let botoes = `<button class="btn btn-sm btn-warning m-1" onclick="editarReuniao('${row.id}')">
              <i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-danger m-1" onclick="deletarReuniao('${row.id}')">
              <i class="fa fa-trash-can"></i></button>`;

        if (row.ata != null && row.ata != '') {
          botoes += `
            <button class="btn btn-sm btn-info m-1" onclick="baixarAta('${row.id}')">
              <i class="fa-solid fa-file-arrow-down"></i></button>
        
      `;
        }
        return botoes;
      },
    },
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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


inicioCadastrarReuniao = () => {

  window.location = "cadastro_reunioes.php";

}

montarCkeditorAta = () => {
  const editor1 = new CKSource.EditorWatchdog();

  window.editor1 = editor1;

  editor1.setCreator((element, config) => {
    config = {
      removePlugins: ["Title"],
      mediaEmbed: {
        previewsInData: true,
      },

    };

    return CKSource.Editor.create(element, config).then((editor) => {
      return editor;
    });
  });

  editor1.setDestructor((editor) => {
    return editor.destroy();
  });

  editor1.on("error", handleSampleError);

  editor1
    .create(document.querySelector("#ata_reuniao"), {})
    .catch(handleSampleError);

  function handleSampleError(error) {
    const issueUrl = "https://github.com/ckeditor/ckeditor5/issues";

    const message = [
      "Oops, something went wrong!",
      `Please, report the following error on ${issueUrl} with the build id "plpig672r1fz-348pvlteylan" and the error stack trace:`,
    ].join("\n");

    console.error(message);
    console.error(error);
  }
};

montarCkeditorPauta = () => {
  const editor2 = new CKSource.EditorWatchdog();

  window.editor2 = editor2;

  editor2.setCreator((element, config) => {
    config = {
      removePlugins: ["Title"],
      mediaEmbed: {
        previewsInData: true,
      },
    };

    return CKSource.Editor.create(element, config).then((editor) => {
      return editor;
    });
  });

  editor2.setDestructor((editor) => {
    return editor.destroy();
  });

  editor2.on("error", handleSampleError);

  editor2
    .create(document.querySelector("#pauta_reuniao"), {})
    .catch(handleSampleError);

  function handleSampleError(error) {
    const issueUrl = "https://github.com/ckeditor/ckeditor5/issues";

    const message = [
      "Oops, something went wrong!",
      `Please, report the following error on ${issueUrl} with the build id "plpig672r1fz-348pvlteylan" and the error stack trace:`,
    ].join("\n");

    console.error(message);
    console.error(error);
  }
};

$("#presentes_reuniao").DataTable({
  columnDefs: [
    { className: 'text-start', targets: '_all' }
  ],
  ajax: {
    url: "includes/busca_membros.php",
    type: "POST",
    dataSrc: function (json) {
      return json.data.filter(function (row) {
        return row.status !== "Desligado";
      });
    },
  },
  columns: [
    {
      data: "nome",
    },
    {
      data: "status",
      render: function (data, type, row) {
        let classe = "";

        switch (data) {
          case "Ativo":
            classe = "success";
            break;
          case "Afastado":
            classe = "secondary";
            break;
          case "Convidado":
            classe = "info";
            break;
          default:
            classe = "light";
        }

        return `<span class="badge text-bg-${classe}">${data}</span>`;
      },
    },
    {
      data: null,
      orderable: false,
      searchable: false,
      render: function (data, type, row) {

        if (row.status == "Afastado") {
          return `
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="switchCheckChecked" disabled style="width:50px; height:25px;">
          </div>                                   
          `;
        } else {
          return `
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="presentes[]" style="width:50px; height:25px;" value="${row.id}">
          </div>                                   
          `;
        }
      },
    },
  ],
  language: {
    sProcessing: "Processando...",
    sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "Não foram encontrados resultados",
    sEmptyTable: "Sem dados disponíveis nesta tabela",
    sInfo:
      "Mostrando registros de _START_ a _END_ em um total de _TOTAL_ registros",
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

cadastraReuniao = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("form_reuniao");
    const formData = new FormData(form);
    const conteudoEditor2 = editor2.editor;
    let pauta = conteudoEditor2.getData();

    const conteudoEditor1 = editor1.editor;
    let ata = conteudoEditor1.getData();
    if (ata === '<p>&nbsp;</p>' || ata === '<p></p>') {
      ata = '';
    }
    if (pauta === '<p>&nbsp;</p>' || pauta === '<p></p>') {
      pauta = '';
    }
    formData.append("pauta", pauta);
    formData.append("ata", ata);
    formData.append("acao", "cadastrar");
    $.ajax({
      url: "includes/acoes_reuniao.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "error");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "reunioes.php";
          });
        } else if (resposta.status === "warning") {
          Swal.fire("", resposta.mensagens, "warning").then(function () {
            window.location = "reunioes.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "error");
          return false;
        }
      },
      error: function (xhr, status, error) {
        console.log(error)
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "error");
        return false;
      },
    });
  }
}

mudaModeloAta = (id) => {
  $.ajax({
    url: "includes/busca_modelo_documento.php?id=" + id + "",
    type: "GET",
    processData: false,
    contentType: false,
    success: function (resposta) {

      const editor = window.editor1.editor;

      if (!editor) {
        console.warn("Editor ainda não está pronto.");
        return;
      }
      editor.setData('');
      editor.model.change(writer => {
        const viewFragment = editor.data.processor.toView(resposta);
        const modelFragment = editor.data.toModel(viewFragment);
        editor.model.insertContent(modelFragment, editor.model.document.selection);
      });

    },
    error: function (xhr, status, error) {
      Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
      return false;
    },
  });
};

deletarReuniao = (id_reuniao) => {
  Swal.fire({
    title: "Deseja excluir Reunião ?",
    showCancelButton: true,
    confirmButtonText: "Excluir",
    denyButtonText: `Don't save`,
    confirmButtonColor: "#dc3545",
    icon: "question",
  }).then((result) => {
    const formData = new FormData();
    formData.append("acao", "deletar");
    formData.append("id_reuniao", id_reuniao);

    if (result.isConfirmed) {
      $.ajax({
        url: "includes/acoes_reuniao.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resposta) {
          if (resposta.status === "erro") {
            Swal.fire("", resposta.mensagens, "warning");
            return false;
          } else if (resposta.status === "success") {
            Swal.fire("", resposta.mensagens, "success").then(function () {
              window.location = "reunioes.php";
            });
          } else {
            Swal.fire(
              "",
              "Ocorreu um erro na execução do processo.",
              "warning"
            );
            return false;
          }
        },
        error: function (xhr, status, error) {
          Swal.fire("", "Ocorreu um erro na execução do processo.", "warning");
          return false;
        },
      });
    }
  });
}
$("#ano_reuniao").select2({
  theme: "bootstrap-5",
  dropdownParent: $("#ano_reuniao").parent(),
  placeholder: "Selecione o Ano rotário desejado",
  allowClear: true,
  ajax: {
    url: "includes/busca_ano.php",
    dataType: "json",
    processResults: function (data) {
      return {
        results: $.map(data.data, function (item) {
          return {
            id: item.id,
            text: item.ano
          };
        }),
      };
    },
  },
});

baixarAta = (id) => {
  var $link = $('<a>')
    .attr('href', 'documentos/ata/' + id + '.pdf')
    .attr('download', 'Ata.pdf')
    .appendTo('body');

  $link[0].click();

  $link.remove();
}

editarReuniao = (id_reuniao) => {
  $("#conteudoModal").html("Carregando...");
  var url = "includes/edita_reuniao.php";

  var modal = new bootstrap.Modal(document.getElementById("meuModal"));
  modal.show();

  $.get(url + "?id=" + encodeURIComponent(id_reuniao), function (data) {
    $("#conteudoModal").html(data);
  }).fail(function () {
    $("#conteudoModal").html(
      '<div class="alert alert-danger">Erro ao carregar conteúdo.</div>'
    );
  });
};

atualizarReuniao = () => {
  if (validarCadastro()) {
    $("#btn-cadastro").attr("disabled", true);
    $("#btn-cadastro").html(
      '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span class="visually-hidden" role="status">Cadastrando...</span>'
    );

    const form = document.getElementById("form_reuniao");
    const formData = new FormData(form);
    const conteudoEditor2 = editor2.editor;
    let pauta = conteudoEditor2.getData();

    const conteudoEditor1 = editor1.editor;
    let ata = conteudoEditor1.getData();
    if (ata === '<p>&nbsp;</p>' || ata === '<p></p>') {
      ata = '';
    }
    if (pauta === '<p>&nbsp;</p>' || pauta === '<p></p>') {
      pauta = '';
    }
    formData.append("pauta", pauta);
    formData.append("ata", ata);
    formData.append("acao", "atualizar");
    $.ajax({
      url: "includes/acoes_reuniao.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        console.log(resposta);
        if (resposta.status === "erro") {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", resposta.mensagens, "error");
          return false;
        } else if (resposta.status === "success") {
          Swal.fire("", resposta.mensagens, "success").then(function () {
            window.location = "reunioes.php";
          });
        } else if (resposta.status === "warning") {
          Swal.fire("", resposta.mensagens, "warning").then(function () {
            window.location = "reunioes.php";
          });
        } else {
          $("#btn-cadastro").attr("disabled", false);
          $("#btn-cadastro").html("Cadastrar");
          Swal.fire("", "Ocorreu um erro na execução do processo.", "error");
          return false;
        }
      },
      error: function (xhr, status, error) {
        console.log(error)
        $("#btn-cadastro").attr("disabled", false);
        $("#btn-cadastro").html("Cadastrar");
        Swal.fire("", "Ocorreu um erro na execução do processo.", "error");
        return false;
      },
    });
  }
}

//#############################################################
//*************************************************************
//*************************************************************
//*************************************************************
//***********          INÍCIO     RELATÓRIOS       ************
//*************************************************************
//*************************************************************
//*************************************************************
//#############################################################

buscaRelatorios = () => {
  $.ajax({
    url: "includes/busca_relatorios.php",
    type: "GET",
    success: function (resposta) {
      $('#relatorios').html(resposta);
    },
    error: function (xhr, status, error) {
      let erro = "<h6>Ocorreu um erro ao buscar relatórios.</h6>"
      $('#relatorios').html(erro);
    },
  });
}

gerarRelatorio = (relatorio) => {
  const modal = new bootstrap.Modal($('#modalRelatorio'));

  const id = $(relatorio).data('id');
  const temParam = $(relatorio).data('param');

  $('#parametros-area').html('');
  $('#resultado-area').html('');
  $('#btnConfirmar').addClass('d-none');

  if (temParam) {
    $.post('includes/parametros.php', { id: id }, function (html) {
      $('#parametros-area').html(html);
      $("#ano_relatorio").select2({
        theme: "bootstrap-5",
        dropdownParent: $("#ano_relatorio").parent(),
        placeholder: "Selecione o Ano rotário desejado",
        allowClear: true,
        ajax: {
          url: "includes/busca_ano.php",
          dataType: "json",
          processResults: function (data) {
            return {
              results: $.map(data.data, function (item) {
                return {
                  id: item.id,
                  text: item.ano
                };
              }),
            };
          },
        },
      });
      $("#associado_relatorio").select2({
        theme: "bootstrap-5",
        dropdownParent: $("#associado_relatorio").parent(),
        placeholder: "Selecione o Associado desejado",
        allowClear: true,
        ajax: {
          url: "includes/busca_membros.php",
          dataType: "json",
          processResults: function (data) {
            return {
              results: $.map(data.data, function (item) {
                return {
                  id: item.id,
                  text: item.nome
                };
              }),
            };
          },
        },
      });
      $('#btnConfirmar').removeClass('d-none').off().click(function () {
        const dados = $('#formParametros').serialize() + '&id=' + id;
        $.post('includes/gerar.php', dados, function (retorno) {
          $('#resultado-area').html(retorno);
        });
      });
      modal.show();
    });
  } else {
    $.post('includes/gerar.php', { id: id }, function (retorno) {
      $('#parametros-area').html('');
      $('#resultado-area').html(retorno);
      modal.show();
    });
  }

}

gerarPdf = () => {
  var conteudo = $('#resultado').html();
  $.ajax({
    url: 'includes/gerar_pdf.php',
    type: 'POST',
    data: { html: conteudo },
    xhrFields: {
      responseType: 'blob'
    },
    success: function (blob) {
      var url = window.URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = 'relatorio.pdf';
      document.body.appendChild(a);
      a.click();
      a.remove();
    }
  });
}