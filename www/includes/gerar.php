<?php

include 'sqls.php';
include 'conexao.php';

function mesAno($num_mes)
{
    $num = intval($num_mes);
    $meses = [
        1 => 'Janeiro',
        2 => 'Fevereiro',
        3 => 'Março',
        4 => 'Abril',
        5 => 'Maio',
        6 => 'Junho',
        7 => 'Julho',
        8 => 'Agosto',
        9 => 'Setembro',
        10 => 'Outubro',
        11 => 'Novembro',
        12 => 'Dezembro'
    ];
    return $meses[$num] ?? '-';
}

function cabecalhoRelatorio($titulo)
{
    $data = date('d/m/Y');
    echo "<div class='d-flex justify-content-between align-items-center mb-3 border-bottom pb-2'>
            <div>
                <h5 class='card-title mb-0 text-primary'>{$titulo}</h5>
                <small class='text-muted'>Emitido em: {$data}</small>
            </div>
            <button class='btn btn-outline-primary btn-sm' onclick='gerarPdf()'>
                <i class='bi bi-printer'></i> Imprimir
            </button>
        </div>";
}

function alerta($msg)
{
    echo "<div class='alert alert-warning text-center'>{$msg}</div>";
}

function badgeStatusPagamento($status)
{
    switch ($status) {
        case 'p':
            return 'Pago';
        case 'a':
            return 'Aberto';
        case 'i':
            return 'Isento';
        case 'e':
            return 'Enviado';
        case 'r':
            return 'Recusado';
        default:
            return '-';
    }
}

function badgeStatusPessoa($status)
{
    switch (strtolower($status)) {
        case 'a':
            return 'Ativo';
        case 'd':
            return 'Desligado';
        case 'f':
            return 'Afastado';
        case 'c':
            return 'Convidado';
        default:
            return '-';
    }
}

function formatDateOrDash($date)
{
    if (!$date || $date == '0000-00-00') return '-';
    return date('d/m/Y', strtotime($date));
}


$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$mes = isset($_POST['mes']) ? intval($_POST['mes']) : '';
$ano = isset($_POST['ano_relatorio']) ? $_POST['ano_relatorio'] : '';
$status = isset($_POST['status']) ? $_POST['status'] : '';
$associado = isset($_POST['associado_relatorio']) ? intval($_POST['associado_relatorio']) : 0;


$dados_ano = [];
if ($ano !== '') {
    $resAno = mysqli_execute_query($conect, $query_ano, [$ano]);
    $dados_ano = mysqli_fetch_array($resAno);
}

