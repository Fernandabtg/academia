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
                            <span class="text-left" style="font-family:<?= GTS_CONFIG_ENV["font-roman"] ?>; font-size:19px; color:#787878; margin-left:1%">Acompanhe sua evolução!</span>
                        </div>
                    </div>
                </div>
                    <h3 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left: 3%;color: #fff">
                    <i class="fa fa-bullseye" aria-hidden="true"></i>
                    <b>Medidas Corporais </b></h3>

                    <div class="focus-section">
                        <?php if (!empty($medidas)): ?>
                            <?php
                            // Prepara dados para JSON
                            $medidasArray = [];
                            foreach ($medidas as $index => $m) {
                                $medidasArray[] = [
                                    'id' => $m->getId(),
                                    'numero' => $index + 1 . 'ª',
                                    'data' => $m->getDateCreated()->format('d/m/Y'),
                                    'peito' => $m->getPeito(),
                                    'cintura' => $m->getCintura(),
                                    'quadril' => $m->getQuadril(),
                                    'coxa' => $m->getCoxa(),
                                    'panturrilha' => $m->getPanturilha(),
                                    'biceps' => $m->getBiceps(),
                                    'abdomem' => $m->getAbdomem(),
                                    'antebraco' => $m->getAntebraco(),
                                    'peso' => $m->getPeso(),
                                    'altura' => $m->getAltura(),
                                    'imc' => $m->getIMC()
                                ];
                            }
                            ?>

                            <div class="form-group" style="margin-bottom: 15px;">
                                <select class="form-control selectpicker input-sm" id="selectMedidaVisualizar" name="selectMedidaVisualizar" title="Selecione uma medida">
                                    <?php foreach ($medidasArray as $m): ?>
                                        <option value="<?= $m['id'] ?>"><?= $m['numero'] ?> - <?= $m['data'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <div class="form-group" style="margin-bottom: 20px;">
                                <select class="form-control selectpicker input-sm" id="selectMedidaComparar" name="selectMedidaComparar" title="Selecione outra para comparar">
                                    <?php foreach ($medidasArray as $m): ?>
                                        <option value="<?= $m['id'] ?>"><?= $m['numero'] ?> - <?= $m['data'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <div class="row" style="margin-top: 20px;">
                                <div class="col-md-6" style="margin-left: -20px;">
                                    <div class="body-visual">
                                        <img src="<?= $baseUrl . 'assets/img/corpo.svg'?>" alt="Corpo Humano" class="img-fluid" style="width: 120%; margin-left: -20px;">

                                        <div class="label peito"></div>
                                        <div class="label cintura"></div>
                                        <div class="label quadril"></div>
                                        <div class="label coxa"></div>
                                        <div class="label panturrilha"></div>
                                        <div class="label biceps"></div>
                                        <div class="label abdomem"></div>
                                        <div class="label antebraco"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div id="dadosMedidaSelecionada" class="div-dados"></div>
                                    <div id="dadosComparacao" class="div-dados" style="margin-top: 15px;"></div>
                                </div>
                            </div>

                            <script>
                            const medidas = <?= json_encode($medidasArray) ?>;
                            const selectVisualizar = document.getElementById('selectMedidaVisualizar');
                            const selectComparar = document.getElementById('selectMedidaComparar');
                            const dadosMedidaSelecionada = document.getElementById('dadosMedidaSelecionada');
                            const dadosComparacao = document.getElementById('dadosComparacao');

                            const labels = {
                                peito: document.querySelector('.label.peito'),
                                cintura: document.querySelector('.label.cintura'),
                                quadril: document.querySelector('.label.quadril'),
                                coxa: document.querySelector('.label.coxa'),
                                panturrilha: document.querySelector('.label.panturrilha'),
                                biceps: document.querySelector('.label.biceps'),
                                abdomem: document.querySelector('.label.abdomem'),
                                antebraco: document.querySelector('.label.antebraco'),
                            };

                            selectVisualizar.addEventListener('change', () => {
                                const id = selectVisualizar.value;
                                if (!id) {
                                    dadosMedidaSelecionada.innerHTML = '';
                                    limparLabels();
                                    return;
                                }
                                const medida = medidas.find(m => m.id == id);
                                preencherLabels(medida);
                            });

                            selectComparar.addEventListener('change', () => {
                                const idVisualizar = selectVisualizar.value;
                                const idComparar = selectComparar.value;
                                dadosComparacao.innerHTML = '';

                                if (!idVisualizar || !idComparar) return;

                                const m1 = medidas.find(m => m.id == idVisualizar);
                                const m2 = medidas.find(m => m.id == idComparar);

                                if (m1 && m2) {
                                    preencherLabels(m1, m2);
                                   
                                }
                            });

                            function gerarDiferenca(v1, v2) {
                                const d = parseFloat(v2) - parseFloat(v1);
                                if (isNaN(d)) return '';
                                if (d > 0) return `<span style="color:green;">▲ +${d.toFixed(1)}</span>`;
                                if (d < 0) return `<span style="color:red;">▼ ${d.toFixed(1)}</span>`;
                                return `<span style="color:gray;">–</span>`;
                            }


                            function preencherLabels(m1, m2 = null) {
                                function format(label, v1, v2) {
                                    const base = `${label}: ${v1} cm`;
                                    if (!v2) return base;
                                    const d = parseFloat(v2) - parseFloat(v1);
                                    if (isNaN(d)) return base;
                                    if (d > 0) return `${base} <br/> <span style="color:green;">▲ +${d.toFixed(1)} cm</span>`;
                                    if (d < 0) return `${base} <br/> <span style="color:red;">▼ ${d.toFixed(1)} cm</span>`;
                                    return `${base} <br/> <span style="color:gray;">–</span>`;
                                }
                                function formatar(label, v1, v2) {
                                    const base = `${label}: ${v1}`;
                                    if (!v2) return base;
                                    const d = parseFloat(v2) - parseFloat(v1);
                                    if (isNaN(d)) return base;
                                    if (d > 0) return `${base} <br/> +${d.toFixed(1)} </span>`;
                                    if (d < 0) return `${base} <br/> -${d.toFixed(1)} </span>`;
                                    return `${base} <br/> <span style="color:gray;">–</span>`;
                                }
                                function formatarPeso(label, v1, v2) {
                                    const base = `${label}: ${v1}`;
                                    if (!v2) return base;
                                    const d = parseFloat(v2) - parseFloat(v1);
                                    if (isNaN(d)) return base;
                                    if (d > 0) return `${base} kg <br/> +${d.toFixed(1)}  </span>`;
                                    if (d < 0) return `${base} kg <br/> -${d.toFixed(1)} </span>`;
                                    return `${base} kg <br/> <span style="color:gray;">–</span>`;
                                }

                                labels.peito.innerHTML = format('Peito', m1.peito, m2?.peito);
                                labels.cintura.innerHTML = format('Cintura', m1.cintura, m2?.cintura);
                                labels.quadril.innerHTML = format('Quadril', m1.quadril, m2?.quadril);
                                labels.coxa.innerHTML = format('Coxa', m1.coxa, m2?.coxa);
                                labels.panturrilha.innerHTML = format('Panturrilha', m1.panturrilha, m2?.panturrilha);
                                labels.biceps.innerHTML = format('Bíceps', m1.biceps, m2?.biceps);
                                labels.abdomem.innerHTML = format('Abdômen', m1.abdomem, m2?.abdomem);
                                labels.antebraco.innerHTML = format('Antebraço', m1.antebraco, m2?.antebraco);

                                const alturaCm = parseFloat(m1.altura);
                                const alturaMetros = isNaN(alturaCm) ? 0 : alturaCm / 100;

                                const pesoMin = alturaMetros > 0 ? (18.5 * (alturaMetros ** 2)).toFixed(2) : '–';
                                const pesoMax = alturaMetros > 0 ? (24.9 * (alturaMetros ** 2)).toFixed(2) : '–';


                                const pesoHTML = formatarPeso('Peso', m1.peso, m2?.peso, '');
                                const imcHTML = formatar('IMC', m1.imc, m2?.imc, '');
                                const alturaHTML = `Altura: ${alturaMetros} m`;

                                dadosMedidaSelecionada.innerHTML = `
                                    <h4 style="color: #fff;"> ${m1.numero} Medida - ${m1.data}</h4>
                                    <h5 id="infoPeso" class="card-medida col-md-6">${pesoHTML} kg</h5>
                                    <h5 class="card-medida col-md-6">${alturaHTML}</h5>
                                    <h5 id="infoImc" class="card-medida">${imcHTML}</h5>
                                    <h5 class="card-medida">Faixa de Peso Ideal: ${pesoMin} kg a ${pesoMax} kg</h5>
                                `;
                            }



                            function limparLabels() {
                                for (let key in labels) labels[key].innerHTML = '';
                            }

                        
                            </script>
                        <?php else: ?>
                            <div class="col-md-12 div-dados" style="margin-top: 20px;width: 95%;">
                                <div class="label-dados">Nenhuma medida cadastrada</div>
                            </div>
                        <?php endif; ?>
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
