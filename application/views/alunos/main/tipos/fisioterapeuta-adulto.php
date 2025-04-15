<?php

use Entities\Credenciamento;
use Helpers\List_data_helper;
use Entities\Prestador;

/**
 * @var \Entities\Prestador $prestador
 */

$this->load->helper('form');

?>

<head>
    <script src="<?= base_url() ?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/bower_components/font-awesome/css/font-awesome.min.css">
</head>

<body>
    <div class="card" style="padding: 3% 10%; margin:0!important;background:<?= GTS_CONFIG_ENV['primary_color'] ?>">
        <div class="card-header" style="background:#FFF;border-radius: 20px;border-bottom-right-radius: 0px; margin-bottom: 20em;margin-top: 3%;">
            <h4 style="margin-bottom:2%;"><i class="<?= $this->module->getFontAwesomeClass() ?>"></i> Descrição de Cargo - Fisioterapeuta UTI Adulto</h4>
            <h5> DESCRIÇÃO DE FUNÇÕES DO PRESTADOR DE SERVIÇO </h5>
            <div class="card-body card-padding">
                <div class="container">
                    <input type="hidden" name="idPrestador" id="idPrestador" value="<?= isset($prestador) ? $prestador->getId() : "" ?>">
                    <form role="form" id="formDescricao" action="<?= base_url() ?>prestador/aprovar-status-outorga/<?= $prestador->getCredenciamento()->getId() ?>" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <h6> Descrição Sumária do Cargo: </h6>
                            <p> Atender e avaliar as condições funcionais dos pacientes utilizando os protocolos é procedimentos específicos da Fisioterapia </p>
                            <h6> Principais Responsabilidades: </h6>
                            <ul>
                                <li> Efetuar o atendimento fisioterapêutico para as gestantes, puérperas e pacientes adultos no pós ou prê operatório </li>
                                <li> Seguir a rotina e os protocolos da fisioterapia através da prescrição realizada diariamente</li>
                                <li> Avaliar e reavaliar o paciente, bem como implementar o plano fisioterapeutico considerando a prescrição médica</li>
                                <li> Orientar pacientes e familiares sobre o plano terapéutico proposto, procedimentos e resultados obtidos</li>
                                <li> Ajudar na montagem e manutenção dos suportes ventilatório invasivos e não invasivos</li>
                                <li> Realizar procedimentos de aspiração das Vias aéreas sempre que haja necessidade</li>
                                <li> Realizar troca de do curativo e limpeza da traqueostomia</li>
                                <li> Auxiliar o médico nas intubações e/ou paradas cardiorespiratórias</li>
                                <li> Garantir a higiene brônquica, mantendo a permeabilidade das vias aéreas. prevenindo e reabilitando as complicações pulmonares</li>
                                <li> Reabilitar as complicações sensoriais e motoras</li>
                                <li> Troca a fixação da COT (cânula orotraqueal)</li>
                                <li> Efetuar evoluções diarias e chegar as prescrições dos atendimentos prestados, relatando ao médico responsável os resultados do plano terapeutico</li>
                                <li> Coletar os dados par aa realização das estatisticas de qualidade e contribuir na construção e atualizações dos procedimentos operatórias</li>
                                <li> Coletar a Secreção Traqueal para cultura, segundo protocolo do CCIH e prescrição médica</li>
                                <li> Executar exercicios que promovam conforto, que mantenham a capacidade funcional das pacientes</li>
                            </ul>
                            <h6> Pré Requisitos e Especificações de Carreira: </h6>
                            <h6> Experiência: </h6>
                            <p> Experiência minima de 06 meses de atuação em Fisioterapia Hospitalar e/ou Saude da Mulher </p>
                            <h6> Instruções e Especializações: </h6>
                            <ul>
                                <li> Formação Superior Completa em Fisioterapia </li>
                                <li> Desejavel Especialização Completa em Fisioterapia Respiratória, ou Fisioterapia Hospitalar ou saude da Mulher </li>
                            </ul>
                            <h6> Competências: </h6>
                            <h6> Técnicas: </h6>
                            <ul>
                                <li> Higiene brónquica </li>
                                <li> Realização de exercícios para gestante, gestantes de alto risco, puérperas </li>
                                <li> Manuseio de ventiladores mecânicos (modos ventilatórios e parâmetros) </li>
                                <li> Análise de imagem radiológica pulmonar </li>
                                <li> Informática: Word, Excel, Internet </li>
                            </ul>
                            <h6> Comportamentais: </h6>
                            <ul>
                                <li> Comunicação </li>
                                <li> Controle Emocional </li>
                                <li> Foco no Cliente </li>
                                <li> Relacionamento interpessoal </li>
                            </ul>
                            <h6> Exigências Legais Requeridas: </h6>
                            <p> CREFITO </p>
                            <h6> Segurança do Trabalho: </h6>
                            <p> Aplicável - Deve ser verificado o Programa de Prevenção de Riscos Ambientais (PPRA) Vigente. </p>
                            <h6> Risco de Exposição: </h6>
                            <p> Agente Biológico </p>
                            <h6> Equipamentos de Proteção Individual: </h6>
                            <p> Luva de Procedimento, Óculos de Segurança, Máscara N 95, Avental </p>
                            <h6> Norma Regulamentadora: </h6>
                            <p> NR - 6 /NR- 9/ NR 32 </p>

                            <?php if ($prestador->getCredenciamento()->getStatusCredenciamento() == \Entities\Credenciamento::OUTORGA) : ?>
                                <div style="text-align:center;">
                                    <input type="checkbox" name="termo_consentimento" required /> Declaro que li e concordo com as Descrições para o Cargo.
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="row text-center">
                            <div class="clearfix"></div>
                            <div class="row">
                                <a href="<?= $this->module->getUrl() ?>" class="btn btn-default m-t-10 m-l-10">Voltar</a>
                                <?php if ($prestador->getCredenciamento()->getStatusCredenciamento() == \Entities\Credenciamento::OUTORGA) : ?>
                                    <button type="submit" class="btn m-t-10 m-l-10 button-style" style="background-color: <?= GTS_CONFIG_ENV["secondary_color"] ?>; color: #FFF;font-size: 16px;" id="btnCad"> Avançar</button>
                                <?php endif; ?>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
<style>
    h6 {
        font-size: 13px !important;
    }

    #header {
        position: relative !important;
    }

    a.link-user {
        color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }

    a.link-user:hover {
        color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }

    .containerCheckbox {
        display: block;
        position: relative;
        padding-left: 35px;
        margin-bottom: 12px;
        cursor: pointer;
        font-size: 15px;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    /* Hide the browser's default checkbox */
    .containerCheckbox input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }

    /* Create a custom checkbox */
    .checkmark {
        position: absolute;
        top: 0;
        left: 0;
        height: 20px;
        width: 20px;
        background-color: #ccc;
    }

    @media (max-width: 701px) {

        .card-header,
        .anexos {
            width: 94% !important;
            margin-left: 3%;
        }

        .card-anexos {
            display: inline-block !important;
        }

        .card {
            width: 100% !important;
            padding: 3% 1% !important;
        }

        .card .card-body.card-padding,
        .container {
            padding: 0 !important;
        }
    }


    /* Create the checkmark/indicator (hidden when not checked) */
    .checkmark:after {
        content: "";
        position: absolute;
        display: none;
    }

    /* Show the checkmark when checked */
    .containerCheckbox input:checked~.checkmark:after {
        display: block;
    }
</style>