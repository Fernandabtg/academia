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
    <section class="container-box">
        <div class="card-box" style="padding: 1% 5%;margin:0!important;background:<?= GTS_CONFIG_ENV['primary_color'] ?>">
            <div class="logo" style="display:flex; justify-content: center; align-items: center; margin-top: 10px;">
                <a style="display: flex; justify-content: center; margin-bottom: 10px;" href="<?= base_url() . "prestador" ?>">
                    <img class="logoHeader" src="<?= $baseUrl . GTS_CONFIG_ENV["logo_portal_medico_branco"] ?>" style="width: 85%; max-width: 270px; margin-top: 10px; align-self: center;">
                </a>
            </div>
            <div class="card" style="background:#FFF;border-radius: 20px;padding-bottom: 3%;">
                <div class="card-header" style="border-bottom: 1px solid #d7d7d7;">
                    <h1 class="col-md-7" style="font-family:'<?= GTS_CONFIG_ENV["font-bold"] ?>'; margin-top: 30px;margin-left: 1%;"><b>Ver Termos</b></h1>
                    <div class="xs-column-reverse">
                        <a href="<?= $this->module->getUrl() ?>" style="width: 120px;background-color:#FFF;color: #104f58; border: 2px solid #104f58;" class="login100-form-btn btn-voltar">Voltar</a>
                    </div>
                </div>
                <div class="card-body card-padding" style="padding: 0 !important;">
                    <div class="container" style="padding: 0 !important;">
                        <form role="form" id="formTermos" action="<?= base_url() ?>prestador/assinar-termos/<?= $prestador->getId() ?>" method="POST" enctype="multipart/form-data">
                            <p class="textLeftMobile textBlack">Os documentos abaixo possuem todas as informações referentes a sua contratação. Baixe aqui esses documentos:</p>
                            <div class="download-file">
                                <div class="bg-azul-claro br-5 plano-escolhido mb-2 text-right">
                                    <span class="fl texto-azul-escuro"><i class="icomoon-prancheta" style="font-size: 30px; margin-top: -5px"></i>
                                        Adesão Corpo Clínico
                                    </span>
                                    <a href="<?= $baseUrl ?>download-termo/adesao_corpo_clinico/<?= $prestador->getId() ?>" target="_blank" class="texto-azul-escuro">
                                        <i class="fas fa-cloud-download-alt"></i>
                                        Baixar
                                    </a>
                                </div>
                                <div class="bg-azul-claro br-5 plano-escolhido mb-2 text-right">
                                    <span class="fl texto-azul-escuro"><i class="icomoon-prancheta" style="font-size: 30px; margin-top: -5px"></i>
                                        Código de Conduta Ética
                                    </span>
                                    <a href="<?= $baseUrl ?>download-termo/codigo_e_conduta/<?= $prestador->getId() ?>" target="_blank" class="texto-azul-escuro">
                                        <i class="fas fa-cloud-download-alt"></i>
                                        Baixar
                                    </a>
                                </div>
                                <div class="bg-azul-claro br-5 plano-escolhido mb-2 text-right">
                                    <span class="fl texto-azul-escuro"><i class="icomoon-prancheta" style="font-size: 30px; margin-top: -5px"></i>
                                        Termo de Compliance (DACI)
                                    </span>
                                    <a href="https://app.clicksign.com/fluxia/7969c8a8-fd32-4835-be91-21d659c1da08" target="_blank" class="texto-azul-escuro">
                                        <i class="fas fa-external-link-alt"></i>
                                        Link
                                    </a>
                                </div>
                            </div>
                            <div class="footer-box">
                                <div style="width: 50%; display: flex; justify-content: start; text-align:center; margin-left: 15px;">
                                    <label class="" style="margin-left: -12px;">
                                        <input type="checkbox" name="termo_consentimento" id="check-box" required />
                                        Declaro que estou ciente e de acordo com os Termos acima.
                                    </label>
                                </div>
                                <div class="row text-center">
                                    <div class="clearfix"></div>
                                    <div class="row btnSolicitar" style="padding: 2%;display: flex;justify-content: center;">
                                        <button type="submit" class="login100-form-btn btn-solic" style="background-color: <?= GTS_CONFIG_ENV["primary_color"] ?>; color: #FFF;font-size: 18px; width: 200px;" id="btnAssinarTermos">Assinar Termos</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="logo" style="display:flex; justify-content: center; align-items: center; margin-top: 10px;">
                <img id="logoFooter" src="<?= $baseUrl . GTS_CONFIG_ENV["logo_cinza"] ?>" style="width: 15%;">
            </div>
        </div>
    </section>
</body>
<div id="loadCompleto" style="display:none;background: #ffffff8a; position: absolute; width: 100%; height: 100%; top: 0px; left: 0px; z-index: 9999; text-align: center;">
    <!-- DIVS PARA FUNCIONAR O GIF -->
    <div style="position: fixed; text-align:center; left: 50%; transform: translateX(-50%); margin-top:9%;">
        <div class="loadingio-spinner-dual-ring-0r6kmh4jw6k">
            <div class="ldio-49yik66bs38">
                <div></div>
                <div>
                    <div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('#btnAssinarTermos').on('click', function() {
        if ($('#check-box').prop('checked')) {
            $("#loadCompleto").show();            
        }
    });
