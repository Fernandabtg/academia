<?php $this->load->view('header-mobile'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="card">
    <div class="card-header" style="display: inline-flex;width: 100%;">
        <div class="col-md-9">
            <h2 class="titulo-user" style="color: #fff;font-weight: 900;">
            <i class="fa-solid fa-coins"></i> Pontos </h2>
            </h2>
        </div>
       
    </div>
    <div class="card-body card-padding row" style="margin-bottom: 10px;padding: 10px !important;">
        <h3 id="toggleFaturamento" style="cursor: pointer; color: #fff; margin: 15px;">
            Ranking <i class="fa fa-angle-down"></i>
        </h3>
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
                                        <?php   
                                        $mostrarInstagram = false;                       
                                        $presenca = $a->getPresenca()->first();
                                        
                                        $hoje = (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))
                                        ->format('Y-m-d');

                                        if ($presenca) {
                                            // Data da presença
                                            $dataPresenca = $presenca->getDateCreated()->format('Y-m-d');
                                            // Data de hoje
                                            $hoje = (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))
                                                ->format('Y-m-d');

                                            if (
                                                $dataPresenca === $hoje &&
                                                $presenca->getCompartilhou()
                                            ) {
                                                $mostrarInstagram = true;
                                            }
                                        }
                                        ?>

                                    <?php if ($mostrarInstagram): ?>
                                        <i class="fa-brands fa-instagram" id="instagram" data-aluno-id="<?= $a->getId(); ?>" style="margin-left: 10px;"></i>
                                    <?php endif; ?>
                                </div>
                            </div>

                        <?php 
                        $pos++; 
                        endforeach; 
                        ?>
    </div>
   
   
  
   
  

    
    
</div>


<script> 
document.getElementById('instagram').addEventListener('click', function () {
    const alunoId = this.dataset.alunoId;

    $.ajax({
        url: baseUrl + 'adm/instagram-pontos/' + alunoId,
        type: 'POST',
        dataType: 'json',
        data: {
            aluno_id: alunoId
        },
        success: function (resp) {
            if (resp.success) {
               
                location.reload();
                   
            
            

                $('#instagram')
                    .css('pointer-events', 'none')
                    .css('opacity', '0.5');
            } else {
                Swal.fire('Erro', resp.message || 'Erro ao pontuar', 'error');
            }
        },
        error: function () {
            Swal.fire('Erro', 'Erro de comunicação com o servidor', 'error');
        }
    });
});



