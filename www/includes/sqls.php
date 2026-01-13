<?php

$query_login = "SELECT 
                        pessoa.*,
                        GROUP_CONCAT(cargo.cargo ORDER BY cargo.cargo SEPARATOR ',') AS cargos
                    FROM 
                        pessoa
                    INNER JOIN 
                        cargo_pessoa ON pessoa.id = cargo_pessoa.id_pessoa
                    INNER JOIN 
                        cargo ON cargo_pessoa.id_cargo = cargo.id
                    WHERE 
                        pessoa.email = ?
                        AND cargo_pessoa.ativo = 's'
                        AND cargo.ativo = 's'
                    GROUP BY 
                        pessoa.id, pessoa.nome;";

$query_membros_geral = "SELECT 
                        id,
                        nome,
                        email,
                        CASE
                            WHEN status = 'a' THEN 'Ativo'
                            WHEN status = 'f' THEN 'Afastado'
                            WHEN status = 'd' THEN 'Desligado'
                            WHEN status = 'c' THEN 'Convidado'
                            ELSE ''
                        END as status
                    FROM 
                        pessoa
                    GROUP BY 
                        pessoa.id, pessoa.nome;";

$query_cargos_geral = "SELECT                         
                        id,
                        CONCAT(UCASE(LEFT(cargo, 1)), LCASE(SUBSTRING(cargo, 2))) AS cargo,
                            CASE
                                WHEN ativo = 's' THEN 'Ativo'
                                ELSE 'Inativo'
                            END as status_cargo,
                            CASE
                                WHEN multiusuario = 's' THEN 'Sim'
                                ELSE 'Não'
                            END as multiusuario                             
                        FROM cargo;";

$query_ano_geral = "SELECT                         
                        id,
                        ano,
                        lema,
                        CONCAT('R$ ' , valor_mensalidade) as valor_mensalidade,
                            CASE
                                WHEN ativo = 's' THEN 'Ativo'
                                ELSE 'Inativo'
                            END as status_ano
                        FROM ano_rotario;";

$query_permissoes = "SELECT permissao.nome_pagina, permissao.pagina_acesso, permissao.icone 
                        FROM permissao_cargo
                        INNER JOIN cargo
                        ON cargo.id = permissao_cargo.id_cargo
                        INNER JOIN cargo_pessoa
                        ON cargo.id = cargo_pessoa.id_cargo
                        INNER JOIN permissao
                        ON permissao.id = permissao_cargo.id_permissao
                        INNER JOIN pessoa
                        ON pessoa.id = cargo_pessoa.id_pessoa
                        WHERE pessoa.id = ?
                        AND pessoa.status = 'a'
                        AND cargo.ativo = 's'
                        AND cargo_pessoa.ativo = 's'
                        GROUP BY permissao.nome_pagina, permissao.pagina_acesso, permissao.icone";

$query_quantidade_status = "SELECT COUNT(*) as total FROM `pessoa` WHERE status IN (?,?,?,?);";

$query_cargos_ativos = "SELECT * FROM cargo WHERE ativo = 's'";

$query_verifica_membro = "SELECT * FROM pessoa WHERE (nome = ? OR email = ?)";

$query_verifica_cargo = "SELECT * FROM cargo WHERE cargo = ?";

$query_cargo = "SELECT * FROM cargo WHERE id = ?";

$query_ano = "SELECT * FROM ano_rotario WHERE id = ?";

$query_data = "SELECT
                    id,
                    DAY(data) as dia, 
                    MONTH(data) as mes,
                    descricao
                FROM
                    datas_comemorativas
                WHERE id = ?";

$insere_membro = "INSERT INTO pessoa (nome,email,senha,troca_senha,sexo,dt_nascimento,status, tipo_pagamento) VALUE (?,?,?,?,?,?,?,?)";

$insere_cargo = "INSERT INTO cargo (cargo, ativo, multiusuario) VALUES (?, ?, ?);";

