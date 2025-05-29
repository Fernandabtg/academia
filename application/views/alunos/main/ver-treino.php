<?php

use Entities\Credenciamento;
use Helpers\List_data_helper;
use Entities\Alunos;

/**
 * @var \Entities\Alunos $aluno
 */

$this->load->helper('form');

$presencasAgrupadas = [];
if (isset($presencasMes)) {
    foreach ($presencasMes as $p) {
        $data = $p->getDateCreated()->format('Y-m-d');
        $presencasAgrupadas[$data] = true; // Marca que teve presença nesse dia
    }
}

// Gera a semana atual (domingo a sábado)
$hoje = new DateTime();
$inicioSemana = (clone $hoje)->modify('last sunday');

$diasSemana = [];
for ($i = 0; $i < 7; $i++) {
    $data = (clone $inicioSemana)->modify("+$i days")->format('Y-m-d');
    $diasSemana[] = [
        'data' => $data,
        'presente' => isset($presencasAgrupadas[$data])
    ];
}
?>

<head>
    <script src="<?= base_url() ?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/bower_components/font-awesome/css/font-awesome.min.css">
</head>

<body>
    <section class="container-box">
        <div class="card-box" style="padding: 1% 5%;margin:0!important;background:<?= GTS_CONFIG_ENV['primary_color'] ?>">
            <div class="logo" style="display:flex; justify-content: center; align-items: center; margin-top: 10px;">
                <a style="display: flex; justify-content: center; margin-bottom: 10px;" href="<?= base_url() . "aluno" ?>">
                    <img class="logoHeader" src="<?= $baseUrl . GTS_CONFIG_ENV["logo_img"] ?>" style="width: 85%; max-width: 80%; margin: 10px; align-self: center;">
                </a>
            </div>
            <div class="card" style="background:<?= GTS_CONFIG_ENV['secondary_color'] ?>;border-radius: 20px;padding-bottom: 3%;">
                <div class="card-header">
                    <div style="display: inline-flex;align-items: center;border-bottom: 1px solid #fff;padding-bottom: 15px;">
                        <div class="profile-wrapper" id="profile-display" style="background-image: url('<?= base_url() . $aluno->getPicture() ?: '' ?>')">
                            <?php if (!$aluno->getPicture()): ?>
                                <i class="fas fa-user" style="font-size: 38px;"></i>
                            <?php endif; ?>
                        </div>
                        <div style="margin-left: 20px;">
                            <h3 style="font-family:'<?= GTS_CONFIG_ENV["font-bold"] ?>'; margin-left:1%; color: #fff;"><b><?= $aluno->getName() ?></b></h3>
                        </div>
                    </div>
                    <h1 style="font-family:'<?= GTS_CONFIG_ENV["font-bold"] ?>'; margin-top: 15px;margin-left: 1%;color: #fff"><b><?= $treino->getName() ?></b></h1>
                    <h2 style="font-family:'<?= GTS_CONFIG_ENV["font-bold"] ?>'; margin-top: 10px;margin-left: 1%;color: #fff;font-size: 22px;"><?= $treino->getGruposMusculares() ?></h2>
                    <h4 style="font-family:'<?= GTS_CONFIG_ENV["font-bold"] ?>'; margin-left: 1%;color: #fff"><b><?= $dataHoje ?> - <?= $diaSemana ?></b></h4>
                    <div id="div-crono"><div id="tempo">00:00:00</div></div>
                </div>
                <div class="card-body card-padding" style="padding: 0 !important;">
                    <div class="container" style="padding: 0 !important;">
                            <div style="border-bottom: 1px solid #d7d7d7;display:flex;justify-content:center;">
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
                                                        <h2><?= $e->getExercicio()->getName() ?></h2>
                                                        <div class="div-exerc">
                                                            <div class="checkbox">
                                                                <label><input type="checkbox" class="select-box"><i class="input-helper"></i></label>
                                                            </div>
                                                            <div class="col-md-5 div-label">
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
                                                            <div class="col-md-7 div-img" style="padding: 0 !important;">
                                                                <img class="img-exerc" loading="lazy" src="<?= $baseUrl . 'uploads/exercicios/' . $e->getExercicio()->getPicture() ?>" onclick="abrirModal(this.src)" style="cursor: pointer;border-radius: 10px;">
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
                                                <h2><?= $exercicio->getExercicio()->getName() ?></h2>
                                                <div class="div-exerc">
                                                    <div class="checkbox">
                                                        <label><input type="checkbox" class="select-box"><i class="input-helper"></i></label>
                                                    </div>
                                                    <div class="col-md-5 div-label">
                                                        <h4><?= $exercicio->getSeries() ?> x <?= $textoRepeticoes ?></h4> 
                                                    </div>
                                                    <div class="col-md-7 div-img" style="padding: 0 !important;">
                                                        <img class="img-exerc" loading="lazy" src="<?= $baseUrl . 'uploads/exercicios/' . $exercicio->getExercicio()->getPicture() ?>" onclick="abrirModal(this.src)" style="cursor: pointer;border-radius: 10px;">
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
                                <a href="<?= $baseUrl . 'aluno'?>" class="btn btnVoltar">Voltar</a>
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
    <?php $this->load->view('alunos/footer'); ?>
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
    
    const presencasSemana = <?= json_encode($diasSemana) ?>;
    console.log(presencasSemana);

    const dataHoje = new Date().toISOString().slice(0, 10);

    const treinoId = 'treino_' + <?= $aluno->getId() ?> + '_' + <?= $treino->getId() ?> + '_' + dataHoje ;
    const chaveTempo = `inicio_treino_${treinoId}`;
   
    if (!localStorage.getItem(chaveTempo)) {
        localStorage.setItem(chaveTempo, Date.now());
    }

    function formatarTempo(segundos) {
        const horas = Math.floor(segundos / 3600);
        const minutos = Math.floor((segundos % 3600) / 60);
        const segundosRestantes = segundos % 60;

        return `${String(horas).padStart(2, '0')}:${String(minutos).padStart(2, '0')}:${String(segundosRestantes).padStart(2, '0')}`;
    }

    const tempoElement = document.getElementById("tempo");

    function atualizarTempo() {
        const inicio = parseInt(localStorage.getItem(chaveTempo), 10);
        const agora = Date.now();
        const segundos = Math.floor((agora - inicio) / 1000);
        tempoElement.textContent = formatarTempo(segundos);
    }

    setInterval(atualizarTempo, 1000);


    function zerarCronometro() {
        localStorage.removeItem(chaveTempo);
        tempoElement.textContent = "00:00:00";
    }

    function formatarTempoModal(segundos) {
        const horas = Math.floor(segundos / 3600);
        const minutos = Math.floor((segundos % 3600) / 60);
        const segundosRestantes = segundos % 60;

        let resultado = '';

        if (horas > 0) {
            resultado += `${horas}h `;
            resultado += `${minutos}min`;
        } else {
            resultado += `${minutos}min `;
            resultado += `${segundosRestantes}s`;
        }


        return resultado.trim();
    }

    function finalizar() {
        const checkboxes = document.querySelectorAll('.select-box');
        const todosMarcados = Array.from(checkboxes).every(cb => cb.checked);

        if (!todosMarcados) {
            Swal.fire({
                title: 'Atenção!',
                text: 'Você precisa marcar todos os exercicios para finalizar o treino.',
                icon: 'warning'
            });
            return;
        }
        const diasSemana = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
        const hoje = new Date();
        const diaSemana = diasSemana[hoje.getDay()];

        const dataHoje = new Date().toISOString().slice(0, 10);
        const treinoId = 'treino_' + <?= $aluno->getId() ?> + '_' + <?= $treino->getId() ?> + '_' + dataHoje;
        const chaveTempo = `inicio_treino_${treinoId}`;
        const [ano, mes, dia] = dataHoje.split('-');
        const dataFormatada = `${dia}/${mes}`;

        const inicio = parseInt(localStorage.getItem(chaveTempo), 10);
        const agora = Date.now();
        const tempoSegundos = Math.floor((agora - inicio) / 1000);

        const tempoFinal = formatarTempoModal(tempoSegundos);
        const htmlPresenca = gerarPresencaSemanaHTML(presencasSemana);

        Swal.fire({
            title: '<i class="fas fa-dumbbell" style="color:#333; font-size: 60px;"></i><br>Treino Finalizado!',
 
             html: `
                <h4 style="margin-bottom: 20px;margin-top: -10px;">${dataFormatada} - ${diaSemana}</h4>
                <h4>Tempo: ${tempoFinal}</h4>
                <span style="margin: 10px"> Frequência </span>
                <br/>
                ${htmlPresenca}
            `,
        }).then(() => {
            zerarCronometro();

            $.ajax({
                url: baseUrl + 'aluno/registrar-presenca/' + <?= $aluno->getId() ?>,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    window.location.href = "<?= $baseUrl . 'aluno'?>";
                },
                error: function() {
                    Swal.fire("Erro", "Não foi possível registrar a presença. Tente novamente.", "error");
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
                        border-radius: 50%;
                        background-color: ${presente ? '#d62619' : '#e0e0e0'};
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
        font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';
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
        font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';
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
        border: 2px solid #a70808;
        border-radius: 12px;
        margin-bottom: 25px;
        background: #fff;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .text-biset {
        color: #a70808;
        width: 100%;
        padding: 10px 30px;
        border-bottom: 1px solid #a70808;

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
    .div-exer {
        background: #fff;
        border-radius: 10px;
        margin: 20px 0;
        padding: 10px;
    }
    .div-exerc {
         display: flex;
        align-items: center;
       
    }
    .checkbox .input-helper:before {
        width: 28px;
        height: 28px;
        border-radius: 5px;
        border-color: #a70808;
    }
    .checkbox .input-helper:after { 
        font-size: 22px !important;
    }
    .checkbox input:checked+.input-helper:before, .radio input:checked+.input-helper:before {
        background-color: <?= GTS_CONFIG_ENV['primary_color']?>;
        border-color: #000;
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
    .form-check,
    .form-check-label {
        cursor: pointer;
    }

    .card-box {
        min-height: 100vh;
    }
    .btnAluno {
        background-color: #000;
        color: #fff;
        padding: 15px 30px;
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
    .card-body {
        border: 1px solid #e1e1e1;
        border-radius: 8px;
        margin: 3% 6%;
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

    .fa-search {
        font-size: 17px;
        padding: 10px;
    }
    .div-label {
        width: 150px;
    }
    
    .div-img {
         width: 100px;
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
            margin-bottom: 100px;
            min-height: 70vh;
        }

        #logoFooter {
            width: 25% !important;
        }
        .container,
        .card-body,
        .div-treino {
            margin: 0 !important;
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
    }
    div:where(.swal2-container) div:where(.swal2-html-container) {
        font-size: 15px;
        color: #000;
    }
    div:where(.swal2-container) button:where(.swal2-styled):not([disabled]) {
        background: #000;
        font-size: 14px;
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
