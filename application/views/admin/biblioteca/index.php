<?php $this->load->view('header-mobile'); ?>
<?php 
$alunos = $this->doctrine->em->getRepository('Entities\Alunos')->findBy(['status' => \Entities\Base::ACTIVED]);
?>
<div class="card">
    <div class="card-header" style="display: inline-flex;width: 100%;">
        <div class="col-md-9">
            <h2 class="titulo-user" style="color: #fff;font-weight: 900;">
                <i class="<?=$this->module->getFontAwesomeClass()?>" ></i> <?=$this->module->getName()?></h2>
            </h2>
        </div>
        <div class="col-md-3 link-header" style="display: inline-flex">
            <a style="display:flex; align-items: center; justify-content: center; margin-left:0 !important;" href="<?=$this->module->getUrlAdd()?>" class="btn btnAdd"><i class="zmdi zmdi-plus" style="margin-right: 5px;"></i> Adicionar</a>
        </div>
    </div>

    <div class="card-body card-padding row">
        <div class="col-sm-3" style="margin-top: 25px;margin-bottom: 10px;">
            <button class="pesquisar btn bgm-white btn-icon-text m-l-10 triggerSearch" style="color: #fff;"><i class="zmdi zmdi-search"></i>Buscar</button>
        </div>
            <div class="col-md-9 div-remover" style="display: inline-flex;justify-content: flex-end;">
                <button onclick="Clonar()" class="btn btn-sync" style="margin: 20px;">Copiar Treino</button>
            </div>
            <div class="clearfix"></div>
            <?php if (!empty($this->searchFields)): ?>
            <form id="searchForm" method="get" action="<?=$this->module->getUrlSearch()?>" class="row p-20" role="form" <?=(isset($action) && $action != 'search') ? 'style="display:none"' : ''?>>
                <div class="col-12 col-sm-3">
                    <div class="form-group">
                        <div class="fg-line">
                            <p class="f-500 m-b-15" style="margin-left: 14px;margin-bottom: 5px !important;color: #fff;">Buscar por:</p>
                            <select class="selectpicker" name="field">
                                <?php foreach ($this->searchFields as $field => $value): ?>
                                    <option <?=(isset($fieldUsed) && $fieldUsed == $field) ? 'selected="selected"' : ''?> value="<?=$field?>"><?=$value?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-3">
                    <div class="form-group fg-line">
                        <p class="f-500 m-b-10" style="margin-left: 14px;margin-bottom: 5px !important;color: #fff;">Critério:</p>
                        <input type="text" value="<?=isset($criteriaUsed) ? $criteriaUsed : ''?>" name="criteria" class="form-control" id="criteria" placeholder="Digite sua busca...">
                    </div>
                </div>
                <div class="col-sm-3">
                    <button type="submit" class="btn btn-primary waves-effect button-style btn-pesq"><i class="zmdi zmdi-search"></i></button>
                </div>
            </form>
        <?php endif ?>

        
        <form id="formRemove" role="form" action="<?=$this->module->getUrlRemove()?>" method="post">
            <div class="table-responsive m-t-10">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome do Treino</th>
                            <th>Grupos Muscularares</th>
                            <th>Gênero</th>
                            <th>Nível</th>
                            <th>Status</th>
                            <th class="select-cell" style="width: 120px;" width="5px"><div class="checkbox"><label><input type="checkbox" class="select-box" value="all" id="selectAll"><i class="input-helper"></i></label></div></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($objects as $key => $object): ?>
                            <tr>
                                <td style="color: #fff;"><a href="<?=$baseUrl . 'adm/biblioteca/edit/' . $object->getId()?>"> <?=$object->getId()?></a></td>
                                <td style="color: #fff;"><a href="<?=$baseUrl . 'adm/biblioteca/edit/' . $object->getId()?>"><?=$object->getName()?></a></td>
                                <td style="color: #fff;"><a href="<?=$baseUrl . 'adm/biblioteca/edit/' . $object->getId()?>"><?=$object->getGruposMusculares()?></a></td>
                                <td style="color: #fff;"><a href="<?=$baseUrl . 'adm/biblioteca/edit/' . $object->getId()?>"><?=$object->getGenero()?></a ></td>
                                <td style="color: #fff;"><a href="<?=$baseUrl . 'adm/biblioteca/edit/' . $object->getId()?>"><?=$object->getNivel()?></a ></td>
                               
                                 <td class="toggle-switch" data-ts-color="green">
                                    <input id="status<?=$object->getId()?>" class="status_color" data-id='<?=$object->getId()?>' type="checkbox" <?=$object->isActive() ? "checked" : ""?> hidden="hidden">
                                    <label for="status<?=$object->getId()?>" class="ts-helper"></label>
                                </td>
                                <td class="select-cell"><div class="checkbox"><label><input type="checkbox" class="select-box" name="remove-<?=$object->getId()?>"><i class="input-helper"></i></label></div></td>
                            </tr>
                        <?php endforeach ?>

                        <?php if (empty($objects)): ?>
                            <tr>
                                <td style="color: #fff;" colspan="6">Não há registros cadastrados.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-12 div-remover" style="display: inline-flex;justify-content: flex-end;">
                <button href="<?=$this->module->getUrlAdd()?>" class="btn bgm-red executeRemove" style="margin: 20px;"><i class="zmdi zmdi-delete"></i> Remover</button>
            </div>
        </form>

        <?php $this->load->view('admin/pagination_regras'); ?>
    </div>
