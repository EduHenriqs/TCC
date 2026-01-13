<?php include("includes/cabecalho.php"); ?>


<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Cadastro de Ano</h3>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-12">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-secondary mb-3" onclick="window.location.href='ano.php'"><i class="fa-solid fa-chevron-left"></i></button>
                    </div>
                </div>
                <form name="form_ano" id="form_ano" method="post">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-floating">
                                <input type="text" class="form-control teste" id="ano" name="ano" placeholder="Ano" autocomplete="off">
                                <label for="nome">Título do Ano</label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-floating">
                                <input type="text" class="form-control teste" id="lema" name="lema" placeholder="Lema" autocomplete="off">
                                <label for="lema">Lema</label>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="input-group mb-3">
                                <span class="input-group-text">R$</span>
                                <div class="form-floating">
                                    <input type="text" class="form-control money" id="valor_mensalidade" placeholder="Username" name="valor_mensalidade">
                                    <label for="valor_mensalidade">Valor Mensalidade</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-floating">
                                <select class="form-select teste" id="ativo" aria-label="Ativo" name="ativo">
                                    <option value="" selected>Selecione</option>
                                    <option value="s">Sim</option>
                                    <option value="n">Não</option>
                                </select>
                                <label for="ativo">Ativo</label>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="input-group mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control teste" id="calendario" name="calendario" placeholder="ID Calendário" autocomplete="off">
                                    <label for="nome">ID Calendário</label>
                                </div>
                                <span class="input-group-text" data-bs-toggle="tooltip" title="Como encontrar o ID do Calendário">
                                    <a href="documentos/buscando_calendario.mp4" target="_blank">
                                        <i class="fa-regular fa-circle-question"></i>
                                    </a>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12 text-start d-grid d-md-block">
                            <button type="button" class="btn btn-primary" onclick="cadastraAno()" id="btn-cadastro">Cadastrar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("includes/rodape.php"); ?>