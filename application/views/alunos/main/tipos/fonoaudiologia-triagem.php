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
            <h4 style="margin-bottom:2%;"><i class="<?= $this->module->getFontAwesomeClass() ?>"></i> Descrição de Cargo - Fonoaudiólogo(a)</h4>
            <h5> FONOAUDIOLOGIA - TRIAGEM AUDITIVA </h5>
            <div class="card-body card-padding">
                <div class="container">
                    <input type="hidden" name="idPrestador" id="idPrestador" value="<?= isset($prestador) ? $prestador->getId() : "" ?>">
                    <form role="form" id="formDescricao" action="<?= base_url() ?>prestador/aprovar-status-outorga/<?= $prestador->getCredenciamento()->getId() ?>" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <h6> Descrição Sumária do Cargo: </h6>
                            <p> Prestar assistência fonoaudiológica neonatal segura e integral realizando Triagem Auditiva nas diferentes unidades de internação de recém-nascidos, com cuidado centrado no paciente e na família, de acordo com princípios éticos preconizados na instituição </p>
                            <h6> Principais Responsabilidades: </h6>
                            <ul>
                                <li> Organizar a planilha de atendimento diário e transição do cuidado </li>
                                <li> Realizar o exame de Emissões Otoacústicas Evocadas Transientes em todos os Recém-Nascidos da instituição </li>
                                <li> Realizar Potencial Evocado Auditivo de Tronco Encefálico/PEATE-A (BERA) em todos os recém-nascidos com Indicador de Risco para Deficiência auditiva (IRDA) e/ou que apresentem FALHA nas Emissões Otoacústicas </li>
                                <li> Conhecer os protocolos operacionais de triagem auditiva neonatal utilizados na instituição </li>
                                <li> Garantir a segurança do paciente, cumprindo protocolos e normas institucionais </li>
                                <li> Acessar documentos no sistema de gerenciador institucional e o sistema institucional de informações </li>
                                <li> Orientar os responsáveis pelo recém-nascido durante a internação, sobre os procedimentos realizados e sobre a continuidade dos acompanhamentos após a alta hospitalar </li>
                                <li> Participar da implantação e manutenção dos processos de qualidade da instituição </li>
                                <li> Revisar os materiais e equipamentos do setor quanto a validade e funcionalidade </li>
                                <li> Participar de treinamentos internos e externos sempre que convocado </li>
                                <li> Informar sobre a política dos Direitos e Deveres do paciente </li>
                                <li> Manusear, higienizar e calibrar equipamentos utilizados no setor de acordo com as normas da instituição e do fabricante </li>
                                <li> Atender aos processos administrativos relacionados à assistência e a qualidade: fazer registros em prontuário, realizar conferencia dos dados pessoais em prescrição medica, bem como realizar a checagem e registro dos procedimentos em evolução e/ou prescrição médica e fazer registro em banco de dados </li>
                                <li> Carga horaria e números de exames por plantão: escalas de 4 e 6 horas/30exames </li>
                            </ul>
                            <h6> Pré Requisitos e Especificações de Carreira: </h6>
                            <h6> Experiência: </h6>
                            <ul>
                                <li> Preferencialmente com experiência de atuação em ambiente hospitalar </li>
                                <li> Conhecimento técnico para realização de procedimentos de Emissões Otoacústicas e Potencial Evocado Auditivo de Tronco Encefálico </li>
                                <li> Conhecimento básico de informática e meios de comunicação digital para manuseio de banco de dados, programa word, correio eletrônico </li>
                            </ul>
                            <h6> Instrução e Especialização: </h6>
                            <p> Formação Superior Completa em Fonoaudiologia </p>
                            <h6> Comportamentais: </h6>
                            <ul>
                                <li> Comunicação </li>
                                <li> Controle Emocional </li>
                                <li> Foco no Cliente </li>
                                <li> Relacionamento interpessoal </li>
                                <li> Foco em resultado </li>
                                <li> Trabalho em equipe </li>
                                <li> Empatia </li>
                                <li> Responsabilidade </li>
                            </ul>
                            <h6> Exigências Legais Requeridas: </h6>
                            <p> Registro válido no CRFª 2 região </p>
                            <h6> Segurança do Trabalho: </h6>
                            <p> Aplicável - Deve ser verificado o Programa de Prevenção de Riscos Ambientais (PPRA) Vigente. </p>
                            <h6> Risco de Exposição: </h6>
                            <p> Biológico </p>
                            <h6> Equipamentos de Proteção Individual: </h6>
                            <p> Luva de Procedimento, Óculos de Segurança, Máscara comum, Máscara N 95, Avental </p>
                            <h6> Norma Regulamentadora: </h6>
                            <p> NR- 6 / NR- 9 / NR- 32</p>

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