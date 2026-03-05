<h4?php

use Doctrine\ORM\Mapping\Entity;
?>
<?php
setlocale(LC_TIME, 'pt_BR.utf8', 'pt_BR', 'portuguese');


$dataHoje = new DateTime();
$dataNascimento = DateTime::createFromFormat('d/m/Y',$object->getDtNascimento());

// Comparar somente mês e dia
if ($dataHoje->format('m-d') === $dataNascimento->format('m-d')) {
    $mensagem = "🎉 Feliz Aniversário, {$object->getName()}! <br/> Que seu dia seja incrível! 🥳";
} else {
    $mensagem = null;
}
?>
<head>
    <script src="<?= base_url() ?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

</head>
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


<div class="logo" style="display:flex; justify-content: center; align-items: center; margin: 10px;margin-right: 20px;">
    <a href="<?= base_url() . "aluno" ?>" style="display: flex; justify-content: center;">
        <img class="logoHeader" src="<?= $baseUrl . GTS_CONFIG_ENV["logo_img"] ?>" style="width: 85%; max-width: 80%; margin: 10px; align-self: center;">
    </a>
    <button type="button" id=logout class="logout100-form-btn" style="width: 30px;" onclick="window.location.href='<?= base_url('aluno/logout') ?>'">
        <i class="fa-solid fa-right-to-bracket icon-exit"></i> 
    </button>    
