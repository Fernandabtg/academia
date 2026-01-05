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
                        <div style="margin-left: 20px;">
                            <h3 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #fff;"><b><?= $aluno->getName() ?></b></h3>
                            <span class="text-left" style="font-family:<?= GTS_CONFIG_ENV["font-roman"] ?>; font-size:19px; color:#787878; margin-left:1%">Vamos treinar!</span>
                        </div>
                    </div>
                </div>
                    <h3 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left: 3%;color: #fff">
                    <i class="fa fa-bullseye" aria-hidden="true"></i>
                        <b><?= isset($treino) ? $treino->getName() : 'Treino' ?></b></h3>
                    <?php
                        
                     
                     
                        $tipo_duracao = "Estimado";
                    ?>
                <div class="focus-section">
                    <div class="focus-title">Foco:</div>
                    <div class="focus-muscles"><?=  isset($treino) ? $treino->getGruposMusculares() : '' ?></div>
                </div>
                    <div class="info-grid mb-6">
                        <div class="info-item">
                            <div class="info-value"><?= $dataHoje ?></div>
                            <div class="info-label"><?= $diaSemana ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-value"><?= count($exercicios)?></div>
                            <div class="info-label">Exercícios</div>
                        </div>
                        <div class="info-item">
                            <div class="info-value">1m</div>
                            <div class="info-label">Descanso</div>
                        </div>
                    </div>
            
                    <div id="timer-box">
                        <div id="display">00:00:00</div>
                            <div id="controls">
                                <button class="btn-cron" id="start-btn" onclick="start()">
                                    <i class="fa fa-play" aria-hidden="true"></i>
                                </button>
                                <button class="btn-cron" id="pause-btn" onclick="pause()" style="display: none;">
                                    <i class="fa fa-pause" aria-hidden="true"></i>
                                </button>
                                <button class="btn-cron" id="reset-btn" onclick="reset()">
                                    <i class="fa fa-refresh" aria-hidden="true"></i>
                                </button>
                            </div>
                    </div>

                </div>
                <div class="card-body card-padding" style="padding: 0 !important;">
                    <div class="container" style="padding: 0 !important;">
                            <div style="width: 100%;">
                                <div class="col-md-8 div-treino" style="margin: 3%;">
                                <?php 
                                    $renderizados = []; // IDs dos que já renderizamos, para evitar duplicatas

                                    foreach ($exercicios as $exercicio) : 
                                        $exercicioId = $exercicio->getId();

                                        if (in_array($exercicioId, $renderizados)) {
                                            continue; // Já foi exibido como parte de outro Bi-Set
                                        }

                                        $biSet = $exercicio->getBiSet(); // TreinoExercicio relacionado

                                        if ($biSet) {
                                            // Se este faz parte de um Bi-Set, agrupamos ele com o principal
                                            $exercicioPrincipal = $biSet;
                                            $renderizados[] = $exercicioId;
                                            $renderizados[] = $exercicioPrincipal->getId();
                                        ?>
                                            <div class="div-biset-aluno">
                                            <h2 class="col-md-12 text-biset">Bi-set</h2>
                                                <?php foreach ([$exercicioPrincipal, $exercicio] as $e) : ?>
                                                    <div class="div-exer">
                                                       
                                                        <div class="div-exerc">
                                                            <div class="col-md-2 checkbox">
                                                                <label><input type="checkbox" class="select-box"><i class="input-helper"></i></label>
                                                            </div>
                                                            <div class="col-md-8 div-label">
                                                            <h3><?= $e->getExercicio()->getName() ?></h3>
                                                            <?php 
                                                            $repeticoes = $e->getRepeticoes();
                                                            if (preg_match('/\d$/', $repeticoes)) {
                                                                $textoRepeticoes = $repeticoes . ' repetições';
                                                            } else {
                                                                $textoRepeticoes = $repeticoes;
                                                            }
                                                            ?>
                                                                <h4><?= $e->getSeries() ?> x <?= $textoRepeticoes ?></h4> 
                                                            </div>
                                                            <div class="col-md-2 div-img" style="padding: 0 !important;" onclick="abrirModal('<?= $baseUrl . 'uploads/exercicios/' . $e->getExercicio()->getPicture() ?>')">
                                                                <i class="fa fa-camera" aria-hidden="true"></i>
                                                                <!-- <img class="img-exerc" loading="lazy" src="<?= $baseUrl . 'uploads/exercicios/' . $e->getExercicio()->getPicture() ?>" onclick="abrirModal(this.src)" style="cursor: pointer;border-radius: 10px;"> -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach ?>
                                            </div>
                                        <?php 
                                        } else {
                                            // Exercício normal, sem Bi-Set
                                            $renderizados[] = $exercicioId;
                                        ?>
                                        <?php 
                                        $repeticoes = $exercicio->getRepeticoes();
                                        if (preg_match('/\d$/', $repeticoes)) {
                                            $textoRepeticoes = $repeticoes . ' repetições';
                                        } else {
                                            $textoRepeticoes = $repeticoes;
                                        }
                                        ?>
                                            <div class="div-exer">
                                              
                                                <div class="div-exerc">
                                                    <div class="checkbox col-md-2">
                                                        <label><input type="checkbox" class="select-box"><i class="input-helper"></i></label>
                                                    </div>
                                                    <div class="col-md-8 div-label">
                                                    <h3><?= $exercicio->getExercicio()->getName() ?></h3>
                                                        <h4><?= $exercicio->getSeries() ?> x <?= $textoRepeticoes ?></h4> 
                                                    </div>
                                                    <div class="col-md-2 div-img" style="padding: 0 !important;" onclick="abrirModal('<?= $baseUrl . 'uploads/exercicios/' . $exercicio->getExercicio()->getPicture() ?>')" >
                                                        <i class="fa fa-camera" aria-hidden="true"></i>
                                                        <!-- <img class="img-exerc" loading="lazy" src="<?= $baseUrl . 'uploads/exercicios/' . $exercicio->getExercicio()->getPicture() ?>" onclick="abrirModal(this.src)" style="cursor: pointer;border-radius: 10px;"> -->
                                                    </div>
                                                </div>
                                            </div>
                                        <?php 
                                        } 
                                    endforeach;
                                    ?>
                                </div>
                            </div>

                            <div class="div-btns">
                                <button onclick="finalizar()" type="submit" class="btn btn-sync btnAluno m-t-10">Finalizar Treino</button>
                            </div>
                    </div>
                </div>
            </div>
        </div>
        
    </section>
    <div id="imagemModal" class="modal-img" onclick="fecharModal()">
        <span class="fechar">&times;</span>
        <img class="modal-img-conteudo" id="imagemModalConteudo">
    </div>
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
    let seconds = 0;
    let timerInterval = null;

    function updateDisplay() {
    const hrs = String(Math.floor(seconds / 3600)).padStart(2, '0');
    const mins = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
    const secs = String(seconds % 60).padStart(2, '0');
    document.getElementById("display").textContent = `${hrs}:${mins}:${secs}`;
    }

    function start() {
    if (!timerInterval) {
        timerInterval = setInterval(() => {
        seconds++;
        updateDisplay();
        }, 1000);
        document.getElementById("start-btn").style.display = "none";
        document.getElementById("pause-btn").style.display = "inline-block";
    }
    }

    function pause() {
    clearInterval(timerInterval);
    timerInterval = null;
    document.getElementById("pause-btn").style.display = "none";
    document.getElementById("start-btn").style.display = "inline-block";
    }

    function reset() {
    clearInterval(timerInterval);
    timerInterval = null;
    seconds = 0;
    updateDisplay();
    document.getElementById("pause-btn").style.display = "none";
    document.getElementById("start-btn").style.display = "inline-block";
    }


    const presencasSemana = <?= json_encode($diasSemana) ?>;
    console.log(presencasSemana);

    // const dataHoje = new Date().toISOString().slice(0, 10);

   
    // const chaveTempo = `inicio_treino_${treinoId}`;
   
    // if (!localStorage.getItem(chaveTempo)) {
    //     localStorage.setItem(chaveTempo, Date.now());
    // }

    // function formatarTempo(segundos) {
    //     const horas = Math.floor(segundos / 3600);
    //     const minutos = Math.floor((segundos % 3600) / 60);
    //     const segundosRestantes = segundos % 60;

    //     return `${String(horas).padStart(2, '0')}:${String(minutos).padStart(2, '0')}:${String(segundosRestantes).padStart(2, '0')}`;
    // }

    // const tempoElement = document.getElementById("tempo");

    // function atualizarTempo() {
    //     const inicio = parseInt(localStorage.getItem(chaveTempo), 10);
    //     const agora = Date.now();
    //     const segundos = Math.floor((agora - inicio) / 1000);
    //     tempoElement.textContent = formatarTempo(segundos);
    // }

    // setInterval(atualizarTempo, 1000);


    // function zerarCronometro() {
    //     localStorage.removeItem(chaveTempo);
    //     tempoElement.textContent = "00:00:00";
    // }

    function formatarTempoModal(segundos) {
        const hrs = String(Math.floor(segundos / 3600)).padStart(2, '0');
        const mins = String(Math.floor((segundos % 3600) / 60)).padStart(2, '0');
        const secs = String(segundos % 60).padStart(2, '0');
        return `${hrs}:${mins}:${secs}`;
    }

    function finalizar() {
    const checkboxes = document.querySelectorAll('.select-box');
    const todosMarcados = Array.from(checkboxes).every(cb => cb.checked);

    if (!todosMarcados) {
        Swal.fire({
            title: 'Atenção!',
            text: 'Você precisa marcar todos os exercícios para finalizar o treino.',
            icon: 'warning'
        });
        return;
    }

    Swal.fire({
        title: 'Foto do Treino',
        html: `
            <input type="file" id="fotoTreino" class="swal2-file" accept="image/*" aria-label="Foto do Treino">
            
        <div id="statusFoto"
             style="margin-top:8px; font-size:13px; color:#aaa;">
            Nenhuma foto anexada
        </div>
            <div style="margin-top:10px; text-align:left;">
                <label style="cursor:pointer;">
                    <input type="checkbox" id="compartilhouInstagram">
                    Compartilhei no Instagram
                </label>
            </div>
        `,
        confirmButtonText: 'Confirmar',
        showCancelButton: true,
        cancelButtonText: 'Cancelar',
        allowOutsideClick: false,
        didOpen: () => {
        const inputFile = document.getElementById('fotoTreino');
        const status = document.getElementById('statusFoto');

        inputFile.addEventListener('change', () => {
            if (inputFile.files.length > 0) {
                status.innerHTML = '✔ Foto anexada';
                status.style.color = '#28a745';
            } else {
                status.innerHTML = 'Nenhuma foto anexada';
                status.style.color = '#aaa';
            }
        });
    },

        preConfirm: () => {
        const file = document.getElementById('fotoTreino').files[0];
        const compartilhouInstagram = document.getElementById('compartilhouInstagram').checked;

        if (!file) {
            Swal.showValidationMessage('A foto do treino é obrigatória');
            return false;
        }

        if (!file.type.startsWith('image/')) {
            Swal.showValidationMessage('Envie apenas imagens');
            return false;
        }

        return {
            file,
            compartilhouInstagram
        };
    }
    }).then((result) => {
        if (result.isConfirmed) {
            finalizarTreino();
        }
    });
}

