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
<script src="<?= base_url()?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
  <link rel="stylesheet" href="<?= base_url()?>assets/vendor/bower_components/font-awesome/css/font-awesome.min.css">
</head>

<body>
    <div class="card" style="padding: 3% 10%; margin:0!important;background:<?= GTS_CONFIG_ENV['primary_color'] ?>">
            <div class="card-header" style="background:#FFF;border-radius: 20px;border-bottom-right-radius: 0px; margin-bottom: 20em;margin-top: 3%;">
                <h4 style="margin-bottom:2%;"><i class="<?= $this->module->getFontAwesomeClass() ?>"></i> Descrição de Cargo - Obstetriz</h4>
                <h5> DESCRIÇÃO DE ATRIBUIÇÕES DO PROFISSIONAL AUTÔNOMO </h5>
                <div class="card-body card-padding">
                    <div class="container">
                        <input type="hidden" name="idPrestador" id="idPrestador" value="<?= isset($prestador) ? $prestador->getId() : "" ?>">
                        <form role="form" id="formDescricao" action="<?= base_url() ?>prestador/aprovar-status-outorga/<?= $prestador->getCredenciamento()->getId() ?>" method="POST" enctype="multipart/form-data">
                            <div class="form-group"> 
                                <h6>Descrição Sumária das Atribuições: </h6>
                                    <p> Prestar assistência especializada obstétrica conforme visão, missão, valores e diretrizes institucionais </p>
                                <h6> Principais Responsabilidades e Atribuições Outorgadas: </h6>
                                    <ul>
                                        <li> Solicitar informações para a equipe de enfermagem interna referente avaliação inicial da paciente, bem como referentes ao plano e metas terapêuticas </li>
                                        <li> Informar a equipe de enfermagem interna alterações clínicas da paciente </li>
                                        <li> Prestar assistência de enfermagem obstétrica a mulher no período gravídico puerperal </li>
                                        <li> Prestar assistência imediata ao recém nascido </li>
                                        <li> Realizar anotações no prontuário da paciente, considerando os cuidados realizados e o partograma, mesmo quando o trabalho de parto for acompanhado pela equipe médica </li>
                                        <li> Instalar monitoramento fetal </li>
                                        <li> Controlar o trabalho de parto proporcionando a paciente todo apoio, conforto e orientação </li>
                                        <li> Transmitir as informações da paciente ao obstetra e anestesista </li>
                                        <li> Administrar medicamentos via vaginal </li>
                                        <li> Oferecer conforto e relaxamento à paciente (hidroterapia) </li>
                                        <li> Acompanhar o obstetra na realização de exames </li>
                                        <li> Solicitar o anestesista quando necessário </li>
                                        <li> Avaliar a paciente no período de puerpério imediato </li>
                                        <li> Planejar a assistência conforme protocolos institucionais </li>
                                        <li> Favorecer um ambiente tranquilo, acolhedor e com privacidade </li>
                                        <li> Auxiliar e orientar a paciente na posição que mais lhe agrade durante o trabalho de parto </li>
                                        <li> Orientar sobre técnicas respiratórias e métodos alternativos para alívio da dor durante trabalho de parto e parto. </li>
                                        <li> Informar com antecedência quando for fazer-se substituir por outro profissional, em caso de substituição, solicitar ao profissional seu cadastramento no hospital. </li>
                                        <li> Utilizar os recursos e materiais durante o trabalho de parto como: cavalinho, bola e banheira. </li>
                                        <li> Realizar procedimentos de enfermagem específicos como: toque vaginal, sondagem vesical, punção venosa, administração de medicações, glicemia capital, entre outros de acordo com a lei do exercício profissional. </li>
                                    </ul>
                                <h6> Pré Requisitos de Formação e Especializações: </h6>
                                <h6> Instruções e Especializações: </h6>
                                    <p> Graduação em Obstetrícia </p>
                                <h6> Competências: </h6>
                        
                                <h6> Técnicas: </h6>
                                    <ul>
                                        <li> Protocolo Institucionais de Parto Normal, Elcâmpsia e Hemorragia </li> 
                                        <li> Segurança do Paciente </li> 
                                        <li> Requeridas pela formação como Obstetriz </li>
                                    </ul>
                                <h6> Comportamentais: </h6>
                                    <ul>
                                        <li> Comunicação </li> 
                                        <li> Controle Emocional </li> 
                                        <li> Foco no Cliente </li> 
                                        <li> Relacionamento interpessoal </li> 
                                    </ul>
                                <h6> Exigências Legais Requeridas: </h6>
                                    <p> Registro valido no Coren - SP </p>
                                <h6> Segurança do Trabalho: </h6>
                                    <p> Aplicável - Deve ser verificado o Programa de Prevenção de Riscos Ambientais (PPRA) Vigente. </p>
                                <h6> Equipamentos de Proteção Individual: </h6>
                                    <p> Luva de Procedimento, Óculos de Segurança, Máscara N 95, Avental </p>
                                <h6> Norma Regulamentadora: </h6>
                                    <p> NR - 6 /NR- 9/ NR 32 </p>
                                
                                <?php if ($prestador->getCredenciamento()->getStatusCredenciamento() == \Entities\Credenciamento::OUTORGA) : ?>
                                    <div style="text-align:center;">
                                        <input type="checkbox" name="termo_consentimento" required/> Declaro que li e concordo com as Descrições para o Cargo.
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
            width: 100%!important;
            padding: 3% 1%!important;
        }
        .card .card-body.card-padding, .container {
            padding: 0!important;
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