</div>
<div class="card dados-colab">
    <div class="card-header">
        <div style="display: inline-flex;align-items: center;">
            <div class="profile-wrapper" id="profile-display" style="background-image: url('<?= base_url() . $object->getPicture() ?: '' ?>')">
                <?php if (!$object->getPicture()): ?>
                    <i class="fas fa-user" style="font-size: 38px;"></i>
                <?php endif; ?>
            </div>
            <div style="margin-left: 20px;">
                <h3 style="font-family:<?= GTS_CONFIG_ENV["font-bold"] ?>; margin-left:1%; color: #fff;"><b><?= $object->getName() ?></b></h3>
                <span class="text-left" style="font-family:<?= GTS_CONFIG_ENV["font-roman"] ?>; font-size:19px; color:#787878; margin-left:1%">Seja bem vindo(a)!</span>
            </div>
        </div>
            <div class="col-md-4" style="margin-top: 10px;">
                <a  href="<?= $baseUrl . 'aluno/alphacoins/' . $object->getId() ?>" id="ver-alphacoins" class="btn btnCoins">
                <i class="fa-solid fa-coins" style="margin-right: 10px;"></i>
                <?= $object->getPontos() ?> AlphaCoins</a>
            </div>
        </div>
        <!-- <div class="card-heade">
            <div style="display: flex;justify-content: center;">
                <div class="col-md-6" style="border-right: 0px solid #f3f3f3;">
                    <a id="ver-avisos" class="btn btnDiv">
                    <i class="icons fa-solid fa-triangle-exclamation"></i> Avisos</a>
                </div>
                <div class="col-md-6">
                    <a  href="<?= $baseUrl . 'aluno/produtos/' . $object->getId() ?>" id="ver-produtos" class="btn btnDiv">
                    <i class="icons fa-solid fa-jar"></i>Produtos</a>
                </div>
            </div>
    </div> -->
            <div class="card-header" style="margin: 2% 5%;width: 90%;">
                <h4 style="color: #fff;">Hoje</h4>
                   
                <div>
                        <p style="margin:0; font-size:14px; color:#bbb;"> Treino</p>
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
            </div>

    <?php if ($mensagem): ?>
        <div class="aniversario">
            <?= $mensagem ?>
        </div>
    <?php endif; ?>
    
   
    <div style="display: flex;justify-content: center;">
            <div class="col-md-4">
                <a id="ver-treinos" class="btn btnAlunoTreino">
                <i class="fa-solid fa-dumbbell" style="font-size: 25px;"></i>
                    Treinos</a>
            </div>
            <div class="col-md-4">
                <a  href="<?= $baseUrl . 'aluno/medidas/' . $object->getId() ?>" id="ver-medidas" class="btn btnAlunoTreino">
                <i class="fa-solid fa-chart-simple" style="font-size: 25px;"></i>
                    Medidas</a>
            </div>
        </div> 
           

            <!-- <div class="div-medidas" style="display: none;">
                <?php if (!empty($medidas)): ?>
                <?php
                    // Pega as datas para o cabeçalho
                    $datas = [];
                    foreach ($medidas as $m) {
                        $datas[] = $m->getDateCreated()->format('d/m');
                    }
                ?>

                <div class="table-responsive m-t-10">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Medida</th>
                                <?php foreach ($datas as $d): ?>
                                    <th><?= $d ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $campos = [
                                    'Peso' => 'getPeso',
                                    'Altura' => 'getAltura',
                                    'IMC' => 'getImc',
                                    'Abdômen' => 'getAbdomem',
                                    'Cintura' => 'getCintura',
                                    'Quadril' => 'getQuadril',
                                    'Peito' => 'getPeito',
                                    'Coxa' => 'getCoxa',
                                    'Panturrilha' => 'getPanturilha',
                                    'Bíceps' => 'getBiceps',
                                    'Antebraço' => 'getAntebraco',
                                ];

                                foreach ($campos as $label => $metodo):
                            ?>
                                <tr>
                                    <td><?= $label ?></td>
                                    <?php foreach ($medidas as $m): ?>
                                        <td <?= in_array($label, ['IMC']) ? 'style="white-space: normal"' : '' ?>>
                                            <?= call_user_func([$m, $metodo]) ?>
                                            <?= in_array($label, ['Peso']) ? 'kg' : (in_array($label, ['Altura']) ? 'cm' : (in_array($label, ['IMC']) ? '' : 'cm')) ?>
                                           
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="color: white;margin-left: 50px;">Não há medidas cadastradas.</div>
            <?php endif ?>

            
            </div> -->
            <?php 

            if (!empty($pagamento)) {

                $hoje = new DateTime();
                $diaVenc = (int)$object->getDiaVencimento();

                // Ordena pagamentos
                usort($pagamento, function($a, $b) {
                    return $a->getDateCreated() <=> $b->getDateCreated();
                });

                $ultimoPagamento = end($pagamento);
                $dataPagamento = $ultimoPagamento->getDateCreated();

                if ($diaVenc) {

                    // Criar vencimento do mês atual
                    $vencimentoAtual = new DateTime();
                    $vencimentoAtual->setDate(
                        (int)$hoje->format('Y'),
                        (int)$hoje->format('m'),
                        $diaVenc
                    );

                    // Criar vencimento anterior
                    $vencimentoAnterior = clone $vencimentoAtual;
                    $vencimentoAnterior->modify('-1 month');

                    // Criar vencimento do próximo
                    $vencimentoProximo = clone $vencimentoAtual;
                    $vencimentoProximo->modify('+1 month');


                    // --------------------------------------------------------------------
                    // REGRAS DEFINITIVAS (CORRIGIDAS)
                    // --------------------------------------------------------------------

                    if ($dataPagamento >= $vencimentoAnterior && $dataPagamento < $vencimentoAtual) {
                        // Pagamento válido para o mês atual
                        $vencimentoCoberto = clone $vencimentoAtual;
                    
                    } elseif ($dataPagamento >= $vencimentoAtual && $dataPagamento < $vencimentoProximo) {
                        // Pagamento antecipado
                        $vencimentoCoberto = clone $vencimentoProximo;
                    
                    } else {
                        // Pagamento antigo → vencido
                        $vencimentoCoberto = clone $vencimentoAnterior;
                    }
                    


                    // --------------------------------------------------------------------
                    // AGORA VERIFICAR STATUS 
                    // --------------------------------------------------------------------
                    if ($hoje <= $vencimentoCoberto) {
                        $dias = (int)$hoje->diff($vencimentoCoberto)->format('%a');
                        $status = "Em dia";
                        $diasTexto = "$dias dias restantes";
                    } else {
                        $dias = -(int)$hoje->diff($vencimentoCoberto)->format('%a');
                        $status = "Vencido";
                        $diasTexto = abs($dias) . " dias vencidos";
                    }

                } 
                else {
                    // Sem dia fixo → 30 dias
                    $proxVencimento = (clone $dataPagamento)->modify('+30 days');
                    $dias = (int)$hoje->diff($proxVencimento)->format('%r%a');
                    if ($dias >= 0) {
                        $status = "Em dia";
                        $diasTexto = "$dias dias restantes";
                    } else {
                        $status = "Vencido";
                        $diasTexto = abs($dias) . " dias vencidos";
                    }
                }
            } 
            else {
                $status = null;
            }
            ?>
                
            <div class="card-header" style="margin: 3% 5% 7%;width: 90%;">
                <div class="card-status">
                    <?php if ($status): ?>
                        <h4 style="color: #fff;">Status Pagamento</h4>
                        <h3 style="color:#ef4343;margin: 0 !important;"> <?= $status ?> </h3>
                        <h5 style="color: #909090;">Dia do seu vencimento: <?= $object->getDiaVencimento() ? $object->getDiaVencimento() :  strftime('%d de %B', $proxVencimento->getTimestamp()); ?></h5>
                        <h5 style="color: #909090;"><?= $diasTexto ?></h5>
                    <?php else: ?>
                        <div>Não há pagamentos registrados.</div>
                    <?php endif; ?>
                   
                    <?php 
                    $exibiuTitulo = false; ?>
                    <?php foreach ($object->getPagamento() as $p) : ?>
                        <?php if ($p->getProduto() != '' && $p->getPago() == false): ?>
                            <hr>
                          <?php if (!$exibiuTitulo): ?>
                                            <h5 style="color: #909090;">Produtos pendentes de pagamento:</h5>
                                <?php $exibiuTitulo = true;
                                    endif;
                                ?>
                            <h5 style="color: #909090;"><?= $p->getProduto() ?> - <?= $p->getFormaPagamento() ?></h5>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <i class="fa-solid fa-money-check-dollar"
                    style="position: absolute; top: 20px; right: 20px; color: #9d9d9d; font-size: 20px;"></i>
            </div>
            
            <?php
                $presencasAgrupadas = [];
                if (isset($presencasMes)) {
                    foreach ($presencasMes as $p) {
                        $data = $p->getDateCreated()->format('Y-m-d');
                        $presencasAgrupadas[$data] = true;
                    }
                }

                // total de dias do mês atual
                $hoje = new DateTime();
                $mesAtual = $hoje->format('m');
                $anoAtual = $hoje->format('Y');
                $diasNoMes = cal_days_in_month(CAL_GREGORIAN, $mesAtual, $anoAtual);

                $diasUteisMes = 0;
                for ($dia = 1; $dia <= $diasNoMes; $dia++) {
                    $data = new DateTime("$anoAtual-$mesAtual-$dia");
                    $diaSemana = $data->format('N'); // 1 (segunda) até 7 (domingo)
                    if ($diaSemana >= 1 && $diaSemana <= 5) {
                        $diasUteisMes++;
                    }
                }

                $presencasMesCount = count($presencasAgrupadas);

                $metaMes = $diasUteisMes;
                $percentualMes = min(100, round(($presencasMesCount / $metaMes) * 100));

    

                $metaSemana = 5;
                $percentualSemana = min(100, round(($presencasSemana / $metaSemana) * 100));
                ?>

               
                <div class="card-header" style="margin: 2% 5%;width: 90%;">
                    <h4 style="color: #fff;">Frequência</h4>
                    <!-- Dados Semana -->
                    <div>
                        <p style="margin:0; font-size:14px; color:#bbb;">Esta semana</p>
                        <h3 style="margin:0;color: #ef4343;"><?= $presencasSemana ?> <?= $presencasSemana == 1 ? 'dia' : 'dias' ?></h3>
                        <p style="margin:0; font-size:13px; color:#999;">Semana <?= $hoje->format('W'); ?></p>
                        <div class="progress" style="height:8px; margin-top:8px; background:#444;">
                            <div class="progress-bar" role="progressbar" style="width: <?= $percentualSemana ?>%; background:#ef4343;" 
                                aria-valuenow="<?= $percentualSemana ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small style="color:#bbb;"><?= $percentualSemana ?>% da meta semanal alcançada</small>
                    </div>
                    <hr style="border-color:#444;">
                    <!-- Dados Mês -->
                    <div style="margin-bottom: 20px;">
                        <p style="margin:0; font-size:14px; color:#bbb;">Este mês</p>
                        <h3 style="margin:0;color: #ef4343;"><?= $presencasMesCount ?> <?= $presencasMesCount == 1 ? 'dia' : 'dias' ?></h3>
                        <p style="margin:0; font-size:13px; color:#999;"><?= strftime('%B de %Y', $hoje->getTimestamp()); ?></p>
                        <div class="progress" style="height:8px; margin-top:8px; background:#444;">
                            <div class="progress-bar" role="progressbar" style="width: <?= $percentualMes ?>%; background:#ef4343;" 
                                aria-valuenow="<?= $percentualMes ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small style="color:#bbb;"><?= $percentualMes ?>% da meta mensal alcançada</small>
                    </div>
                    <i class="fa-solid fa-chart-line"
                    style="position: absolute; top: 20px; right: 20px; color: #9d9d9d; font-size: 20px;"></i>
                </div>
            </div>
    </div>
