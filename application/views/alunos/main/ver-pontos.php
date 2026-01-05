<?php

use Entities\Credenciamento;
use Helpers\List_data_helper;
use Entities\Alunos;

/**
 * @var \Entities\Alunos $aluno
 */

$this->load->helper('form');

?>

<head>
    <script src="<?= base_url() ?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/bower_components/font-awesome/css/font-awesome.min.css">
</head>

<body>
    <section class="container-box">
        <div class="card-box" style="padding: 15px;margin:0!important;background:<?= GTS_CONFIG_ENV['primary_color'] ?>">
            <div class="logo" style="display:flex; justify-content: center; align-items: center; margin: 10px;margin-right: 20px;">
                <a href="<?= base_url() . "aluno" ?>" style="display: flex; justify-content: center;">
                    <img class="logoHeader" src="<?= $baseUrl . GTS_CONFIG_ENV["logo_img"] ?>" style="width: 85%; max-width: 80%; margin: 10px; align-self: center;">
                </a>
                <a type="button" id=logout class="logout100-form-btn" style="width: 30px;" href="<?= $baseUrl . 'aluno'?>">
                    <i class="fa fa-arrow-right icon-exit"></i> 
                </a>    
            </div>
            <div class="card" style="background:<?= GTS_CONFIG_ENV['primary_color'] ?>;border-radius: 20px;">
                <div class="card-header">
                    <div style="display: inline-flex;align-items: center;">
                        <div class="profile-wrapper" id="profile-display" style="background-image: url('<?= base_url() . $aluno->getPicture() ?: '' ?>')">
                            <?php if (!$aluno->getPicture()): ?>
                                <i class="fas fa-user" style="font-size: 38px;"></i>
                            <?php endif; ?>
                        </div>
                        <div style="margin-left: 20px;width: 60%;">
                            <h3 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #fff;"><b><?= $aluno->getName() ?></b></h3>
                        </div>
                    </div>
                        <div class="col-md-4" style="margin-top: 10px;">
                            <span id="ver-alphacoins" class="btn btnCoins">
                            <i class="fa-solid fa-coins" style="margin-right: 10px;"></i>
                            <?= $aluno->getPontos() ?> AlphaCoins</span>
                        </div>    
                </div>
                    
                    <h3 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin: 8% 0 0 5%;color: #fff">
                    <i class="fa-solid fa-gift"></i>
                    <b>Desafio - <?= $mesAtual = strftime('%B'); ?></b></h3>
                    <h4 style="color: #fff;margin-left: 5%;">Mostre sua dedicação: o 1º lugar será premiado!</h4>

                    <?php 
                        $pos = 1;
                        foreach ($alunos as $a): 
                            if ((int) $a->getPontos() <= 0) {
                                continue;
                            }
                        ?>
                            <div class="div-rank">
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <?php if ($a->getPicture()): ?>
                                        <div  style="width:45px; height:45px; border-radius:50%; background-image:url('<?= base_url() . $a->getPicture() ?>');background-size:cover;background-position:center;"></div>
                                    <?php else: ?>
                                        <div style="width:45px; height:45px; border-radius:50%; background:#c33; display:flex; align-items:center; justify-content:center; color:white; font-weight:bold;">
                                            <?= strtoupper(substr($a->getName(), 0, 2)) ?>
                                        </div>
                                    <?php endif; ?>

                                    <div>
                                        <div style="font-weight:bold;"><?= $a->getName() ?></div>
                                        <div style="font-size:12px; color:#ccc;"><?= $a->getPontos() ?> AlphaCoins</div>
                                    </div>
                                </div>

                                <!-- Posição -->
                                <div style="font-size:18px; font-weight:bold;">
                                    <?= $pos ?>º
                                </div>

                            </div>

                        <?php 
                        $pos++; 
                        endforeach; 
                        ?>