function finalizarTreino() {
    const diasSemana = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
    const hoje = new Date();
    const diaSemana = diasSemana[hoje.getDay()];
    const formData = new FormData();

    const compartilhouInstagram =
        document.getElementById('compartilhouInstagram')?.checked ? 1 : 0;
    
    formData.append('compartilhou_instagram', compartilhouInstagram);

    const dataHoje = new Date().toISOString().slice(0, 10);
    const treinoId = 'treino_' + <?= $aluno->getId() ?> + '_' + dataHoje;
    const chaveTempo = `inicio_treino_${treinoId}`;
    const [ano, mes, dia] = dataHoje.split('-');
    const dataFormatada = `${dia}/${mes}`;

    const inicio = parseInt(localStorage.getItem(chaveTempo), 10);
    const agora = Date.now();
    const tempoSegundos = Math.floor((agora - inicio) / 1000);

    const tempoFinal = formatarTempoModal(seconds);
    const htmlPresenca = gerarPresencaSemanaHTML(presencasSemana);

    Swal.fire({
        title: '<i class="fas fa-dumbbell" style="color:#9b9b9b; font-size: 60px;"></i><br>Treino Finalizado!',
        html: `
            <h4 style="margin-bottom: 20px;margin-top: -10px;color:#fff;">
                ${dataFormatada} - ${diaSemana}
            </h4>
            <h4 style='color:#fff'>Tempo: ${tempoFinal}</h4>
            ${htmlPresenca}
        `,
    }).then(() => {
        $.ajax({
            url: baseUrl + 'aluno/registrar-presenca/' + <?= $aluno->getId() ?>,
            type: 'POST',
            dataType: 'json',
            data: formData,
            processData: false, // 🔴 obrigatório
            contentType: false, // 🔴 obrigatório
            success: function () {
                window.location.href = "<?= $baseUrl . 'aluno' ?>";
            },
            error: function () {
                Swal.fire("Erro", "Não foi possível registrar a presença.", "error");
            }
        });
    });
}




        function abrirModal(src) {
            document.getElementById("imagemModal").style.display = "block";
            document.getElementById("imagemModalConteudo").src = src;
        }
        function fecharModal() {
            document.getElementById("imagemModal").style.display = "none";
        }

        function gerarPresencaSemanaHTML(presencas) {
            const dias = ['D', 'S', 'T', 'Q', 'Q', 'S', 'S']; // Domingo a Sábado
            const hoje = new Date().getDay(); // Índice do dia atual (0 a 6)

            let html = '<div style="display: flex; gap: 5px; justify-content: center; margin-top: 10px;">';

            presencas.forEach((p, index) => {
                const presente = p.presente || index === hoje; // Marca se tem presença OU se é hoje

                html += `
                    <div style="
                        width: 35px;
                        height: 35px;
                        font-size: 18px;
                        background-color: ${presente ? '#d62619' : '#7f7f7f'};
                        color: ${presente ? 'white' : 'black'};
                        display: flex;

                        align-items: center;
                        justify-content: center;
                        font-weight: bold;
                        font-family: sans-serif;
                        ">
                        ${dias[index]}
                    </div>
                `;
            });

            html += '</div>';
            return html;
        }

</script>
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
            background-color:linear-gradient(278deg, #1f2229, #1f2229);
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