$query_dados_membro = "SELECT 
                        pessoa.id,
                        pessoa.nome,
                        pessoa.email,
                        pessoa.dt_nascimento,
                        pessoa.tipo_pagamento,
						pessoa.troca_senha,
                        CASE
                            WHEN pessoa.sexo = 'm' THEN 'Masculino'
                            WHEN pessoa.sexo = 'f' THEN 'Feminino'
                            ELSE ''
                        END as sexo,
                        CASE
                            WHEN pessoa.status = 'a' THEN 'Ativo'
                            WHEN pessoa.status = 'f' THEN 'Afastado'
                            WHEN pessoa.status = 'd' THEN 'Desligado'
                            WHEN pessoa.status = 'c' THEN 'Convidado'
                            ELSE ''
                        END as status_membro,
                        pessoa.status,
                        GROUP_CONCAT(cargo.id ORDER BY cargo.id SEPARATOR ';') AS cargos
                    FROM 
                        pessoa
                    INNER JOIN 
                        cargo_pessoa ON pessoa.id = cargo_pessoa.id_pessoa
                    INNER JOIN 
                        cargo ON cargo_pessoa.id_cargo = cargo.id
                    WHERE 
                        pessoa.id = ?
                        AND cargo_pessoa.ativo = 's'";

$query_cargo_pessoa = "SELECT 
                            cargo_pessoa.*,
                            cargo.cargo
                        FROM 
                            cargo_pessoa
                        INNER JOIN 
                            cargo ON cargo_pessoa.id_cargo = cargo.id   
                        WHERE 
                            id_cargo = ? 
                        AND id_pessoa = ?
                        AND cargo_pessoa.ativo = 's'";

$query_cargo_ativo_pessoa = "SELECT 
                                cargo.id,
                                cargo.cargo,
                                CASE 
                                    WHEN cargo_pessoa.id_pessoa IS NOT NULL THEN 'S' 
                                    ELSE 'N' 
                                END AS vinculado
                            FROM cargo
                            LEFT JOIN cargo_pessoa
                                ON cargo.id = cargo_pessoa.id_cargo 
                            AND cargo_pessoa.id_pessoa = ?";

$query_deleta_membro = "DELETE FROM pessoa WHERE id = ?";

$query_atualiza_pessoa = "UPDATE pessoa SET nome = ?, email = ?, sexo = ?, dt_nascimento = ?, status = ?, troca_senha = ?  WHERE id = ?";

$query_atualiza_pessoa_senha = "UPDATE pessoa SET nome = ?, email = ?, sexo = ?, dt_nascimento = ?, status = ?, senha = ?, troca_senha = ?  WHERE id = ?";

$query_atualiza_cargo = "UPDATE cargo SET cargo = ?, ativo = ?, multiusuario = ? WHERE id = ?";

$query_atualiza_ano = "UPDATE ano_rotario SET ano = ?, lema = ?, ativo = ?, calendario_ano = ? WHERE id = ?";

$deleta_cargo_pessoa = "DELETE FROM cargo_pessoa WHERE id_pessoa = ? AND id_cargo = ?";

$insere_cargo_pessoa = "INSERT INTO cargo_pessoa SET id_pessoa = ?, id_cargo = ?, ativo = 's'";

$query_vinculo_cargo = "SELECT 
    cargo.id,
    cargo.cargo,
    cargo.multiusuario,
    CASE 
        WHEN COUNT(cargo_pessoa.id_pessoa) > 0 THEN 's'
        ELSE 'n'
    END AS possui_vinculo
FROM cargo
LEFT JOIN cargo_pessoa
    ON cargo.id = cargo_pessoa.id_cargo 
   AND cargo_pessoa.ativo = 's'
   WHERE cargo.id = ?
GROUP BY cargo.id, cargo.cargo,cargo.multiusuario;";

$deleta_cargo = "DELETE FROM cargo WHERE id = ?";

$deleta_ano = "DELETE FROM ano_rotario WHERE id = ?";