<h3 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left: 3%;color: #fff">
                    <i class="fa-solid fa-coins"></i>
                    <b>Como Ganhar AlphaCoins </b></h3>

                    <div style="background:<?= GTS_CONFIG_ENV['primary_color'] ?>;border-radius: 20px;">
                        <div class="col-md-12 card-coins">
                            <div class="col-md-8" style="display: flex;align-items: center;width: 100%;">
                                <i class="fa-regular fa-calendar-check" style="font-size: 25px;margin-right: 10px;color: #fff;"></i>
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #fff;"> Check-in Diário</h4>    
                            </div>
                            <div class="col-md-4" style="width: 50%;">
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #ff2f2f;"><b> +2 Coins</b></h4>    
                            </div>
                        </div>     
                    </div>   
                    <div style="background:<?= GTS_CONFIG_ENV['primary_color'] ?>;border-radius: 20px;">
                        <div class="col-md-12 card-coins">
                            <div class="col-md-8" style="display: flex;align-items: center;width: 100%;">
                                <i class="fa-solid fa-money-bill-wave" style="font-size: 25px;margin-right: 10px;color: #fff;"></i>
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #fff;"> Pagamento em dia</h4>    
                            </div>
                            <div class="col-md-4" style="width: 50%;">
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #ff2f2f;"><b> +15 Coins</b></h4>    
                            </div>
                        </div>     
                    </div>   
                    <div style="background:<?= GTS_CONFIG_ENV['primary_color'] ?>;border-radius: 20px;">
                        <div class="col-md-12 card-coins">
                            <div class="col-md-8" style="display: flex;align-items: center;width: 100%;">
                                <i class="fa-solid fa-user-group" style="font-size: 25px;margin-right: 10px;color: #fff;"></i>
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #fff;"> Indicar amigo</h4>    
                            </div>
                            <div class="col-md-4" style="width: 50%;">
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #ff2f2f;"><b> +25 Coins</b></h4>    
                            </div>
                        </div>     
                    </div>  
                    <div style="background:<?= GTS_CONFIG_ENV['primary_color'] ?>;border-radius: 20px;">
                        <div class="col-md-12 card-coins">
                            <div class="col-md-8" style="display: flex;align-items: center;width: 100%;">
                                <i class="fa-solid fa-cake-candles" style="font-size: 25px;margin-right: 10px;color: #fff;"></i>
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #fff;"> Aniversário</h4>    
                            </div>
                            <div class="col-md-4" style="width: 50%;">
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #ff2f2f;"><b> +20 Coins</b></h4>    
                            </div>
                        </div>     
                    </div>  
                    <div style="background:<?= GTS_CONFIG_ENV['primary_color'] ?>;border-radius: 20px;">
                        <div class="col-md-12 card-coins">
                            <div class="col-md-8" style="display: flex;align-items: center;width: 100%;">
                                <i class="fa-solid fa-money-bill-trend-up" style="font-size: 25px;margin-right: 10px;color: #fff;"></i>
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #fff;"> Pagamento antecipado</h4>    
                            </div>
                            <div class="col-md-4" style="width: 50%;">
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #ff2f2f;"><b> +25 Coins</b></h4>    
                            </div>
                        </div>     
                    </div>   
                    <div style="background:<?= GTS_CONFIG_ENV['primary_color'] ?>;border-radius: 20px;">
                        <div class="col-md-12 card-coins">
                            <div class="col-md-8" style="display: flex;align-items: center;width: 100%;">
                                <i class="fa-brands fa-instagram" style="font-size: 25px;margin-right: 10px;color: #fff;"></i>
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #fff;"> Compartilhar no instagram</h4>    
                            </div>
                            <div class="col-md-4" style="width: 50%;">
                                <h4 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #ff2f2f;"><b> +2 Coins</b></h4>    
                            </div>
                        </div>     
                    </div>   
            </div>      
        </div> 
    </section>
</body>

