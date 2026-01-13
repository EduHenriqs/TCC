<?php include("includes/cabecalho.php"); ?>


<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Cadastro de Cargos</h3>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-12">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-secondary mb-3" onclick="window.location.href='cargos.php'"><i class="fa-solid fa-chevron-left"></i></button>
                    </div>
                </div>
                <form name="cargo" id="cargo" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control teste" id="cargo" name="cargo" placeholder="Cargo" autocomplete="off">
                                <label for="nome">Cargo</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <select class="form-select teste" id="ativo" aria-label="Ativo" name="ativo">
                                    <option value="" selected>Selecione</option>
                                    <option value="s">Sim</option>
                                    <option value="n">Não</option>
                                </select>
                                <label for="ativo">Ativo</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <select class="form-select teste" id="multiusuario" aria-label="Multiusuário" name="multiusuario">
                                    <option value="" selected>Selecione</option>
                                    <option value="s">Sim</option>
                                    <option value="n">Não</option>
                                </select>
                                <label for="multiusuario">Multiusuário</label>
                            </div>
                        </div>
                        <div class="col-md-12 text-start d-grid d-md-block">
                            <button type="button" class="btn btn-primary" onclick="cadastraCargo()" id="btn-cadastro">Cadastrar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("includes/rodape.php"); ?>