$query_permissoes_cargo = "SELECT
                                permissao.id,
                                permissao.nome_pagina,
                                permissao.pagina_acesso,
                                permissao.icone,
                                CASE
                                    WHEN permissao_cargo.id_cargo IS NOT NULL THEN 's'
                                    ELSE 'n'
                                END AS vinculado
                            FROM
                                permissao
                                LEFT JOIN permissao_cargo ON permissao_cargo.id_permissao = permissao.id
                                AND permissao_cargo.id_cargo = ?";

$deleta_permissao_cargo = "DELETE FROM permissao_cargo WHERE id_cargo = ? AND id_permissao = ?";

$insere_permissao_cargo = "INSERT INTO permissao_cargo SET id_cargo = ?, id_permissao = ?";

$query_permissao_cargo = "SELECT * FROM permissao_cargo WHERE id_cargo = ? AND id_permissao = ?";

$query_permissao_pessoa = "SELECT 1
                            FROM cargo_pessoa
                            JOIN permissao_cargo 
                                ON permissao_cargo.id_cargo = cargo_pessoa.id_cargo
                            JOIN permissao
                                ON permissao.id = permissao_cargo.id_permissao
                            WHERE cargo_pessoa.id_pessoa = ?
                            AND cargo_pessoa.ativo = 's'
                            AND permissao.pagina_acesso LIKE ?
                            LIMIT 1";

$insere_ano = "INSERT INTO ano_rotario (ano, lema, valor_mensalidade, calendario_ano, ativo) VALUES (?, ?, ?, ?, ?);";

$update_arquivo = "UPDATE modelo_documento SET folha_modelo = ? WHERE id = ?";

$query_datas = "SELECT
                    id,
                    DAY(data) as dia, 
                    CASE
                        MONTH(data)
                        WHEN 1 THEN 'Janeiro'
                        WHEN 2 THEN 'Fevereiro'
                        WHEN 3 THEN 'Março'
                        WHEN 4 THEN 'Abril'
                        WHEN 5 THEN 'Maio'
                        WHEN 6 THEN 'Junho'
                        WHEN 7 THEN 'Julho'
                        WHEN 8 THEN 'Agosto'
                        WHEN 9 THEN 'Setembro'
                        WHEN 10 THEN 'Outubro'
                        WHEN 11 THEN 'Novembro'
                        WHEN 12 THEN 'Dezembro'
                    END AS mes,
                    descricao
                FROM
                    datas_comemorativas";

$query_pilulas = "SELECT
                    id,
                    titulo,
                    semana,
                    descricao
                FROM
                    pilulas_rotarias";

$insere_data = "INSERT INTO datas_comemorativas (data, descricao) VALUES (?, ?);";

$query_atualiza_data = "UPDATE datas_comemorativas SET data = ?, descricao = ? WHERE id = ?";

$deleta_data = "DELETE FROM datas_comemorativas WHERE id = ?";

$query_pilula = "SELECT * FROM pilulas_rotarias WHERE id = ?";

$insere_pilula = "INSERT INTO pilulas_rotarias (titulo, semana, descricao) VALUES (?, ?, ?);";

$deleta_pilula = "DELETE FROM pilulas_rotarias WHERE id = ?";

$query_atualiza_pilula = "UPDATE pilulas_rotarias SET titulo = ?, semana = ?, descricao = ? WHERE id = ?";

$query_protocolos = "SELECT * FROM protocolo";

$query_modelos_documento = "SELECT * FROM modelo_documento";

$insere_modelo_documento = "INSERT INTO modelo_documento (documento, conteudo,tipo, ativo) VALUES (?, ?, ?, ?);";

$query_modelo_documento = "SELECT * FROM modelo_documento WHERE ID = ?";

$deleta_modelo = "DELETE FROM modelo_documento WHERE id = ?";

$query_atualiza_modelo = "UPDATE modelo_documento SET documento = ?, conteudo = ?, tipo = ?, ativo = ? WHERE id = ?";