<style>
    body {
        font-family: <?= GTS_CONFIG_ENV['font-roman'] ?>;
    }
    .icon-exit {
        font-size: 28px;
        margin-right: 3%;
        color: #dddddd;
    }

    .container-box {
        min-height: 100vh;
    }
    #main, .container, #content {
        padding: 0 !important;
    }
    .xs-column-reverse {
        display: flex;
        flex-direction: row-reverse;
        margin-top: 30px !important;
    }
    #div-crono {
        font-family: <?= GTS_CONFIG_ENV['font-roman'] ?>;
        color: #fff;
        background-color: #000;
        padding: 10px;
        border-radius: 10px;
        text-align: center;
        font-size: 20px;
        margin: 25px 50px 2px;
    }
    .bs-placeholder, .dropdown-toggle {
        border: 1px solid;
        border-radius: 10px !important;
        padding: 10px;
        background: #2f343d !important;
    }
    .filter-option-inner-inner {
        color: #ffffff !important;
        text-transform: math-auto !important;
    }
    .filter-option-inner {
        text-align: center;
    }
    .bootstrap-select>.btn-default {
        background: #2f343d !important;
    }
    .bootstrap-select>.btn-default:before {
        opacity: 0 !important;
    }
    .form-check {
        border-bottom: 1px solid #e1e1e1;
        padding-left: 70px !important;
        padding: 10px;
    }
    .div-biset-aluno {
        border-bottom: 2px solid #ff2c2c;
        border-top: 2px solid #d72020;
        border-radius: 12px;
    }

    .card-medida {
        background-color:#262931;
        color: #ffffff;
        border-radius: 8px;
        padding: 10px;
        text-align: center;
        border: 1px solid #3a3a3a;
    }

    .text-biset {
        color: #ffffff;
        width: 100%;
    }
    .modal-img {
        display: none;
        position: fixed;
        z-index: 999;
        padding-top: 60px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.8);
    }
    .modal-img-conteudo {
        margin: auto;
        display: block;
        max-width: 90%;
        border-radius: 20px;
        max-height: 80vh;
    }
    .fechar {
        position: absolute;
        top: 20px;
        right: 35px;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }
    .form-check-input {
        position: absolute;
        opacity: 0 !important;
        pointer-events: none !important;
    }
    .img-exerc {
        width: 70%;
    }
    .div-exer h3 {
        color: #9b9b9b;
    }
    .checkbox, .div-img {
        width: 10%;
        margin-top: 0 !important;
    }
    .div-label {
        width: 80%;
    }
    .div-exer {
        background: #1f2229;
        border-radius: 10px;
        margin: 10px 0;
        padding: 5px 20px; 
        border: 1px solid;
    }
    .div-label h4 {
        color: #faf9f9;
    }
  
    .div-exerc {
        display: flex;
        align-items: center;
        /* justify-content: space-between; */
    }
    .div-img i {
        color: #faf9f9;
        font-size: 20px;
    }
    .checkbox .input-helper:before {
        width: 28px;
        height: 28px;
        border-radius: 5px;
        border-color: #faf9f9;
    }
    .checkbox .input-helper:after { 
        font-size: 22px !important;
    }
    .checkbox input:checked+.input-helper:before, .radio input:checked+.input-helper:before {
        background-color: <?= GTS_CONFIG_ENV['secondary_color']?>;
        border-color: #fff;
    }
    .div-btns {
        display: flex;
        justify-content: flex-end;
    }
    .descricao {
        background: #f7f6f6;
        border-radius: 10px;
        padding: 8px;
        padding-left: 20px;
        width: 80%;
        margin-top: 20px;
        margin-right: 10px;
        margin-bottom: 10px;
        margin-left: 10% !important;
    }
    .fg-line:not([class*=has-]):after {
        background: none !important;
    }
    #timer-box {
        padding: 10px;
        border-radius: 10px;
        text-align: center;
        color: white;
        font-family: sans-serif;
        background: linear-gradient(278deg, #1f2229, #1f2229); 
        border: 1px solid;
        margin-bottom: 15px;
    }
    .btn-cron {
        background: linear-gradient(272deg, <?= GTS_CONFIG_ENV['secondary_color'] ?>, #f3584b) !important;
    }
    #display {
    font-size: 40px;
    }

    #controls button {
    border: none;
    font-size: 20px;
    cursor: pointer;
    margin: 0 10px;
    }

    .form-check,
    .form-check-label {
        cursor: pointer;
    }
  .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
        }
        
        .info-item {
            background: linear-gradient(278deg, #1f2229, #1f2229);
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            border: 1px solid #676767;
            margin-bottom: 20px;
        }
        
        .info-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: <?= GTS_CONFIG_ENV['secondary_color']?>;
            
        }
        
        .info-label {
            color: #c6c0c0;
            font-size: 12px;
        }
        
        .focus-section {
            background:linear-gradient(278deg, #1f2229, #1f2229);
            border: 1px solid #676767;
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .focus-title {
            font-weight: 600;
            color:rgb(173, 173, 173);
            margin-bottom: 0.5rem;
        }
        
        .focus-muscles {
            color: #fff;
            font-weight: 500;
        }
    .card-box {
        min-height: 100vh;
    }
    .body-visual {
        position: relative;
        max-width: 100%;
    }

    .body-visual img {
        width: 100%;
    }

    .body-visual .label {
        position: absolute;
        background-color: rgba(0,0,0,0.7);
        color: #fff;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
    }

    /* Exemplo de posicionamento */
    .label.peito { top: 15%; left: 5%; }
    .label.cintura { top: 40%; left: 75%; }
    .label.quadril { top: 55%; left: 5%; }
    .label.coxa { top: 60%; left: 70%; }
    .label.panturrilha { top: 75%; left: 65%; }
    .label.biceps { top: 25%; left: 70%; }
    .label.abdomem { top: 45%; left: 3%; }
    .label.antebraco { top: 27%; left: 5%; }

    .btnAluno {
        background: linear-gradient(272deg, <?= GTS_CONFIG_ENV['secondary_color'] ?>, #f3584b) !important;
        color: #fff;
        padding: 15px 50px;
        border-radius: 10px;
        font-size: 18px;
        margin: 10px;
    }
    .btnVoltar {
        background-color: #fff;
        color: #000;
        padding: 15px 30px;
        border-radius: 10px;
        font-size: 16px;
        margin: 10px;
    }
    .card {
        margin-bottom: 0 !important;
    }
    .card-body {
        border-radius: 8px;
        margin: 3% 6%;
    }
    .card-header {
        background: linear-gradient(278deg, #1f2229, #1f2229); 
        transition: transform 0.2s, box-shadow 0.2s;
        margin-bottom: 10px;
        border-radius: 20px;
        border: 1px solid #4d4d4d;
    }

    .card-coins {
        background: linear-gradient(278deg, #1f2229, #1f2229); 
        transition: transform 0.2s, box-shadow 0.2s;
        margin-bottom: 10px;
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
        padding:5px !important;
    }
    .profile-wrapper {
        border: 1px solid #fff;
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background-color: #eee;
        background-size: cover;
        background-position: center;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: #999;
        overflow: hidden;
    }
    .div-rank {
       display:flex;
       align-items:center; 
       justify-content:space-between; 
       background:#1f2229; 
       color:white;
       padding:10px; 
       margin-bottom:5px; 
       border-radius:10px;
       border: 1px solid #8a8a8a;
    }
    .btnCoins {
        background: linear-gradient(278deg, #1f2229, #1f2229);
        color: #fff;
        padding: 15px 30px;
        border-radius: 10px;
        font-size: 16px;
        width: 100%;
        font-weight: 700;
        margin-bottom: 10px;
        text-align: left;
        border: 1px solid #6b6b6b;
    }
        button {
            font-size: 18px;
            margin: 5px;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .start { background: #4CAF50; color: white; }
        .pause { background: #f39c12; color: white; }
        .reset { background: #e74c3c; color: white; }
    .fa-search {
        font-size: 17px;
        padding: 10px;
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

        .card {
            padding-top: 0 !important;
        }

        .btnSolicitar,
        .xs-column-reverse {
            justify-content: center !important;
        }

        #logoFooter {
            width: 35% !important;
        }
    }

    @media (max-width: 991px) {
        .card {
            min-height: 70vh;
        }

        #logoFooter {
            width: 25% !important;
        }
        .container,
        .card-body,
        .div-treino {
            margin: 0 !important;
            padding: 0 !important;
        }
        .div-treino {
            margin-top: 10px !important;
        }
        .img-exerc {
            width: 100%;
        }
        .div-btns {
            display: grid !important;
            justify-content: center !important;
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
    div:where(.swal2-container).swal2-center>.swal2-popup {
        border-radius: 15px;
        background: #18191d;
        border: 1px solid #727171;
        box-shadow: 0 2px 5px rgb(178 49 49);

    }
    div:where(.swal2-container) div:where(.swal2-html-container),
    div:where(.swal2-container) h2:where(.swal2-title) {
        font-size: 20px;
        color: #fff;
        
    }
    div:where(.swal2-container) button:where(.swal2-styled):not([disabled]) {
        background: #fff;
        font-size: 14px;
        color: #000;
    }
    div:where(.swal2-icon).swal2-warning {
        color: #fff;
        border-color: #fff;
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
</style>