</div>

<?php foreach ($objects as $value): ?>
    <div class="colab-min row removerBorderBoxMobile">
        <div id="modalTreino<?=$value->getId()?>" class="modal fade" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header" style="border-bottom: 1px solid #E4E7EC;">
                    <h3 class="modal-title" id="labelTreino<?=$value->getId()?>"><?=$value->getName()?></h3>
                </div>
                <div class="modal-body" style="margin-top: 20px;">
                    <h5><strong>Criado em:</strong> <?=$value->getDateCreated()->format('d/m/Y')?></h5>
                    <h5><strong>Grupos Musculares:</strong> <?=$value->getGruposMusculares()?></h5>
                    <h5><strong>Gênero:</strong> <?=$value->getGenero()?></h5>
                    <h5><strong>Nível:</strong> <?=$value->getNivel()?></h5>
                   
                    <hr>
                    <h4 class="colorRed">Exercícios</h4>
                    <ul>
                    <?php
                        $exercicios = $value->getExercicio();
                        $jaAdicionados = [];
                        ?>
       
                        <?php foreach ($exercicios as $ex): ?>
                             <?php
                                $idAtual = $ex->getId();
                                if (in_array($idAtual, $jaAdicionados)) continue;

                                $biSet = $ex->getBiSet();
                            ?>
                            <li>
                                <?php 
                                $repeticoes = $ex->getRepeticoes();
                                if (preg_match('/\d$/', $repeticoes)) {
                                    $textoRepeticoes = $repeticoes . ' repetições';
                                } else {
                                    $textoRepeticoes = $repeticoes;
                                }
                                ?>
                                <h4><?= $ex->getExercicio()->getName() ?></h4>
                                <h5><?= $ex->getSeries() ?> séries x <?= $textoRepeticoes ?></h5>

                                <?php if ($biSet): ?>
                                    <?php
                                        $idPar = $biSet->getId();
                                        if (!in_array($idPar, $jaAdicionados)) {
                                            $jaAdicionados[] = $idPar;
                                            $jaAdicionados[] = $idAtual;
                                    ?>
                                        <?php 
                                        $repeticoes = $biSet->getRepeticoes();
                                        if (preg_match('/\d$/', $repeticoes)) {
                                            $textoRepeticoes = $repeticoes . ' repetições';
                                        } else {
                                            $textoRepeticoes = $repeticoes;
                                        }
                                        ?>
                                        <h4 class="colorRed"><strong>Bi-set com:</strong></h4>
                                        <h4><?= $biSet->getExercicio()->getName() ?></h4>
                                        <h5><?= $biSet->getSeries() ?> séries x <?= $textoRepeticoes ?></h5>
                                    <?php } ?>
                                <?php else: ?>
                                    <?php $jaAdicionados[] = $idAtual; ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>


                    </ul>
                    <div class="col-md-12">
                        <div class="form-group fg-line">
                          <label for="alunoSelect<?=$value->getId()?>" style="display: block; margin-bottom: 5px;">Copiar para:</label>
                            <select class="form-control input-sm selectpicker descRequired doclimpa" id="alunoSelect<?=$value->getId()?>" title="Selecione" data-live-search="true" name="alunoSelect[]" multiple>
                                <?php foreach ($alunos as $aluno) : ?>
                                    <option value="<?= $aluno->getId() ?>"><?= $aluno->getName() ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group fg-line">
                          <label for="tempo" style="display: block; margin-bottom: 5px;">Tempo de Duração:</label>
                          <input type="number" class="form-control input-sm" required id="tempo" <?= getRetryInput('tempo') ?> name="tempo">
             
                        </div>
                    </div>
                    <div class="modal-footer" style="text-align: center;">
                        <a class="btn btnAdd" style="margin-top: 10px;" onclick="copiarTreinoBiblioteca(<?= $value->getId() ?>)">Copiar Treino</a>
                    </div>  
                </div>
            </div>
        </div>  
    </div> 
  <?php endforeach; ?>

