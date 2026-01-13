<?php include("includes/cabecalho.php"); ?>


<div class="row">
    <div class="col-md-12">
        <h3 class="page-title">Cadastro de Membro</h3>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-12">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-secondary mb-3" onclick="window.location.href='membros.php'"><i class="fa-solid fa-chevron-left"></i></button>
                    </div>
                </div>
                <form name="membro" id="membro" method="post">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control teste" id="nome" name="nome" placeholder="Nome Completo" autocomplete="off">
                                <label for="nome">Nome Completo</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control teste" id="email" name="email" placeholder="nome@email.com.br" autocomplete="off">
                                <label for="email">E-mail</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control teste" id="data_nascimento" name="data_nascimento" placeholder="Data de Nascimento" autocomplete="off" max="<?php print date("Y-m-d"); ?>">
                                <label for="data_nascimento">Data de Nascimento</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-floating mb-3">
                                <select class="form-select teste" id="tipo_pagamento" aria-label="Tipo de Pagamento" name="tipo_pagamento">
                                    <option value="" selected>Selecione</option>
                                    <option value="a">Anual</option>
                                    <option value="m">Mensal</option>
                                    <option value="i">Isento</option>
                                </select>
                                <label for="tipo_pagamento">Tipo de Pagamento</label>
                            </div>
                        </div>                        
                        <div class="col-md-2">
                            <div class="form-floating mb-3">
                                <select class="form-select teste" id="sexo" aria-label="Sexo" name="sexo">
                                    <option value="" selected>Selecione</option>
                                    <option value="m">Masculino</option>
                                    <option value="f">Feminino</option>
                                </select>
                                <label for="sexo">Sexo</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-floating mb-3">
                                <select class="form-select teste" id="status" aria-label="Status" name="status">
                                    <option value="" selected>Selecione</option>
                                    <option value="a">Ativo(a)</option>
                                    <option value="d">Desligado(a)</option>
                                    <option value="f">Afastado(a)</option>
                                    <option value="c">Convidado(a)</option>
                                </select>
                                <label for="status">Status</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control teste" id="senha" name="senha" placeholder="Senha provisória" autocomplete="off">
                                <label for="senha">Senha provisória</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control teste" id="confirma_senha" name="confirma_senha" placeholder="Confirmação senha provisória" autocomplete="off">
                                <label for="confirma_senha">Confirmação senha provisória</label>
                            </div>
                        </div>
						<div class="d-flex align-items-center">
                        <div class="col-md-1 text-start d-grid d-md-block">
                            <button type="button" class="btn btn-primary" onclick="cadastraPessoa()" id="btn-cadastro">Cadastrar</button>
                        </div>
						<div class="col-md-11">
							<div class="form-check">
							  <input class="form-check-input" type="checkbox" value="s" id="troca_senha" name="troca_senha" checked>
							  <label class="form-check-label" for="troca_senha">
								Alterar senha no próximo acesso.
							  </label>
							</div>						
						</div>
						</div>	
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("includes/rodape.php"); ?>