</div>

<div id="profile-modal">
    <div id="profile-modal-content">
        <div style="display: flex;justify-content: space-between;">
            <h3 style="color: #fff;" >Foto de Perfil</h3>
            <span id="modal-close" style="color: #f3f3f3; font-size: 25px;">&times;</span>
        </div>
        <div id="modal-photo-display">
            <?php if ($object->getPicture()): ?>
                <img id="preview" src="<?= base_url() . $object->getPicture() ?>">
            <?php else: ?>
                <i class="fas fa-user-circle" style="font-size: 120px; color: #ccc;"></i>
            <?php endif; ?>
        </div>
        <button type="button" class="btnFoto" id="btn-alterar-foto">Alterar Foto</button>
        <form id="upload-form" enctype="multipart/form-data">
            <input type="file" name="foto" id="foto-input" accept="image/*" style="display: none;">
            <button type="submit" class="btnFoto" id="btn-salvar" style="display: none;">Salvar Foto</button>
        </form>
    </div>
</div>

<!-- Modal de Treinos -->
<div id="treino-modal">
    <div id="treino-modal-content">
        <div style="display: flex;justify-content: space-between;">
            <h3 style="color: #f3f3f3;">Meus Treinos</h3>
            <span id="modal-close-treino" style="color: #f3f3f3; font-size: 25px;">&times;</span>
        </div>
        <a href="<?= $baseUrl . 'aluno/treino' ?>" class="btnTreino treino-name">
            <i class="fa-solid fa-dumbbell"></i>
                Registrar Presença
            </a>
        <?php foreach ($treinos as $treino): ?>
            <a href="<?= $baseUrl . 'aluno/treino/' . $treino->getId() ?>" class="btnTreino treino-name">
            <i class="fa-solid fa-dumbbell"></i>
                <?= $treino->getName() ?>
               <h5 style="margin: 0 !important;color: #fff;"> <?= $treino->getGruposMusculares() ?></h5>
            </a>

        <?php endforeach ?>
    </div>
