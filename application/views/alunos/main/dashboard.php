<h4?php

use Doctrine\ORM\Mapping\Entity;
?>
<?php
$presencasAgrupadas = [];
if (isset($presencasMes)) {
    foreach ($presencasMes as $p) {
        $data = $p->getDateCreated()->format('Y-m-d');
        $presencasAgrupadas[$data] = true; // apenas uma por dia
    }
}
$eventos = [];
foreach (array_keys($presencasAgrupadas) as $data) {
    $eventos[] = [
        'start' => $data,
        'title' => '',
        'color' => '#4caf50'
    ];
}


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


<div class="logo" style="display:flex; justify-content: center; align-items: center; margin-top: 10px;">
    <a href="<?= base_url() . "aluno" ?>" style="display: flex; justify-content: center;">
        <img class="logoHeader" src="<?= $baseUrl . GTS_CONFIG_ENV["logo_img"] ?>" style="width: 85%; max-width: 80%; margin: 10px; align-self: center;">
    </a>
</div>
<div class="card dados-colab" style="background: <?= GTS_CONFIG_ENV['secondary_color'] ?>;">
    <div class="card-header" style="border-bottom: 1px solid;">
        <div style="display: inline-flex;align-items: center;">
            <div class="profile-wrapper" id="profile-display" style="background-image: url('<?= base_url() . $object->getPicture() ?: '' ?>')">
                <?php if (!$object->getPicture()): ?>
                    <i class="fas fa-user" style="font-size: 38px;"></i>
                <?php endif; ?>
            </div>
            <div style="margin-left: 20px;">
                <h3 style="font-family:'<?= GTS_CONFIG_ENV["font-bold"] ?>'; margin-left:1%; color: #fff;"><b><?= $object->getName() ?></b></h3>
                <span class="text-left" style="font-family:'<?= GTS_CONFIG_ENV["font-roman"] ?>'; font-size:19px; color:#fff; margin-left:1%">Seja bem vindo(a)!</span>
            </div>
        </div>
        <div class="xs-column-reverse">
            <button type="button" id=logout class="login100-form-btn" style="width: 89.709px;background-color:#ea4335;" onclick="window.location.href='<?= base_url('aluno/logout') ?>'">Sair</button>
            <button type="button" class="login100-form-btn" title="Recarregar a página" style="width: 144.928px;background-color:#000;color: #fff; border: 2px solid #000;" onclick="recarregarPagina()">Recarregar</button>
        </div>
    </div>
    <?php if ($mensagem): ?>
        <div class="aniversario">
            <?= $mensagem ?>
        </div>
    <?php endif; ?>
    <div class="card-header" style="display: grid;justify-items: center;">
        <div style="margin-left: -7%;margin-bottom: 20px;">
            <div class="col-md-5">
                <a id="ver-treinos" class="btn btnAluno">Acessar meu treino</a>
            </div>
           <div class="col-md-4 div-treino" style="display: none;">
                <?php foreach($treinos as $treino) : ?>
                    <a href="<?= $baseUrl . 'aluno/treino/'. $treino->getId() ?>" class="btn btnTreino"><?= $treino->getName() ?></a>                    
                <?php endforeach ?>
            </div>
       
            <div class="col-md-5">
                <a id="ver-medidas" class="btn btnAluno">Visualizar medidas</a>
            </div>
            <div class="div-medidas" style="display: none;">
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


            </div>
            <div class="col-md-5">
                <a id="ver-pagamento" class="btn btnAluno">Registros de Pagamentos</a>
            </div>
            <div class="div-pagamento" style="display: none;">
                <div class="table-responsive m-t-10">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pagamento as $key => $value): ?>
                            <?php
                                $hoje = new DateTime();
                                $dataPagamento = $value->getDateCreated();
                                $diferenca = $hoje->diff($dataPagamento);
                                if ($diferenca->days <= 30) {
                                    $status = "Em Dia";
                                } else {
                                    $status = "Vencido";
                                }
                            ?>
                                <tr>
                                    <td><?=$value->getDateCreated()->format('d/m/Y')?></td>
                                    <td><?=$status?></td>
                                </tr>
                            <?php endforeach ?>

                            <?php if (empty($treinos)): ?>
                                <tr>
                                    <td style="color: #fff;" colspan="6">Não há pagamentos registrados.</td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <h3 style="font-family:'<?= GTS_CONFIG_ENV["font-bold"] ?>'; margin-left:1%; color: #fff;text-align: center;"><b>Frequência</b></h3>
        <div id="calendar"></div>
    </div>
</div>

<div id="profile-modal">
  <div id="profile-modal-content">
    <span id="modal-close" style="float: right;cursor: pointer;font-size: 38px;">&times;</span>
    
    <h3>Foto de Perfil</h3>

    <!-- Área da imagem ou ícone -->
    <div id="modal-photo-display" style="font-size: 180px; color: #ccc;">
      <?php if ($object->getPicture()): ?>
        <img id="preview" src="<?= base_url() . $object->getPicture() ?>" style="width: 200px; height: 200px; border-radius: 50%; object-fit: cover;">
      <?php else: ?>
        <i class="fas fa-user-circle"></i>
      <?php endif; ?>
    </div>

    <br>
    <button type="button" class="login100-form-btn btnFoto" id="btn-alterar-foto">Alterar Foto</button>

    <form id="upload-form" enctype="multipart/form-data" style="margin-top: 15px;">
        <input type="file" name="foto" id="foto-input" accept="image/*" style="display: none;">
        <button type="submit" class="login100-form-btn btnFoto" id="btn-salvar" style="display: none;">Salvar Foto</button>
    </form>
  </div>