$query_dados_pessoa_tag = "SELECT pessoa.nome,
                                    pessoa.email,
                                    CASE
                                        sexo
                                    WHEN 'm' THEN 'Masculino'
                                    WHEN 'f' THEN 'Feminono'
                                    ELSE 'Não definido'
                                    END as sexo,
                                    DATE_FORMAT(dt_nascimento, '%d/%m/%Y') as dt_nascimento
                            FROM pessoa
                            JOIN cargo_pessoa ON cargo_pessoa.id_pessoa = pessoa.id
                            JOIN cargo ON cargo.id = cargo_pessoa.id_cargo
                            WHERE cargo.cargo = ? 
                            AND cargo_pessoa.ativo = 'S'
                            LIMIT 1";

$query_datas_semana = "SELECT data, descricao FROM datas_comemorativas WHERE month(data) >= month(NOW()) AND DAY(data) >= DAY(NOW()) ORDER BY data LIMIT 7";

$insere_protocolo = "INSERT INTO protocolo (titulo, conteudo,tipo, data_evento) VALUES (?, ?, ?, ?);";

$query_ano_ativo = "SELECT * FROM ano_rotario WHERE ativo = 's' ORDER BY id LIMIT 1";

$deleta_protocolo = "DELETE FROM protocolo WHERE id = ?";

$query_protocolo = "SELECT * FROM protocolo WHERE ID = ?";

$query_atualiza_protocolo = "UPDATE protocolo SET titulo = ?, conteudo = ?, data_evento = ? WHERE id = ?";

$insere_pagamento_mensalidade = "INSERT INTO pagamento_mensalidade (id_pessoa, mes_referencia, id_ano_rotario, valor, status) VALUE (?,?,?,?,?)";

$query_membros_ativos = "SELECT * FROM pessoa WHERE status = 'a'";

$query_mensalidades_membro = "SELECT
    id_pagamento,
    id_pessoa,
    mes_referencia,
    id_ano_rotario,
    DATE_FORMAT(data_pagamento, '%d/%m/%Y') as data_pagamento,
    valor,
    status,
    comprovante,
    observacao
FROM
    pagamento_mensalidade
WHERE
    id_pessoa = ?
    AND id_ano_rotario = ?";

$query_mensalidades_status = "SELECT
    id_pagamento,
    id_pessoa,
    pessoa.nome,
    mes_referencia,
    id_ano_rotario,
    DATE_FORMAT(data_pagamento, '%d/%m/%Y') as data_pagamento,
    valor,
    pagamento_mensalidade.status,
    comprovante
FROM
    pagamento_mensalidade
INNER JOIN pessoa
ON pessoa.id = pagamento_mensalidade.id_pessoa    
WHERE
    pagamento_mensalidade.status = ?
    AND id_ano_rotario = ?";

$query_mensalidades_ano = "SELECT
    id_pagamento,
    id_pessoa,
    pessoa.nome,
    mes_referencia,
    id_ano_rotario,
    DATE_FORMAT(data_pagamento, '%d/%m/%Y') as data_pagamento,
    valor,
    pagamento_mensalidade.status,
    comprovante
FROM
    pagamento_mensalidade
INNER JOIN pessoa
ON pessoa.id = pagamento_mensalidade.id_pessoa    
WHERE
    id_ano_rotario = ?";

$insere_pagamento_membro = 'UPDATE pagamento_mensalidade SET data_pagamento = ?, status = ?, comprovante = ? WHERE id_pagamento = ?';

$query_mensalidade_status = "SELECT
    SUM(valor) as total
FROM
    `pagamento_mensalidade`
WHERE
    status IN (?,?,?,?)
    AND mes_referencia = ?
    AND id_ano_rotario = (SELECT id FROM ano_rotario WHERE ano_rotario.ativo = 's')";

$deleta_mensalidade = "DELETE FROM pagamento_mensalidade WHERE id_pagamento = ?";

$query_mensalidade_membro = "SELECT COUNT(*) as total FROM pagamento_mensalidade WHERE id_pessoa = ? AND id_ano_rotario = ? AND mes_referencia = ?";