<script>

function Clonar() {
    const checkboxes = document.querySelectorAll('.select-box:checked');
    
    if (checkboxes.length !== 1) {
        notify('Selecione um treino para copiar.');
        return;
    }

    const selectedCheckbox = checkboxes[0];
    const treinoId = selectedCheckbox.name.replace('remove-', '');
    console.log(treinoId);

    const modal = document.getElementById('modalTreino' + treinoId);
    
    $(modal).modal('show');
}

function copiarTreinoBiblioteca(treinoId) {
   
    const select = document.getElementById('alunoSelect' + treinoId);
    const tempo = document.getElementById('tempo').value;
    
    const alunoIds = Array.from(select.selectedOptions).map(option => option.value);
    console.log(alunoIds);
    
    if (alunoIds.length == 0) {
        swal("Atenção", "Você precisa selecionar um aluno.", "warning");
        return;
    }

    $.ajax({
        url: baseUrl + "Admin/Main/copiarTreinoBiblioteca",
        type: "POST",
        data: {
            treinoId: treinoId,
            alunoIds: alunoIds,
            tempo: tempo
            },
            success: function(response) {
               console.log(response);
                window.location.href = "<?= $baseUrl . 'adm/biblioteca'?>";
                notify('Treino copiado com sucesso!', 'success');
            },
            error: function() {
                notify('Erro ao copiar treino!', 'error');
        }
    });
}

    $('.status_color').on('change', function() {
        const id = $(this).data('id');
        const status = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: baseUrl + 'Admin/Treino/alterarStatus',
            type: 'POST',
            data: {
                id: id,
                status: status
            },
            success: function(response) {
                if (response.status) {
                    notify('Status alterado com sucesso!', 'success');
                } else {
                    notify('Erro ao alterar status!', 'error');
                }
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
        background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;
    }
    .titulo-user {
        font-size: 29px !important;
        font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
        margin-bottom: 8px !important;
        margin-top: 20px !important;
    }
    .pagination>li>a, .pagination>li>span {
        background-color: #ff3d3d;
    }
    small {
        font-size: 16px !important;
    }
    #main {
        padding: 20px 0 !important;
    }
    .card {
        box-shadow: none !important;
        margin-bottom: 0;
    }
    .block-header {
        padding: 0;
    }
   
    .alert {
        z-index: 9999; /* maior que o modal */
        position: fixed; /* ou absolute, dependendo do layout */
        top: 20px;
        right: 20px;
    }
    .form-group,
    .bootstrap-select>.btn-default:before {
        border-radius: 10px;
        padding: 8px;
        padding-left: 20px;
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
    #criteria {
        border: 0 !important;
    }
    .status_color {
        background: #ECFDF3;
        padding: 3px;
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
    .filter-option-inner-inner {
        color: #000;
    }
  .btn-sync {
    font-size: 18px !important;
    background-color: #FFFFFF  !important;
    border: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
    color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
  }

  .btn-sync:hover {
    background-color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
    border: 1px solid #FFF;
    color: #FFF !important;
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
    .bootstrap-select>.btn-default {
        width: 90%;
    }
    .bootstrap-select .dropdown-menu li a {
        background: #656565;
    }
    ,dropdown-toggle.bs-placeholder.btn-default,
    .bootstrap-select,
    .dropdown-toggle {
        background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;
    }
    .bootstrap-select>.btn-default:before {
        background-color: transparent;
    }
    .filter-option-inner-inner, #criteria {
        margin-left: 20px;
        margin-top: 3px;
        color: #000;
        font-size: 14px;
    }
    #criteria {
        border-bottom: 1px solid #d7d7d7 !important;
        padding: 22px;
    }
    .fg-line:not([class*=has-]):after {
        background: none !important;
    }
    .filter-option-inner-inner, #criteria {
        color: #fff;
    }
    .btn-pesq {
        font-size: 22px;
        margin-top: 15px;
        padding: 6px 13px !important;
        background-color: <?= GTS_CONFIG_ENV['primary_color']?> !important;
        color: #FFFFFF !important;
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
        .div-remover {
            justify-content: center !important;
            width: 100%;
        }
      
    }
</style>