</script>
<style>
    body {
        font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';
    }

    .container-box {
        min-height: 100vh;
    }

    .xs-column-reverse {
        display: flex;
        flex-direction: row-reverse;
        margin-top: 30px !important;
    }

    .download-file {
        width: 100%;
        display: flex;
        flex-direction: column;
        margin: 0px 0px;
    }

    .form-check {
        border-bottom: 1px solid #e1e1e1;
        padding-left: 70px !important;
        padding: 10px;
    }

    .footer-box {
        width: 100%;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 20px 0px;
        border-top: 1px solid #eae8e6;
    }

    #formTermos {
        display: flex;
        height: 100%;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px 0px;

    }

    .form-check-input {
        position: absolute;
        opacity: 0 !important;
        pointer-events: none !important;
    }

    .form-check,
    .form-check-label {
        cursor: pointer;
    }

    .card-box {
        min-height: 100vh;
    }

    .card-body {
        border: 1px solid #e1e1e1;
        border-radius: 8px;
        margin: 3% 6%;
    }

    .fa-search {
        font-size: 17px;
        padding: 10px;
    }


    .textLeftMobile {
        width: 100%;
        display: flex;
        align-items: start;
        justify-content: start;
        padding: 10px 25px 30px 25px;
        border-bottom: 1px solid #eae8e6;
        font-size: 18px;
        font-style: italic;
    }

    .textLeftMobile.textBlack {
        margin: 0 !important;
    }

    .text-right {
        width: 100%;
        height: 65px;
        text-align: right;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 45px;
        border-top: 1px solid #e1e1e1;
        border-bottom: 1px solid #e1e1e1;

    }

    .text-right a {
        width: 70px;
        display: flex;
        align-items: center;
        justify-content: start;
    }

    .text-right i {
        margin-right: 5px;
    }

    .text-right span {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5px;
    }


    #criteria {
        border: 0 !important;
    }

    @media (min-width:1092px) {
        .login100-form-btn {
            margin-right: 30px;
        }
    }

    @media (max-width: 1091px) {

        .card-header,
        .logo {
            margin-top: 0 !important;
        }

        .card {
            padding-top: 0 !important;
        }

        .btnSolicitar,
        .xs-column-reverse {
            justify-content: center !important;
        }

        .logoHeader {
            width: 60% !important;
        }

        #logoFooter {
            width: 35% !important;
        }
    }

    @media (max-width: 991px) {
        .card {
            padding: 2% !important;
            min-height: 70vh;
        }

        #logoFooter {
            width: 25% !important;
        }

    }

    @media (max-width:491px) {
        .legend {
            display: inline-grid;
        }

        .container {
            padding: 0 !important;
        }
    }

    .chart-container {
        position: relative;
        width: 400px;
        bottom: 5px;
    }

    .pesquisar {
        border: 1px solid #d7d7d7 !important;
        border-radius: 7px;
        width: 100%;
        display: inline-flex;
        background: none !important;
    }

    .legend {
        list-style: none;
        padding: 0;
        margin: 0;
        bottom: 10px;
        left: 0;
        width: 100%;
    }

    .legend li {
        display: inline-flex;
        margin-right: 20px;
        font-size: 14px;
    }

    .legend-color {
        display: inline-block;
        width: 19px;
        border-radius: 5px;
        height: 19px;
        margin-right: 5px;
    }

    .color1 {
        background-color: #fff57d;
    }

    .color2 {
        background-color: lightgreen;
    }

    td {
        display: block;
    }

    .btn-voltar:hover {
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
        color: #FFFFFF !important;
    }

    .btn-solic:hover {
        background-color: #FFFFFF !important;
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
        color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
    }

    #div-file {
        display: flex;
    }

    .fileinput-preview {
        border: none;
        background: none !important;
        position: absolute !important;
        height: 75px !important;
        width: 100% !important;
    }

    .btn-file {
        height: 150px;
        width: 250px;
        border-radius: 15px;
        background: #F3FFFF;
        border: 2px dashed #004953;
        height: 140px;
        width: 230px;
    }

    .icon-preview {
        filter: saturate(8%) brightness(120%) contrast(61%);
    }

    .icon-file {
        filter: invert(96%) sepia(9%) saturate(8653%) hue-rotate(156deg) brightness(53%) contrast(61%);
    }

    .fileinput-preview a {
        width: 100%;
        height: 100%;
        position: absolute;
    }

    .bootstrap-select {
        width: 90% !important;
    }

    .fg-line {
        display: flex !important;
        justify-content: center;
    }

    .fileinput-preview img {
        position: absolute;
        top: 0;
        left: 0;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    #file-prev {
        background: #f1f1f1;
        margin: 10px;
        height: 75px;
        border-radius: 10px;
        border: 1px solid #9d9b9b;
    }

    @media (max-width:560px) {
        .footer-box {
            height: 140px;
            gap: 5px;
            flex-direction: column;
            justify-content: space-between;
            padding: 15px 20px 15px;
            border-top: 1px solid #eae8e6;
        }

        .textLeftMobile {

            font-size: 16px;

        }

        .text-right {

            padding: 10px 15px;

        }

        .text-right a {
            width: 70px;
            display: flex;
            align-items: center;
            justify-content: start;
        }

        .text-right i {
            margin-right: 5px;
        }

        .text-right span {

            padding: 5px 0px;
        }


    }
</style>
<script>
</script>