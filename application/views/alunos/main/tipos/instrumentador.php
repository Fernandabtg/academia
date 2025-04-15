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
                <h4 style="margin-bottom:2%;"><i class="<?= $this->module->getFontAwesomeClass() ?>"></i> Descrição de Cargo - Instrumentador(a) </h4>
                <h5> DESCRIÇÃO DE ATRIBUIÇÕES DO PROFISSIONAL AUTÔNOMO </h5>
                <div class="card-body card-padding">
                    <div class="container">
                        <input type="hidden" name="idPrestador" id="idPrestador" value="<?= isset($prestador) ? $prestador->getId() : "" ?>">
                        <form role="form" id="formDescricao" action="<?= base_url() ?>prestador/aprovar-status-outorga/<?= $prestador->getCredenciamento()->getId() ?>" method="POST" enctype="multipart/form-data">
                            <div class="form-group"> 
                                <h6>Descrição Sumária das Atribuições: </h6>
                                    <p> Trabalhar em conjunto com equipe médica durante procedimento operatório utilizando os conhecimentos de técnicas cirúrgicas, biossegurança, anatomia, fisiologia, microbiologia, denominação e funcionamento de aparelhos e instrumentais cirúrgicos para garantir a segurança da paciente </p>
                                <h6> Principais Responsabilidades e Atribuições Outorgadas: </h6>
                                    <ul>
                                        <li> Seguir as normas e rotinas da instituição em relação ao uso de EPI´s </li>
                                        <li> Cumprir a proibição de uso de adornos e sapatos fechado </li>
                                        <li> Conhecer os procedimentos cirúrgicos, checar e solicitar antecipadamente os materiais que poderão ser utilizados </li>
                                        <li> Conhecer os procedimentos cirúrgicos e antecipar-se aos pedidos do cirurgião </li>
                                        <li> Preparar e zelar pelos instrumentais e equipamentos que serão utilizados no procedimento </li>
                                        <li> Separar os instrumentais e materiais que serão utilizados pela equipe médica e manter a mesa cirúrgica organizada </li>
                                        <li> Checar e garantir a esterilização de todo material a ser utilizado no paciente </li>
                                        <li> Passar os instrumentais de forma adequada e segura para o cirurgião a fim de evitar quedas e acidentes </li>
                                        <li> Responsabilizar-se pelos materiais biológicos retirados para exame histopatológico, até o momento de ser entregue para enfermagem </li>
                                        <li> Contar os instrumentais da caixa cirúrgica antes e ao término do procedimento </li>
                                        <li> Contar compressas antes e ao término de cada procedimento </li>
                                        <li> Contar agulhas que não serão mais utilizadas e fixar no protetor de agulhas perfuro cortante </li>
                                        <li> Contar os materiais pérfuro cortante ao término do procedimento evitando desta forma acidentes </li>
                                        <li> Não retirar e/ou levar nenhum material da mesa sem comunicação e autorização da enfermeira </li>
                                        <li> Separar e comunicar a enfermagem sobre instrumentais e equipamentos que apresentem falhas durante o uso </li>
                                    </ul>
                                <h6> Pré Requisitos de Formação e Especializações: </h6>
                                <h6> Instruções e Especializações: </h6>
                                    <p> Curso específico de instrumentação cirúrgica </p>
                                <h6> Competências: </h6>
                                <h6> Técnicas: </h6>
                                    <ul>
                                        <li> Instrumental cirúgico </li> 
                                        <li> Montagem de mesa de instrumental cirúrgico </li> 
                                    </ul>
                                <h6> Comportamentais: </h6>
                                    <ul>
                                        <li> Comunicação </li> 
                                        <li> Controle Emocional </li> 
                                        <li> Foco no Cliente </li> 
                                        <li> Relacionamento interpessoal </li> 
                                    </ul>
                                <h6> Exigências Legais Requeridas: </h6>
                                    <p> NA </p>
                                <h6> Segurança do Trabalho: </h6>
                                    <p> Aplicável - Deve ser verificado o Programa de Prevenção de Riscos Ambientais (PPRA) Vigente. </p>
                                <h6> Equipamentos de Proteção Individual: </h6>
                                    <p> Luva de Procedimento, Óculos de Segurança, Mascara, Máscara N 95, Avental </p>
                                <h6> Norma Regulamentadora: </h6>
                                    <p> NR - 6 / NR- 9 / NR 32</p>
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
