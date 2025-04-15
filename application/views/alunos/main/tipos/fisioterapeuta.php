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
            <h4 style="margin-bottom:2%;"><i class="<?= $this->module->getFontAwesomeClass() ?>"></i> Descrição de Cargo - Fisioterapeuta Externo</h4>
            <h5> DESCRIÇÃO DE ATRIBUIÇÕES DE PROFISSIONAL AUTÔNOMO </h5>
            <div class="card-body card-padding">
                <div class="container">
                    <input type="hidden" name="idPrestador" id="idPrestador" value="<?= isset($prestador) ? $prestador->getId() : "" ?>">
                    <form role="form" id="formDescricao" action="<?= base_url() ?>prestador/aprovar-status-outorga/<?= $prestador->getCredenciamento()->getId() ?>" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <h6> Descrição Sumária do Cargo: </h6>
                            <p> Avaliar e prestar assistencia a paciente em condições funcionais no trabalho de parto com autorização do obstetra responsável pelo parto </p>
                            <h6> Principais Responsabilidades: </h6>
                            <ul>
                                <li> Aplicar exercicios durante o trabalho de parto que estimulem o encaixe do bebe e a dilatação cervical tais como: exercícios na bola, exercícios no cavalinho, exercícios na banheira, mobilização pélvica, mobilização da articulação coxofemoral, alongamentos e deambulação </li>
                                <li> Auxiliar paciente no deslocamento dentro da sala de parto</li>
                                <li> Aplicar massagem clássica em pontos gatilho e massagem sacroilíaca e outras técnicas não farmacológicas de analgesia como uso de TENS, calor (banheira e bolsa térmica) e respiração diafragmática </li>
                                <li> Conversar com a paciente fornecendo apoio emocional </li>
                                <li> Propor cinesioterapia respiratória </li>
                                <li> Acompanhar e garantir segurança do paciente em aparelho auxiliar com a bola e outros </li>
                                <li> Orientar e conscientizar a mulher para que ela desenvolva toda sua potencialidade no momendo expulsivo </li>
                                <li> Atuar como fisioterapeuta em partos de baixo risco </li>
                                <li> Respeitar a condução médica e de enfermagem durante o trabalho de parto e parto </li>
                                <li> Seguir a rotina do centro obstétrico, já instalada pela instituiçao </li>
                                <li> Identificar-se a equipe de enfermagem e médica </li>
                                <li> Receber as orientações e informações assistenciais da equipe de enfermagem e médica, relevantes a assistência fisioterápica </li>
                                <li> Seguir as orientações e recomendações da equipe de enfermagem e médica para garantir segurança e bem estar materno-fetal </li>
                                <li> Favorecer um ambiente tranquilo, acolhedor e com privacidade </li>
                                <li> Incentivar a participação do acompanhante </li>
                                <li> Transmitir segurança e tranquilidade </li>
                                <li> Realizar a higiene das mãos conforme indicado nos 5 momentos. </li>
                                <li> Utilizar a paramentação recomendada para acesso ao centro obstétrico </li>
                                <li> Solicitar acompanhamento da enfermagem durante a mobilização da paciente com risco de queda </li>
                                <li> Informar com antecedência quando for fazer-se substituir por outro profissional, em caso de substituição, solicitar ao profissional seu cadastramento no hospital </li>
                                <li> Manter sigilo profissional e conduta ética </li>
                                <li> Comunicar a equipe multidisciplinar sobre o plano terapeutico e procedimentos </li>
                            </ul>
                            <h6> Pré Requisitos e Especificações de Carreira: </h6>
                            <h6> Experiência: </h6>
                            <p> Experiência minima de 06 meses de atuação em Fisioterapia Hospitalar e/ou Saude da Mulher </p>
                            <h6> Instruções e Especializações: </h6>
                            <ul>
                                <li> Formação Superior Completa em Fisioterapia </li>
                                <li> Desejavel Especialização Completa em Fisioterapia na saude da Mulher </li>
                            </ul>
                            <h6> Competências: </h6>
                            <h6> Técnicas: </h6>
                            <ul>
                                <li> Massoterapia </li>
                                <li> Exercícios especificos para assistencia ao trabaho de parto </li>
                                <li> Cinesioterapia respiratória </li>
                                <li> Segurança do paciente </li>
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