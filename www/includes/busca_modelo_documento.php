<?php
error_reporting(1);
ini_set('display_errors', 1);


include "sqls.php";
include "conexao.php";

extract($_GET);

if ($id != "") {

    $result_query = mysqli_execute_query($conect, $query_modelo_documento, [$id]);
    $dados_modelo = mysqli_fetch_array($result_query);
    $modelo = $dados_modelo['conteudo'];

    preg_match_all('/\{\{([\p{L}_-]+)\}\}/u', $dados_modelo['conteudo'], $matches);
    
    $tagsEncontradas = $matches[1];

    foreach ($tagsEncontradas as $tag) {
        
        if ($tag == "DATAS_COMEMORATIVAS") {

            $result_datas = mysqli_query($conect, $query_datas_semana);
            $proximasDatas = "";

            while ($dados = mysqli_fetch_array($result_datas)) {
                $dataFormatada = new DateTime($dados['data']);
                $diaSemana = strftime('%A', $dataFormatada->getTimestamp());
                $diaSemanaNew = "";
                switch ($diaSemana) {

                    case 'Thursday':
                        $diaSemanaNew = "Quinta-feira";
                        break;

                    case 'Friday':
                        $diaSemanaNew = "Sexta-feira";
                        break;

                    case 'Saturday':
                        $diaSemanaNew = "Sábado";
                        break;

                    case 'Sunday':
                        $diaSemanaNew = "Domingo";
                        break;

                    case 'Monday':
                        $diaSemanaNew = "Segunda-feira";
                        break;

                    case 'Tuesday':
                        $diaSemanaNew = "Terça-feira";
                        break;

                    case 'Wednesday':
                        $diaSemanaNew = "Quarta-feira";
                        break;
                }

                $dia = $dataFormatada->format('d');
                $descricao = $dados['descricao'];

                $proximasDatas .= $diaSemanaNew . ", Dia " . $dia . ": " . $descricao . "<br>";
            }

            $modelo = str_replace("{{{$tag}}}", $proximasDatas, $modelo);
        } else if ($tag == "PILULA") {
        } else if ($tag == "PROXIMA_REUNIAO") {

            $result_reuniao = mysqli_query($conect, $query_numero_reuniao);
            $dados_reuniao = mysqli_fetch_array($result_reuniao);
            $numero_reuniao = intval($dados_reuniao['numero_reuniao']) + 1;
            $modelo = str_replace("{{{$tag}}}", $numero_reuniao, $modelo);
        } else if ($tag == "REUNIAO_ATUAL") {

            $result_reuniao = mysqli_query($conect, $query_numero_reuniao);
            $dados_reuniao = mysqli_fetch_array($result_reuniao);
            $numero_reuniao = intval($dados_reuniao['numero_reuniao']);
            $modelo = str_replace("{{{$tag}}}", $numero_reuniao, $modelo);
        } else if ($tag == "ANO_ROTARIO") {
            $result_ano = mysqli_query($conect, $query_ano_ativo);
            $dados_ano = mysqli_fetch_array($result_ano);
            $modelo = str_replace("{{{$tag}}}", $dados_ano['ano'], $modelo);
        } else {

            list($cargoTag, $campoTag) = explode("_", $tag, 2);

            $cargoNome = strtolower($cargoTag);
            $campoNome = strtolower($campoTag);

            $result_dados_cargo_tag = mysqli_execute_query($conect, $query_dados_pessoa_tag, [$cargoNome]);
            
            $pessoa = mysqli_fetch_assoc($result_dados_cargo_tag);
            if ($pessoa && isset($pessoa[$campoNome])) {
                $modelo = str_replace("{{{$tag}}}", $pessoa[$campoNome], $modelo);
            } else {

                $modelo = str_replace("{{{$tag}}}", "[Não encontrado]", $modelo);
            }
        }
    }

    print $modelo;
    exit();
}

exit();