</div>

<!-- Modal de Avisos -->
<?php if (!empty($avisos)): ?>
<div id="aviso-modal">
    <div id="aviso-modal-content">
        <div style="display: flex;justify-content: flex-end;">
            <i class="fa-solid fa-triangle-exclamation" style="color: #b8b8b8; font-size: 50px;margin-right: 30%;"></i>
            <span id="modal-close-aviso" style="color: #f3f3f3; font-size: 25px;">&times;</span>
        </div>
        <h3 style="color: #f21919;">AVISOS IMPORTANTES</h3>
            <h4 style="color: #fff;margin-top: 20px;">
                <?php foreach ($avisos as $index => $aviso): ?>
                    <?= $aviso->getMensagem() ?>
                    <?php if ($index < count($avisos) - 1): ?>
                        <hr style="border: 0; border-top: 1px solid #555; margin: 10px 0;">
                    <?php endif; ?>
                <?php endforeach ?>
            </h4>
    </div>
</div>
<?php endif; ?>
<script>

    document.addEventListener("DOMContentLoaded", function() {
        const modal = document.getElementById("aviso-modal");
        const closeBtn = document.getElementById("modal-close-aviso");

        // Exibir assim que a página carregar
        modal.style.display = "flex";

        // Fechar no clique do X
        closeBtn.onclick = function() {
            modal.style.display = "none";
        };

        // Fechar clicando fora do conteúdo
        window.onclick = function(e) {
            if (e.target === modal) {
                modal.style.display = "none";
            }
        };
    });


    let seconds = 0;
    let timerInterval = null;
    
    window.addEventListener('load', () => {
        const inicio = localStorage.getItem('inicio_cardio');

        if (inicio) {
            timerInterval = setInterval(updateByTimestamp, 1000);
            document.getElementById("start-btn").style.display = "none";
            document.getElementById("pause-btn").style.display = "inline-block";
            updateByTimestamp();
        }
    });

    function updateByTimestamp() {
        const inicio = parseInt(localStorage.getItem('inicio_cardio'), 10);
        if (!inicio) return;

        const agora = Date.now();
        const diff = Math.floor((agora - inicio) / 1000);

        seconds = diff;
        updateDisplay();
    }

    function updateDisplay() { 
        const hrs = String(Math.floor(seconds / 3600)).padStart(2, '0'); 
        const mins = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0'); 
        const secs = String(seconds % 60).padStart(2, '0'); 
        document.getElementById("display").textContent = `${hrs}:${mins}:${secs}`;
    }

    function start() {
        if (!timerInterval) {

            if (!localStorage.getItem('inicio_cardio')) {
                localStorage.setItem('inicio_cardio', Date.now());
            }

            timerInterval = setInterval(updateByTimestamp, 1000);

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

    // 🔥 APAGA o início do treino salvo
    localStorage.removeItem('inicio_cardio');

    document.getElementById("pause-btn").style.display = "none";
    document.getElementById("start-btn").style.display = "inline-block";
}

    const profileWrapper = document.getElementById("profile-display");
    const modal = document.getElementById("profile-modal");
    const btnAlterar = document.getElementById("btn-alterar-foto");
    const fotoInput = document.getElementById("foto-input");
    const btnSalvar = document.getElementById("btn-salvar");
    const modalPhotoDisplay = document.getElementById("modal-photo-display");
    const modalClose = document.getElementById("modal-close");
    const modalCloseTreino = document.getElementById("modal-close-treino");
    const treinoModal = document.getElementById("treino-modal");
    const modalCloseMedidas = document.getElementById("modal-close-medidas");
    const medidasModal = document.getElementById("medidas-modal");
    const MedidasWrapper = document.getElementById("ver-medidas");
  

    // Abrir o modal
    profileWrapper.addEventListener("click", () => {
    modal.style.display = "flex";
    btnAlterar.style.display = "inline-block";
    btnSalvar.style.display = "none";
    });

    // Fechar o modal
    modalClose.addEventListener("click", () => {
    modal.style.display = "none";
    });

    // Abrir explorador ao clicar em "Alterar Foto"
    btnAlterar.addEventListener("click", () => {
    fotoInput.click();
    });

    modalCloseTreino.addEventListener("click", () => {
        treinoModal.style.display = "none";
    });
    


    // Atualiza imagem e mostra botão salvar
    fotoInput.addEventListener("change", function () {
    const file = this.files[0];
    if (file) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.style.width = "200px";
        img.style.height = "200px";
        img.style.borderRadius = "50%";
        img.style.objectFit = "cover";

        modalPhotoDisplay.innerHTML = '';
        modalPhotoDisplay.appendChild(img);
        btnSalvar.style.display = "inline-block";
        btnAlterar.style.display = "none";
    }
    });

    // Envio da imagem via AJAX
    document.getElementById("upload-form").addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);

    $.ajax({
        url: baseUrl + 'Aluno/Main/salvarFotoPerfil/' + <?= $object->getId() ?>,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
        if (response.status) {
            notify('Foto do perfil alterada com sucesso!', 'success');
            location.reload();
            if (response.foto) {
            document.getElementById("profile-display").style.backgroundImage = `url('${response.foto}')`;
            document.getElementById("profile-display").innerHTML = "";
            }
            modal.style.display = "none";
        } else {
            notify('Erro ao alterar foto do perfil!', 'error');
        }
        },
        error: function () {
        notify('Erro na requisição AJAX!', 'error');
        }
    });
    });

 
    const idWrapper = document.getElementById("ver-treinos");
    const modalTreino = document.getElementById("treino-modal");

    idWrapper.addEventListener("click" , () => {
        modalTreino.style.display = "flex";
     
    });

    const idWrapperAviso = document.getElementById("ver-avisos");
    const modalAviso = document.getElementById("aviso-modal");

    idWrapperAviso.addEventListener("click" , () => {
        modalAviso.style.display = "flex";
     
    });
  