</script>
<style>
    body {
        font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';
    }
    #header, footer {
        display: none;
    }
    section, .card {
        background: linear-gradient(278deg, #1f2229, #1f2229);
    }
    .titulo-user {
        font-size: 29px !important;
        font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
        margin-bottom: 8px !important;
        margin-top: 20px !important;
    }
    td {
      color: #fff;
    }
    small {
        font-size: 16px !important;
    }
    #main {
        padding: 20px 0 !important;
    }
    canvas {
        background-color: #212121;
        margin: 10px;
        border-radius: 10px;
        opacity: 0.8;
    }
    .card {
        box-shadow: none !important;
        margin-bottom: 0;
    }
    .block-header {
        padding: 0;
    }
    .toggle-switch:not([data-ts-color]) input:not(:disabled):checked+.ts-helper:before {
        background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }
    .toggle-switch:not([data-ts-color]) input:not(:disabled):checked+.ts-helper {
        background: #ffc1c1;
    }
    .form-group,
    .bootstrap-select>.btn-default:before {
      background: #f7f6f6;
      border-radius: 10px;
      padding: 8px;
      padding-left: 20px;
    }
    label {
    margin-bottom: 0;
    color: #858585;
  }

  .dropdown-toggle {
    height: 30px !important;
  }

  .filter-option {
    font-size: 13px;
  }
    th {
        color: #797878 !important;
        text-transform: capitalize !important;
        border-top: 1px solid #d7d7d7 !important;
        border-bottom: 1px solid #d7d7d7 !important;
        background: #FCFCFD !important;
    }
    a {
        color: #fff !important;
    }
    .toggle-switch {
        width: 100%;
    }
    #red {
        color: #fff;
        background: #e70404;
        padding: 5px;
        border-radius: 10px;
    }
    .card-body {
        padding: 0 !important;
        border-radius: 15px;
        border: 1px solid #d7d7d7 !important;
        margin: 0px 35px;
    }
    .sidebar {
        background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
        top: 0px;
        height: 100%;
    }
    .nome {
        color: #101828 !important;
    }

    .pesquisar {
        border: 1px solid #d7d7d7 !important;
        border-radius: 7px;
        width: 100%;
        display: inline-flex;
        background: none !important;
   }
    .fa-search {
        font-size: 17px;
        padding: 10px;
    }
    #criteria, #criteria2, #criteria3, #criteria4 {
        border: 0 !important;
        color: #fff;
    }
    .status_color {
        background: #ECFDF3;
        padding: 3px;
    }
    .medium-charts {
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            border: 2px solid #e0e3e7bf;
            background: #921818;
            padding: 15px 20px;
            border-radius: 5px;
            transition: all .25s ease;
            color: white;
            font-size: 17px;
            height: 220px;
            font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
            transform: scale(1);
        }
    .btn {
        font-size: 16px;
        padding: 7px 25px;
        height: 45px;
        border-radius: 10px;
        text-transform: capitalize;
        margin-left: 10px;
    }
    .btnAdd {
        font-size: 18px;
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
        color: #fff !important;
    }
    .btnAdd:hover {
        background-color: #000 !important;
        color: #FFFFFF!important;
    }
    .bgm-red:hover {
        background-color: #fff !important;
        border: 1px solid red;
        color: red !important;
    }
    #header-mobile {
        display: none;
    }
    .toggle-switch[data-ts-color=green] input:not(:disabled):checked+.ts-helper:before {
        background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }
    .toggle-switch[data-ts-color=green] input:not(:disabled):checked+.ts-helper {
        background: #ffc1c1;
    }
    .table-responsive {
        border-bottom: 1px solid #d7d7d7 !important;
    }
    .toggle-switch .ts-helper:before {
        border-radius: 10px !important;
        box-shadow: none !important;
    }
    th {
        background-color: #b32727 !important;
        color: #fff !important;
    }
    .li-sidebar.active a {
      background-color: #000 !important;
        color: #e8e8e8 !important;
        display: block;
    }
    .active a {
      background-color: #f3f3f3 !important;
    }
    #btnSalvaPagamento {
      background-color: #b32727 !important;
      color: #fff !important;
    }
    .bootstrap-select>.btn-default {
      border-bottom: 0 !important;
    }
    .filter-option-inner-inner {
        color: #202020;
    }
    .text {
      color: #000;
    }
    .fg-line:not([class*=has-]):after {
        background: none !important;
    }
    .btn-pesq {
        font-size: 22px;
        margin-top: 15px;
        padding: 6px 13px !important;
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
        color: #FFFFFF !important;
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
    .link-header{
        justify-content: end; 
        margin: 30px 0px;
    }
    .checkbox .input-helper:before {
        width: 22px;
        height: 22px;
        border-radius: 5px;
    }
    .text-color {
      color: #fff;
      text-align: center;

    }
    .checkbox input:checked+.input-helper:before {
        background-color: <?= GTS_CONFIG_ENV['primary_color']?>;
    }
    .checkbox .input-helper:after {
        font-size: 18px;
    }
    .checkbox input:checked+.input-helper:before, .radio input:checked+.input-helper:before {
        border-color: <?= GTS_CONFIG_ENV['primary_color']?>;
    }
    @media(max-width: 1280px) {
        #main, #content, .container {
          padding: 0 !important;
        }
        #header-mobile {
            display: block !important;
        }
    }
    @media(max-width: 704px) {
        .titulo-user{
            margin-top: 0px !important;
        }
        .card {
            width: 100%;
            display: flex;
            flex-direction: column;
            margin-top: 20px;
        }
        .card-header {
            width: 100%;
            display: flex !important;
            flex-direction: column;                     
        }
        .link-header{
            width: 100%;
            justify-content: center;
            align-items: center !important;
            margin: 30px 0px !important;
        }
        
        .pesquisar {
            width: 100%;
            margin-left: 0 !important;
            align-items: center;
        }
    }
</style>