$query_mensalidade_validar = "SELECT
    id_pagamento,
    id_pessoa,
    pessoa.nome,
    mes_referencia,
    id_ano_rotario,
    DATE_FORMAT(data_pagamento, '%d/%m/%Y') as data_pagamento,
    valor,
    pagamento_mensalidade.status,
    comprovante,
    observacao,
    ano
FROM
    pagamento_mensalidade
INNER JOIN pessoa
ON pessoa.id = pagamento_mensalidade.id_pessoa
INNER JOIN ano_rotario
ON ano_rotario.id = pagamento_mensalidade.id_ano_rotario    
WHERE
    id_pagamento = ?";

$update_mensalidade = "UPDATE pagamento_mensalidade SET status = ?, observacao = ? WHERE id_pagamento = ?";

$insere_protocolo = "INSERT INTO protocolo (titulo, conteudo,tipo, data_evento) VALUES (?, ?, ?, ?);";

$insere_reuniao = "INSERT INTO reuniao (numero_reuniao, titulo,data_reuniao,horario_reuniao,id_ano_rotario,local,periodicidade,pauta,id_modelo,ata) VALUES (?,?,?,?,?,?,?,?,?,?)";

$query_reunioes = "SELECT
    id,
    titulo,
    DATE_FORMAT(data_reuniao, '%d/%m/%Y') as data_reuniao,
    horario_reuniao,
    local,
    CASE periodicidade
        WHEN 's' THEN 'Semanal'
        WHEN 'm' THEN 'Mensal'
        WHEN 't' THEN 'Trimestral'
        ELSE 'Não definido'
    END as periodicidade,
    pauta,
    id_modelo,
    ata
FROM
    reuniao";

$insere_presenca = "INSERT INTO presentes_reuniao (id_reuniao,id_pessoa,presente) VALUES (?,?,?)";

$deleta_reuniao = "DELETE FROM reuniao WHERE id = ?";

$query_reuniao = "SELECT
    reuniao.*,
    ano_rotario.ano,
    modelo_documento.documento
FROM
    reuniao
INNER JOIN ano_rotario
ON reuniao.id_ano_rotario = ano_rotario.id
INNER JOIN modelo_documento
ON reuniao.id_modelo = modelo_documento.id
WHERE
    reuniao.id = ?";

$query_presenca_reuniao = "SELECT 
    pessoa.id,
    pessoa.nome,
    pessoa.status,
    CASE 
        WHEN presentes_reuniao.presente = 's' THEN 's'
        ELSE 'n'
    END AS presente
FROM pessoa
LEFT JOIN presentes_reuniao 
       ON presentes_reuniao.id_pessoa = pessoa.id
      AND presentes_reuniao.id_reuniao = ?
ORDER BY nome;";


$update_reuniao = "UPDATE reuniao SET numero_reuniao = ?, titulo = ?, data_reuniao = ?, horario_reuniao = ?, id_ano_rotario = ?, local = ?, periodicidade = ?, pauta = ?, id_modelo = ?, ata = ? WHERE id = ?";

$update_presenca = "UPDATE presentes_reuniao SET presente = ? WHERE id_pessoa = ? AND id_reuniao = ?";

$query_calendario = "SELECT calendario_ano FROM ano_rotario WHERE ativo = 's'";

$query_numero_reuniao = "SELECT max(numero_reuniao) as numero_reuniao FROM reuniao ORDER BY numero_reuniao DESC LIMIT 1";

$query_cargos_multiosuario = "SELECT * FROM cargo WHERE multiusuario = 'n' AND ativo = 's'";

$query_recibo_ativo = "SELECT * FROM modelo_documento WHERE tipo = 'm' AND ativo = 's' LIMIT 1";

$query_relatorios = "SELECT * FROM relatorios";

$query_faltas_mes = "SELECT 
    p.id AS id_pessoa,
    p.nome,
    r.id AS id_reuniao,
    r.numero_reuniao,
    r.titulo,
    r.data_reuniao,
    pr.presente