</script>

<style>
    .login100-form-btn {
        float: right;
        margin-top: -45px;
        margin-right: 1%;
        font-family: <?= GTS_CONFIG_ENV["font-roman"] ?> !important;
        font-size: 16px !important;
        border-radius: 6px !important;
    }

    .icon-exit {
        font-size: 28px;
        margin-right: 3%;
        color: #dddddd;
    }

    #content:not(.content-alt) {
        padding: 15px !important;
    }
    #main, .container {
        padding: 0 !important;
    }
    .borderBoxAlternativo {
        margin-left: 3%;
        margin-right: 3%;
        margin-bottom: 2%;
        border: 1px solid #eae8e6 !important;
        border-radius: 10px;
        padding: 20px;
    }
    .dados-colab {
        background: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
    }
    .modal-content {
        border-radius: 10px !important;
        font-family: <?= GTS_CONFIG_ENV["font-roman"] ?> !important;
    }
    .chart-wrap { max-width: 560px; margin: 24px auto; }
    #centerTotal { 
      position: absolute; 
      left: 50%; top: 50%; transform: translate(-50%, -10%); 
      font: 600 1rem/1.1 system-ui, sans-serif; text-align: center;
    }
    .chart-box {
        position: relative;
        width: 100%;
        max-width: 400px; /* largura máxima */
        height: 200px;    /* altura suficiente p/ meia pizza */
        margin: auto;
        }
        .chart-box canvas {
        width: 100% !important;
        height: 100% !important;
        }
    .card-header {
        background: linear-gradient(278deg, #1f2229, #1f2229); 
        transition: transform 0.2s, box-shadow 0.2s;
        margin-bottom: 10px;
        border-radius: 20px;
        border: 1px solid #4d4d4d;
    }
 

    body {
        font-family: <?= GTS_CONFIG_ENV["font-roman"] ?> !important;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        width: 100%;
    }
    th {
        background-color: #fff;
        padding: 10px;
    }
    td {
        color: #fff;
        text-align: center;
        padding: 10px;
    }
    .div-btns {
        display: flex;
        justify-content: center;
        margin-top: 30px;
    }
    .btnAlunoTreino {
        background: linear-gradient(80deg, <?= GTS_CONFIG_ENV['secondary_color'] ?>, #f3584b) !important;
        color: #fff;
        padding: 25px 35px;
        border-radius: 10px;
        font-size: 16px;
        width: 100%;
        gap: 10px;
        font-weight: 700;
        margin-bottom: 10px;
        display: grid;
    }
    .btnAlunoAvisos {
        background: linear-gradient(278deg, #434751, #1f2229);
        color: #fff;
        padding: 15px 30px;
        border-radius: 10px;
        font-size: 16px;
        width: 100%;
        font-weight: 700;
        margin-bottom: 10px;
        text-align: left;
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
    .btnDiv {
        background: linear-gradient(278deg, #1f2229, #1f2229);
        color: #fff;
        padding: 15px 50px;
        border-radius: 10px;
        font-size: 12px;
        width: 100%;
        text-transform: math-auto;
        margin-bottom: 10px;
        gap: 2px;
        border: 1px solid #6b6b6b;
        display: grid;
    }
    .btnAluno {
        background: linear-gradient(278deg, #434751, #1f2229);
        color: #fff;
        padding: 15px 30px;
        border-radius: 10px;
        font-size: 16px;
        width: 100%;
        margin-bottom: 10px;
        border: 1px solid #545454;
        font-weight: 700;
        text-align: left;
    }
    .btnFoto {
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
        margin-top: 10px;
    }
    .btnTreino {
        background: linear-gradient(272deg, <?= GTS_CONFIG_ENV['secondary_color'] ?>, #f3584b) !important;
        color: #fff;
        padding: 15px 30px;
        border-radius: 10px;
        font-size: 18px;
        margin: 10px;
        width: 100%;
        font-weight: 700;
        text-align: left;
    }
    .btnAluno:hover {
        background-color:rgb(32, 30, 30) !important;
        color: #f3f3f3!important;
    }
    .btnAluno:hover, .btnAluno:active {
        background-color: rgb(32, 30, 30) !important;
        color: #f3f3f3!important;
        background-image: 
    }
    .fc-toolbar-title {
        max-width: 100px;
    }
    .fc-daygrid-day-frame {
        border: 1px solid #f3f3f3;
    }
    .fc-scrollgrid-sync-table {
        width: 100%;
    }
    .fc-event {
        width: 15px;
        border-radius: 70%;
        height: 15px;
    }
    .btn-style {
        margin-right: 1%;
        font-family: <?= GTS_CONFIG_ENV["font-roman"] ?> !important;
        font-size: 16px !important;
        border-radius: 6px !important;
        height: 50px !important;
    }
    .fc-daygrid-day-number {
        color: #fff !important;
    }

#preview {
    border-radius: 50%;
    box-shadow: 0 2px 12px rgba(0,0,0,0.10);
    width: 140px;
    height: 140px;
    object-fit: cover;
}

.btnFoto, .btnTreino {
    display: inline-block;
    background-color: #ef4444;
    color: #fff;
    border: none;
    border-radius: 9px;
    padding: 10px 28px;
    font-size: 16px;
    margin: 12px 0 0 0;
    transition: background 0.15s;
    font-weight: 500;

}

.btnFoto:hover, .btnTreino:hover {
    background-color: #dc2626;
    color: #fff;
}

.treino-item {
    background: #232329;
    border-radius: 11px;
    padding: 16px;
    margin-bottom: 14px;
}

.treino-name {
    margin-bottom: 8px;
    font-size: 18px;
    font-weight: 600;
    color: #1f1f1f;
}

.treino-desc {
    color: #d1d5db;
    font-size: 14px;
    margin-top: 4px;
}

    .fc .fc-button-primary:disabled {
        background-color: #44a925;
    }
    .fc .fc-button:disabled {
        opacity: 1;
    }
    .fc .fc-button-primary {
        background-color: #b62724;
        border-color: #b62724;
    }
    .footer {
        margin-top: 10%;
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

    #alert_default {
        color: #fff;
        /* margin-top: 110px; */
        margin-bottom: 30px;
        background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;
    }

    html,
    body {
        background: <?= GTS_CONFIG_ENV["primary_color"] ?>;
        display: flex;
    }

    .btn_outorga {
        white-space: nowrap;
    }

    .menu-grid {
        position: relative;
        left: 50px;
        display: flex;
        flex-direction: column;
        padding: 5px;
        min-width: 100px;
        min-height: 50px;

    }

    .grid-button {
        padding: 10px;
        cursor: pointer;
        float: right;
        margin-top: -40px;
        margin-right: 1%;
    }

    .grid-button-mobile {
        display: none;
    }

    .modal-body::-webkit-scrollbar-thumb {
    background-color: #888; 
    border-radius: 6px; 
}
    .menu-g {
        display: none;
        position: absolute;
        top: 10px;
        right: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        background-color: #FFF;
        z-index: 1;
        border-radius: 10px;
        justify-self: center;
        border: 5px solid #d3d3d3;
        transition: all .2s;
    }

    .menu-g a {
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100%;
        align-items: center;
        justify-items: center;
        text-decoration: none;
        color: #333;
        padding: 5px;
        transition: all .2s ease-in-out;

    }

    .menu-g a:hover {
        background-color: #f0f0f0;
        cursor: pointer;
        transition: all .2s ease-in-out;

    }

    .grid-m {
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 100px;
        height: 100px;
        background-color: #ffffff;
        border: 1px solid #d3d3d3;
        transition: all .2s;
    }

    .aniversario {
        background-color: #2f3139;
        border: 1px solid #898989;
        padding: 20px;
        margin: 20px auto;
        width: 95%;
        color: #fff;
        text-align: center;
        font-size: 1.3em;
        border-radius: 10px;
    }

    .menu-g img {
        margin-bottom: 5px;
        width: 70%;
        height: 60%;
        border-radius: 5px;
    }
    .icons {
        color: #f3f3f3;
        font-size: 20px;
    }
    .td-table {
        display: flex;
        position: relative;
        bottom: 5px;
        justify-content: center;
        align-items: center;
        width: 100%;
        height: 30px;
        border-radius: 5px;
    }

    .td-table {
        display: flex;
        position: relative;
        bottom: 5px;
        justify-content: center;
        align-items: center;
        width: 100%;
        height: 30px;
        border-radius: 5px;
    }

    @media only screen and (max-width: 768px) {
        .btn_outorga {
            white-space: normal;
            width: 70%;
        }
        .div-btns {
            display: inline-grid !important;
            width: 100%;
        }
        .logoHeader {
            width: 80% !important;
        }
        .card-header {
            display: block !important;
            justify-items: unset !important;
        }
        .body {
            padding: 2% !important;
        }
    }

    @media(max-width: 768px) {
        .itens-min {
            display: flex;
            flex-direction: column;
        }

        #alert_default {
            margin-bottom: 20px;
        }

        .passos {
            width: 100% !important;
            margin-bottom: 10px;
            height: 100% !important;
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            padding-left: 15%;
            padding-right: 15%;
        }
       
        #logoFooter {
            width: 30% !important;
            margin-top: 0px;
            margin-bottom: 20px;
        }

        .login100-form-btn {
            width: 100% !important;
        }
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

    @media (min-width:790px) {
        .passos {
        width: 20% ;
        height: 116px ;
        display: flex;
        flex-direction: column;
        align-items: center;
        border: 1px solid #eae8e6 !important;
        border-radius: 10px;
        text-align: left ;        
        padding-bottom: 10px;
        font-family: <?= GTS_CONFIG_ENV["font-roman"] ?> !important;
        margin-left: 2%;
        background-color: var(--data-color);
        /*  transform: translate(-100%, 27px); */
        background: <?= GTS_CONFIG_ENV['secondary_color'] ?>;
        color: white;
        margin-right: 10px;
    }
    .passos .icone {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: start;
        font-size: 40px;
        margin-top: 20px;
        margin-bottom: 5px;
        padding: 0px 25px;
    }

    }
   
    .tt5 {
        margin-top: -5px;
    }

    .alert-icon {
        position: relative;
    }

    .icon-exclamation {
        position: absolute;
        margin-top: -3px;
        background-color: red;
        color: white;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        text-align: center;
        font-weight: bold;
        font-size: 14px;
    }


    @media(max-width: 770px) {
        .buttonDesistir {
            display: table;
            margin-bottom: 2%;
        }

        .borderBoxAlternativo {
            margin-top: 3%;
        }

        .textCenter {
            font-size: 15px !important;
        }

        .btn_outorga,
        .button_trein,
        .button_cred,
        .button_correc,
        .button_docs {
            font-size: 13px !important;
        }

        .grid-button {
            padding: 10px;
            cursor: pointer;
            display: none;
        }

        .grid-button-mobile {
            display: flex;
            width: 100%;
            justify-content: end;
            position: relative;
            bottom: 50px;
        }

        .xs-column-reverse {
            display: flex;
            flex-direction: row-reverse;
            margin-top: 60px !important;
            align-items: center;
            justify-content: center;
            width: 100%;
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

        .menu-grid {
            position: absolute;
            bottom: 95px;
            right: 50px;
        }

        .menu-g {
            display: none;
            right: 0px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            background-color: white;
            z-index: 1;
            border-radius: 10px;
            padding: 5px;
            justify-self: center;
            border: 5px solid #d3d3d3;
            transition: all .2s;
            gap: 10px;
        }
    }

    @media only screen and (max-width: 768px) {
        .btn_outorga {
            white-space: normal;
            width: 70%;
        }

        .logoHeader {
            width: 80% !important;
        }

        .body {
            padding: 2% !important;
        }
    }

    @media(max-width: 768px) {
        .itens-min {
            display: flex;
            flex-direction: column;
        }

        #alert_default {
            margin-bottom: 20px;
        }

        #modalAprovarOutorga{
            height: 100%;
            align-items: start;
            justify-content: center;
            padding:20px
        }
        .passos {
            width: 100% !important;
            margin-bottom: 10px;
            height: 100% !important;
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            padding-left: 15%;
            padding-right: 15%;
        }

        #logoFooter {
            width: 30% !important;
            margin-top: 0px;
            margin-bottom: 20px;
        }

        .login100-form-btn {
            width: 100% !important;
        }

        /* .dados-colab {
                margin-top: 25% !important;
                margin-bottom: 25% !important;
            } */
    }

    /* @media(max-width: 468px) {
            .dados-colab {
                margin-top: 35% !important;
                margin-bottom: 45% !important;
            }
        } */

   

    @media(max-width: 564px) {
        .buttonDesistir {
            margin-bottom: 4%;
        }

        .btn-refresh {
            margin-top: 10px !important;
        }

        #logout {
            margin-left: 0px !important;
        }

        .btn-style {
            width: 40% !important;
        }

        .dados-colab {
            margin-left: 5% !important;
            margin-right: 5% !important;
        }

        .modal-footer{
            display:flex;
            align-items:center;
            justify-content:center;
        }
    }

    .tt5 {
        margin-top: -5px;
    }
    

    .scroll-area {
        overflow: hidden;
        width: 100%;
        /* max-width: 900px; */
        margin: 0 auto
    }

    .itens {
        list-style-type: none;
        display: flex;
        /* margin: 2% 12%; */
        padding: 0;
        transition: transform .5s ease-in-out
    }

    .icon-svg {
        width: 50px;
        height: 30px;
        margin-bottom: 20px;
        margin-left: -10px;
    }

    .svg-azul {
        /* filter to make gray blue */
        filter: invert(89%) sepia(14%) saturate(7128%) hue-rotate(184deg) brightness(114%) contrast(110%) opacity(0.25);
    }

    .svg-cinza {
        filter: opacity(0.6) brightness(100);
    }

    .passos .icone {
        font-size: 40px;
        margin-top: 20px;
        margin-bottom: 5px;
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

  #profile-modal, #treino-modal, 
  #medidas-modal, #aviso-modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
  }

  #profile-modal-content, #treino-modal-content, 
  #medidas-modal-content, #aviso-modal-content {
    background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    width: 80%;
    border: 1px solid;
  }
  .label-dados {
    font-size: 18px;
    color: #fff;
  }
  .div-dados {
    background:  #434751;
    padding: 10px;
    margin: 5px;
    width: 50%;
  }
  #medidas-modal-content {
    width: 95% !important;
  }

    .dados-colab {
        /* width: 1160px;
            height: 100%; */
        position: relative;
        padding-bottom: 20px;
        background: #FFF;
        /* margin-top: 3%; */
        margin-left: 10%;
        margin-right: 10%;
        border-radius: 20px;
    }

    .correcoes {
        box-shadow: 2px 2px 2px 2px rgba(0, 0, 0, .3) !important;
    }

    @media(max-width: 770px) {
        .dados-colab {
            /* margin-top: 40% !important; */
            margin-left: 0% !important;
            margin-right: 0% !important;
        }

        .card-header {
            display: flex;
            width: 100%;
            flex-wrap: nowrap;
            flex-direction: column;
            align-items: flex-start;
        }

        /* .xs-column-reverse {
            display: flex;
            flex-direction: row-reverse;
            margin-top: 60px !important;
        } */

        .passos {
            width: 96% !important;
            height: 45px !important;
            border-radius: 5px;
            padding-bottom: 0px !important;
            display: flex !important;
            justify-content: flex-start;
        }

        .passos h3 {
            margin-top: 0px !important;
            margin-bottom: 0px !important;
            margin-left: 10px !important;

        }
    }

  
   
</style>