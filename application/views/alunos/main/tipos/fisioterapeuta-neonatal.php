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
            <h4 style="margin-bottom:2%;"><i class="<?= $this->module->getFontAwesomeClass() ?>"></i> Descrição de Cargo - Fisioterapeuta UTI Neonatal</h4>
            <h5> DESCRIÇÃO DE FUNÇÕES DO PRESTADOR DE SERVIÇO </h5>
            <div class="card-body card-padding">
                <div class="container">
                    <input type="hidden" name="idPrestador" id="idPrestador" value="<?= isset($prestador) ? $prestador->getId() : "" ?>">
                    <form role="form" id="formDescricao" action="<?= base_url() ?>prestador/aprovar-status-outorga/<?= $prestador->getCredenciamento()->getId() ?>" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <h6> Descrição Sumária do Cargo: </h6>
                            <p> Atender e avaliar as condições funcionais dos pacientes utilizando os protocolos e procedimentos específicos da Fisioterapia </p>
                            <h6> Principais Responsabilidades: </h6>
                            <ul>
                                <li> Efetuar o atendimento fisioterapêutico para os Recém Nascidos </li>
                                <li> Seguir a rotina e o Protocolo da Fisioterapia através da Prescrição efetuada </li>
                                <li> Realizar procedimento de aspiração das vias aéreas superiores e o correto posicionamento do Recém Nascido </li>
                                <li> Auxiliar o médico nas intubações e/ou paradas cardiorespiratórias </li>
                                <li> Garantir a higiene brônquica, mantendo a permeabilidade das vias aéreas, prevenindo e reabilitando as complicações pulmonares </li>
                                <li> Reabilitar as complicações sensoriais e motoras segundo protocolos pré estabelecidos da Fisioterapia </li>
                                <li> Efetuar evoluções diáriase checar prescrições dos atendimentos prestados e dar a ciência ao médico responsável pelo paciente </li>
                                <li> Realizar as coletas de dados para a realização das estatísticas de qualidade e contribuir nas realizações e nas atualizações dos procedimentos operacionais </li>
                            </ul>
                            <h6> Pré Requisitos e Especificações de Carreira: </h6>
                            <h6> Experiência: </h6>
                            <p> Desejável mínimo de 06 meses de atuação em Neonatologia ou Pediatria Hospitalar </p>
                            <h6> Instruções e Especializações: </h6>
                            <ul>
                                <li> Formação Superior Completa em Fisioterapia </li>
                                <li> Desejável especialização completa em Fisioterapia Respiratória e áreas afins </li>
                            </ul>
                            <h6> Competências: </h6>
                            <h6> Técnicas: </h6>
                            <ul>
                                <li> Higiene brónquica </li>
                                <li> Técnicas de Ventilação Mecânica </li>
                                <li> Manuseio de Ventiladores Mecânicos (Modos Ventilatórios e Parâmetros) </li>
                                <li> Posicionamento do RN (Adequado e Drenagem) </li>
                                <li> Análise de Imagem Radiológica Pulmonar </li>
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
                            <p> Luva de Procedimento, óculos de segurança, máscara N 95</p>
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