</div>

<?php $this->load->view('alunos/footer'); ?>

<script>
   function recarregarPagina() {
        $("#loadCompleto").show();
        location.reload();
    }

    const profileWrapper = document.getElementById("profile-display");
const modal = document.getElementById("profile-modal");
const btnAlterar = document.getElementById("btn-alterar-foto");
const fotoInput = document.getElementById("foto-input");
const btnSalvar = document.getElementById("btn-salvar");
const modalPhotoDisplay = document.getElementById("modal-photo-display");
const modalClose = document.getElementById("modal-close");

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

    $(document).on("click", "#ver-treinos", function() {
        if ($('.div-treino').is(":visible")) {
            $('.div-treino').hide();
        } else {
            $('.div-treino').show();
        }
    });

    $(document).on("click", "#ver-medidas", function() {
        if ($('.div-medidas').is(":visible")) {
            $('.div-medidas').hide();
        } else {
            $('.div-medidas').show();
        }
    });

    $(document).on("click", "#ver-pagamento", function() {
        if ($('.div-pagamento').is(":visible")) {
            $('.div-pagamento').hide();
        } else {
            $('.div-pagamento').show();
        }
    });


    document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');

    const today = new Date();
    const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 1); // EXCLUSIVO, então usamos dia 1 do próximo mês

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'pt-br',
        events: <?= json_encode($eventos) ?>,
        validRange: {
            start: startOfMonth.toISOString().split('T')[0],
            end: endOfMonth.toISOString().split('T')[0] // correto para incluir dia 30
        },
        showNonCurrentDates: false,
        fixedWeekCount: false, // <--- ESSA OPÇÃO remove as semanas extras!
        headerToolbar: {
            left: '',
            center: 'title',
            right: ''
        },
        eventContent: function(arg) {
            const dot = document.createElement('div');
            dot.style.width = '10px';
            dot.style.height = '10px';
            dot.style.borderRadius = '50%';
            dot.style.backgroundColor = arg.event.backgroundColor || '#4caf50';
            dot.style.margin = '0 auto';
            return { domNodes: [dot] };
        }
    });

    calendar.render();
});
</script>

<style>
    .login100-form-btn {
        float: right;
        margin-top: -45px;
        margin-right: 1%;
        font-family: '<?= GTS_CONFIG_ENV["font-roman"] ?>' !important;
        font-size: 16px !important;
        border-radius: 6px !important;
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

    .modal-content {
        border-radius: 10px !important;
        font-family: '<?= GTS_CONFIG_ENV["font-roman"] ?>' !important;
    }

    body {
        font-family: '<?= GTS_CONFIG_ENV["font-roman"] ?>' !important;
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
    .btnAluno {
        background-color: #000;
        color: #fff;
        padding: 15px 30px;
        border-radius: 10px;
        font-size: 18px;
        margin: 10px;
        width: 100%;
    }
    .btnFoto {
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
        margin-top: 10px;
    }
    .btnTreino {
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
        color: #fff;
        padding: 15px 30px;
        border-radius: 10px;
        font-size: 18px;
        margin: 10px;
        width: 100%;
    }
    .btnAluno:hover {
        background-color:rgb(32, 30, 30) !important;
        color: #f3f3f3!important;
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
        font-family: '<?= GTS_CONFIG_ENV["font-roman"] ?>' !important;
        font-size: 16px !important;
        border-radius: 6px !important;
        height: 50px !important;
    }
    .fc-daygrid-day-number {
        color: #fff !important;
    }
    /* .dados-colab {
            margin-top: 10% !important;
        } */
    #calendar .fc-toolbar{
        height: 0 !important;
        margin-bottom: 0;
        margin-top: 15px;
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
        background-color: #6b6b6b;
        border: 2px solid #000000;
        padding: 20px;
        margin: 20px auto;
        width: 80%;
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
            width: 60% !important;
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
        .card {
            margin-bottom: 70px !important;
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
        font-family: '<?= GTS_CONFIG_ENV["font-roman"] ?>' !important;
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

    #modalAprovarOutorga {
        width: 50%;
        align-items:center;
        justify-content:center;
        margin:auto;
        position:fixed;
        top: 0;        
    }

    @media(max-width: 1054px) {
        #modalAprovarOutorga {
            width: 100% !important;
            margin: 0 !important;      
    }

        #modalAprova {
        }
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
            width: 60% !important;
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

  #profile-modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
  }

  #profile-modal-content {
    background: white;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    width: 80%;
  }

    .dados-colab {
        /* width: 1160px;
            height: 100%; */
        position: relative;
        padding-bottom: 20px;
        background: #FFF;
        padding-bottom: 50px;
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
            padding-bottom: 80px;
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