FROM pessoa p
INNER JOIN presentes_reuniao pr ON pr.id_pessoa = p.id
INNER JOIN reuniao r ON r.id = pr.id_reuniao
WHERE pr.presente = 'n'
AND MONTH(data_reuniao) = ?
AND r.id_ano_rotario = ?
ORDER BY p.nome, r.data_reuniao;";

$query_faltas_semestrais = "SELECT 
    p.id AS id_pessoa,
    p.nome,
    r.id AS id_reuniao,
    r.numero_reuniao,
    r.titulo,
    r.data_reuniao,
    pr.presente
FROM pessoa p
INNER JOIN presentes_reuniao pr ON pr.id_pessoa = p.id
INNER JOIN reuniao r ON r.id = pr.id_reuniao
WHERE 
    (pr.presente = 'n')
    AND r.data_reuniao >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    AND r.id_ano_rotario = ?
ORDER BY 
    p.nome, 
    r.data_reuniao;";

$query_faltas_ano = "SELECT 
    p.id AS id_pessoa,
    p.nome,
    r.id AS id_reuniao,
    r.numero_reuniao,
    r.titulo,
    r.data_reuniao,
    pr.presente
FROM pessoa p
INNER JOIN presentes_reuniao pr ON pr.id_pessoa = p.id
INNER JOIN reuniao r ON r.id = pr.id_reuniao
WHERE 
    (pr.presente = 'n')
    AND r.id_ano_rotario = ?
ORDER BY 
    p.nome, 
    r.data_reuniao;";

$query_mensalidades_pendentes_ano = "SELECT 
  p.id AS id_pessoa,
  p.nome,
  pm.mes_referencia,
  pm.valor,
  pm.status,
  ar.ano
FROM pagamento_mensalidade pm
JOIN pessoa p ON p.id = pm.id_pessoa
JOIN ano_rotario ar ON ar.id = pm.id_ano_rotario
WHERE pm.id_ano_rotario = ?
  AND pm.status IN ('a','e','r')
ORDER BY p.nome, pm.mes_referencia";


$query_mensalidades_membro_geral = "SELECT 
    p.nome,
    pm.id_ano_rotario,
    ar.ano,
    pm.mes_referencia,
    pm.status,
    pm.valor,
    pm.data_pagamento
FROM pagamento_mensalidade pm
INNER JOIN ano_rotario ar ON pm.id_ano_rotario = ar.id
INNER JOIN pessoa p ON pm.id_pessoa = p.id
WHERE pm.id_pessoa = ?
ORDER BY ar.id DESC, pm.mes_referencia ASC;";

$query_mensalidade_mes_ano = "SELECT 
    p.nome,
    ar.ano,
    pm.mes_referencia,
    pm.data_pagamento,
    pm.valor,
    pm.status
FROM pagamento_mensalidade pm
INNER JOIN pessoa p ON p.id = pm.id_pessoa
INNER JOIN ano_rotario ar ON ar.id = pm.id_ano_rotario
WHERE pm.id_ano_rotario = ?
  AND pm.mes_referencia = ?
ORDER BY p.nome ASC;";

$query_membros_status = "SELECT * FROM pessoa WHERE status = ?";

$query_membros_idade = "SELECT id,
    nome,
    dt_nascimento,
    sexo,
    TIMESTAMPDIFF(YEAR, dt_nascimento, CURDATE()) AS idade FROM pessoa ORDER BY idade DESC";


$query_membros_sexo = "SELECT 
        id,
        nome,
        sexo,
        dt_nascimento,
        email,
        status
    FROM pessoa
    ORDER BY sexo ASC, nome ASC";

$update_senha = "UPDATE pessoa SET senha = ?, troca_senha = 'n' WHERE id = ?";

$query_membro_reuniao = "SELECT * FROM presentes_reuniao WHERE id_pessoa = ? and id_reuniao = ?";