$mes_nome = $mes ? mesAno($mes) : '';
?>
<div class="container my-4" id="resultado">
    <div class="card shadow-sm">
        <div class="card-body">

            <?php
            switch ($id) {
                case 1:
                    $dados = [];
                    $res = mysqli_execute_query($conect, $query_faltas_mes, [$mes, $ano]);
                    while ($row = mysqli_fetch_assoc($res)) {
                        $dados[$row['id_pessoa']]['nome'] = $row['nome'];
                        $dados[$row['id_pessoa']]['faltas'][] = [
                            'numero' => $row['numero_reuniao'],
                            'titulo' => $row['titulo'],
                            'data' => $row['data_reuniao']
                        ];
                    }

                    cabecalhoRelatorio("Relatório de Faltas - {$mes_nome} " . ($dados_ano['ano'] ?? ''));

                    if (empty($dados)) {
                        alerta('Nenhuma falta registrada.');
                        break;
                    }

                    foreach ($dados as $pessoa) {
                        echo "<div class='mb-4'>";
                        echo "<h6 class='fw-bold text-secondary mb-2'>" . htmlspecialchars($pessoa['nome']) . "</h6>";
                        if (!empty($pessoa['faltas'])) {
                            echo "<div class='table-responsive'><table class='table table-sm table-bordered align-middle mb-0'>
                        <thead class='table-light text-center'>
                            <tr><th style='width:100px;'>Reunião</th><th class='text-start'>Título</th><th style='width:150px;'>Data</th></tr>
                        </thead><tbody>";
                            foreach ($pessoa['faltas'] as $f) {
                                $data = formatDateOrDash($f['data']);
                                echo "<tr><td class='text-center'>{$f['numero']}</td><td>" . htmlspecialchars($f['titulo']) . "</td><td class='text-center'>{$data}</td></tr>";
                            }
                            echo "</tbody></table></div>";
                        }
                        echo "</div>";
                    }

                    break;
                case 2:
                    $dados = [];
                    $res = mysqli_execute_query($conect, $query_faltas_semestrais, [$ano]);
                    while ($row = mysqli_fetch_assoc($res)) {
                        $dados[$row['id_pessoa']]['nome'] = $row['nome'];
                        $dados[$row['id_pessoa']]['faltas'][] = [
                            'numero' => $row['numero_reuniao'],
                            'titulo' => $row['titulo'],
                            'data' => $row['data_reuniao']
                        ];
                    }


                    cabecalhoRelatorio('Relatório de Faltas nos últimos seis meses do ' . ($dados_ano['ano'] ?? ''));
                    if (empty($dados)) {
                        alerta('Nenhuma falta registrada.');
                        break;
                    }

                    foreach ($dados as $pessoa) {
                        echo "<div class='mb-4'>";
                        echo "<h6 class='fw-bold text-secondary mb-2'>" . htmlspecialchars($pessoa['nome']) . "</h6>";
                        if (!empty($pessoa['faltas'])) {
                            echo "<div class='table-responsive'><table class='table table-sm table-bordered align-middle mb-0'>
                        <thead class='table-light text-center'>
                            <tr><th style='width:100px;'>Reunião</th><th class='text-start'>Título</th><th style='width:150px;'>Data</th></tr>
                        </thead><tbody>";
                            foreach ($pessoa['faltas'] as $f) {
                                $data = formatDateOrDash($f['data']);
                                echo "<tr><td class='text-center'>{$f['numero']}</td><td>" . htmlspecialchars($f['titulo']) . "</td><td class='text-center'>{$data}</td></tr>";
                            }
                            echo "</tbody></table></div>";
                        }
                        echo "</div>";
                    }

                    break;
                case 3:
                    $dados = [];
                    $res = mysqli_execute_query($conect, $query_faltas_ano, [$ano]);
                    while ($row = mysqli_fetch_assoc($res)) {
                        $dados[$row['id_pessoa']]['nome'] = $row['nome'];
                        $dados[$row['id_pessoa']]['faltas'][] = [
                            'numero' => $row['numero_reuniao'],
                            'titulo' => $row['titulo'],
                            'data' => $row['data_reuniao']
                        ];
                    }


                    cabecalhoRelatorio('Relatório de Faltas no ano ' . ($dados_ano['ano'] ?? ''));
                    if (empty($dados)) {
                        alerta('Nenhuma falta registrada.');
                        break;
                    }

                    foreach ($dados as $pessoa) {
                        echo "<div class='mb-4'>";
                        echo "<h6 class='fw-bold text-secondary mb-2'>" . htmlspecialchars($pessoa['nome']) . "</h6>";
                        if (!empty($pessoa['faltas'])) {
                            echo "<div class='table-responsive'><table class='table table-sm table-bordered align-middle mb-0'>
                        <thead class='table-light text-center'>
                            <tr><th style='width:100px;'>Reunião</th><th class='text-start'>Título</th><th style='width:150px;'>Data</th></tr>
                        </thead><tbody>";
                            foreach ($pessoa['faltas'] as $f) {
                                $data = formatDateOrDash($f['data']);
                                echo "<tr><td class='text-center'>{$f['numero']}</td><td>" . htmlspecialchars($f['titulo']) . "</td><td class='text-center'>{$data}</td></tr>";
                            }
                            echo "</tbody></table></div>";
                        }
                        echo "</div>";
                    }

                    break;
                case 4:
                    $pendencias = [];
                    $res = mysqli_execute_query($conect, $query_mensalidades_pendentes_ano, [$ano]);
                    while ($row = mysqli_fetch_assoc($res)) {
                        $pendencias[$row['id_pessoa']]['nome'] = $row['nome'];
                        $pendencias[$row['id_pessoa']]['ano'] = $row['ano'];
                        $pendencias[$row['id_pessoa']]['mensalidades'][] = [
                            'mes' => $row['mes_referencia'],
                            'valor' => $row['valor'],
                            'status' => $row['status']
                        ];
                    }


                    cabecalhoRelatorio('Relatório de Mensalidades Pendentes - ' . ($dados_ano['ano'] ?? ''));
                    if (empty($pendencias)) {
                        alerta('Nenhuma mensalidade pendente encontrada.');
                        break;
                    }

                    foreach ($pendencias as $pessoa) {
                        echo "<div class='mb-4'>";
                        echo "<h5 class='text-primary mb-2'>" . htmlspecialchars($pessoa['nome']) . "</h5>";
                        echo "<div class='table-responsive'><table class='table table-sm table-bordered align-middle mb-0'>
                    <thead class='table-light'>
                        <tr><th style='width:120px;'>Mês</th><th style='width:120px;'>Status</th><th style='width:120px;'>Valor (R$)</th></tr>
                    </thead><tbody>";

                        $total = 0;
                        foreach ($pessoa['mensalidades'] as $m) {
                            $status_nome = ['a' => 'Em aberto', 'e' => 'Enviado', 'r' => 'Recusado'][$m['status']] ?? '-';
                            $total += $m['valor'];
                            echo "<tr><td>" . mesAno($m['mes']) . "</td><td>{$status_nome}</td><td>R$ " . number_format($m['valor'], 2, ',', '.') . "</td></tr>";
                        }

                        echo "<tr class='table-secondary fw-bold'><td colspan='2' class='text-end'>Total Pendente:</td><td>R$ " . number_format($total, 2, ',', '.') . "</td></tr>";
                        echo "</tbody></table></div></div>";
                    }

                    break;
                case 5:
                    $dados = [];
                    $nome_associado = '';
                    $res = mysqli_execute_query($conect, $query_mensalidades_membro_geral, [$associado]);
                    while ($row = mysqli_fetch_assoc($res)) {
                        $nome_associado = $row['nome'];
                        $dados[$row['ano']][] = $row;
                    }

                    cabecalhoRelatorio('Relatório de Mensalidade - ' . ($nome_associado ?: ''));
                    if (empty($dados)) {
                        alerta('Nenhuma mensalidade encontrada para este associado.');
                        break;
                    }

                    foreach ($dados as $anoLabel => $mensalidades) {
                        echo "<div class='card mb-4 shadow-sm'><div class='card-header'><strong>Ano Rotário:</strong> " . htmlspecialchars($anoLabel) . "</div><div class='card-body p-0'>";
                        echo "<table class='table table-striped mb-0 align-middle'><thead class='table-light'><tr><th>Mês</th><th>Status</th><th>Data Pagamento</th><th class='text-end'>Valor (R$)</th></tr></thead><tbody>";

                        $totalPago = 0;
                        foreach ($mensalidades as $m) {
                            $totalPago += ($m['status'] == 'p') ? $m['valor'] : 0;
                            $statusLabel = ($m['status'] == 'p') ? 'Pago' : (($m['status'] == 'a') ? 'Aberto' : (($m['status'] == 'i') ? 'Isento' : (($m['status'] == 'e') ? 'Enviado' : (($m['status'] == 'r') ? 'Recusado' : '-'))));
                            $data = formatDateOrDash($m['data_pagamento'] ?? $m['data_pagamento']);
                            echo "<tr><td>" . str_pad($m['mes_referencia'], 2, '0', STR_PAD_LEFT) . "</td><td>" . htmlspecialchars($statusLabel) . "</td><td>{$data}</td><td class='text-end'>" . number_format($m['valor'], 2, ',', '.') . "</td></tr>";
                        }

                        echo "</tbody><tfoot class='table-secondary fw-bold'><tr><td colspan='3' class='text-end'>Total Pago no Ano:</td><td class='text-end'>R$ " . number_format($totalPago, 2, ',', '.') . "</td></tr></tfoot></table></div></div>";
                    }

                    break;
                case 6:
                    $dados = [];
                    $totalPago = $totalAberto = $totalGeral = 0;
                    $res = mysqli_execute_query($conect, $query_mensalidade_mes_ano, [$ano, $mes]);

                    while ($row = mysqli_fetch_assoc($res)) {
                        $dados[] = $row;
                        if ($row['status'] == 'p') $totalPago += $row['valor'];
                        elseif ($row['status'] == 'a') $totalAberto += $row['valor'];
                        if ($row['status'] != 'i') $totalGeral += $row['valor'];
                    }

                    cabecalhoRelatorio("Relatório de Mensalidade - {$mes_nome} - " . ($dados_ano['ano'] ?? ''));
                    if (empty($dados)) {
                        alerta('Nenhuma mensalidade encontrada para o período informado.');
                        break;
                    }

                    echo "<div class='card shadow-sm'><div class='card-body p-0'><table class='table table-striped align-middle mb-0'><thead><tr><th>Associado</th><th>Status</th><th>Data Pagamento</th><th class='text-end'>Valor (R$)</th></tr></thead><tbody>";
                    foreach ($dados as $m) {
                        $statusLabel = ($m['status'] == 'p') ? 'Pago' : (($m['status'] == 'a') ? 'Aberto' : (($m['status'] == 'i') ? 'Isento' : (($m['status'] == 'e') ? 'Enviado' : (($m['status'] == 'r') ? 'Recusado' : '-'))));
                        $data = formatDateOrDash($m['data_pagamento'] ?? $m['data_pagamento']);
                        echo "<tr><td>" . htmlspecialchars($m['nome']) . "</td><td>" . htmlspecialchars($statusLabel) . "</td><td>{$data}</td><td class='text-end'>" . number_format($m['valor'], 2, ',', '.') . "</td></tr>";
                    }
                    echo "</tbody><tfoot class='table-secondary fw-bold'>
                <tr><td colspan='3' class='text-end'>Total Pago:</td><td class='text-end fw-bolder text-success'>R$ " . number_format($totalPago, 2, ',', '.') . "</td></tr>
                <tr><td colspan='3' class='text-end'>Total em Aberto:</td><td class='text-end fw-bolder text-warning'>R$ " . number_format($totalAberto, 2, ',', '.') . "</td></tr>
                <tr><td colspan='3' class='text-end'>Total Geral (mês):</td><td class='text-end fw-bolder text-primary'>R$ " . number_format($totalGeral, 2, ',', '.') . "</td></tr>
            </tfoot></table></div></div>";

                    break;
                case 7:
                    $dados = [];
                    $res = mysqli_execute_query($conect, $query_membros_status, [$status]);
                    while ($row = mysqli_fetch_assoc($res)) $dados[] = $row;


                    cabecalhoRelatorio('Relatório de Associados');
                    if (empty($dados)) {
                        alerta('Nenhum associado encontrado com o status informado.');
                        break;
                    }

                    echo "<div class='card shadow-sm'><div class='card-body p-0'><table class='table table-striped align-middle mb-0'><thead><tr><th>Nome</th><th>Status</th><th>Email</th><th>Data de Nascimento</th></tr></thead><tbody>";
                    foreach ($dados as $a) {
                        $nasc = formatDateOrDash($a['dt_nascimento'] ?? null);
                        $sexo = ($a['sexo'] == 'm') ? 'Masculino' : (($a['sexo'] == 'f') ? 'Feminino' : '-');
                        echo "<tr><td>" . htmlspecialchars($a['nome']) . "</td><td>" . badgeStatusPessoa($a['status']) . "</td><td>" . htmlspecialchars($a['email']) . "</td><td>{$nasc}</td></tr>";
                    }
                    echo "</tbody></table></div></div>";

                    break;

                case 8:
                    $dados = [];
                    $res = mysqli_query($conect, $query_membros_idade);
                    while ($row = mysqli_fetch_assoc($res)) $dados[] = $row;

                    cabecalhoRelatorio('Relatório de Associados (Idade)');
                    if (empty($dados)) {
                        alerta('Nenhum associado encontrado.');
                        break;
                    }

                    echo "<div class='card shadow-sm'><div class='card-body p-0'><table class='table table-striped align-middle mb-0'><thead><tr><th>Nome</th><th>Sexo</th><th>Data de Nascimento</th><th>Idade</th></tr></thead><tbody>";
                    foreach ($dados as $a) {
                        $nasc = formatDateOrDash($a['dt_nascimento'] ?? null);
                        $sexo = ($a['sexo'] == 'm') ? 'Masculino' : (($a['sexo'] == 'f') ? 'Feminino' : '-');
                        echo "<tr><td>" . htmlspecialchars($a['nome']) . "</td><td>{$sexo}</td><td>{$nasc}</td><td>" . intval($a['idade']) . "</td></tr>";
                    }
                    echo "</tbody></table></div></div>";

                    break;
                case 9:
                    $dados = [];
                    $res = mysqli_query($conect, $query_membros_sexo);
                    while ($row = mysqli_fetch_assoc($res)) $dados[$row['sexo']][] = $row;

                    cabecalhoRelatorio('Relatório de Associados (Por Sexo)');
                    if (empty($dados)) {
                        alerta('Nenhum associado encontrado.');
                        break;
                    }

                    foreach (['m' => 'Masculino', 'f' => 'Feminino'] as $code => $label) {
                        if (empty($dados[$code])) continue;
                        echo "<h5 class='mt-4 mb-2'>" . htmlspecialchars($label) . "</h5>";
                        echo "<div class='card shadow-sm mb-4'><div class='card-body p-0'><table class='table table-striped align-middle mb-0'><thead><tr><th>Nome</th><th>Status</th><th>E-mail</th><th>Data de Nascimento</th></tr></thead><tbody>";
                        foreach ($dados[$code] as $p) {
                            $nasc = formatDateOrDash($p['dt_nascimento'] ?? null);
                            echo "<tr><td>" . htmlspecialchars($p['nome']) . "</td><td>" . badgeStatusPessoa($p['status']) . "</td><td>" . htmlspecialchars($p['email']) . "</td><td>{$nasc}</td></tr>";
                        }
                        echo "</tbody></table></div></div>";
                    }

                    break;
                default:
                    alerta('Relatório não encontrado.', 'danger');
            }
            ?>

        </div>
    </div>
</div>