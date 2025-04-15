<?php $this->load->view('header-mobile'); ?>

<div class="card">
  <div class="card-header">
     <h2 class="titulo-user"> Dados do Aluno</h2>
  
  </div>

  <div class="card-body card-padding">
    <form role="form" action="<?= isset($this->object) ? $this->module->getUrlEdit($this->object) : $this->module->getUrlAdd() ?>" method="POST" enctype="multipart/form-data">
      <div class="section-1">
        <div class="col-md-4">
          <h4 style="margin-left: 50px;color: #fff;">Definições</h4>
          <p style="margin-left: 50px;color: #fff;">Preencha o treino, medidas e informações de pagamento do aluno.</p>
        </div>
        <div class="col-md-7" style="margin-left: 7%;">
          <div class="col-md-12">
            <div class="form-group fg-line">
              <label for="name">Nome</label>
              <input type="text" class="form-control input-sm" required id="name" <?= getRetryInput('name') ?> name="name" value="<?= $object->getName() ?>">
            </div>
          </div>
        
          <div class="col-md-12">
              <div class="form-group">
                <div class="toggle-switch">
                  <label for="status" class="ts-label">Status</label>
                  <input id="status" class="status_cred" data-id='<?= $object->getId() ?>' name="status" type="checkbox" <?= $object->isActive() ? 'checked' : '' ?> hidden="hidden">
                  <label for="status" class="ts-helper"></label>
                </div>
              </div>
            </div>
        </div>
      </div>
      <div class="section col-md-5" style="display: grid;">
      <div class="col-md-12 link-header" style="display: flex;justify-content: space-around;">
          
          <h4 style="margin-left: 0px;color: #fff;">Treino</h4>
             <a style="display:flex; align-items: center; justify-content: center; margin-left:30 !important;" href="<?= $baseUrl . 'adm/adicionar-treino/' . $object->getId() ?>" class="btn btnAdd"><i class="zmdi zmdi-plus" style="margin-right: 5px;"></i> Adicionar</a>
          </div><br/>
          <div class="table-responsive m-t-10">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Data</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($treinos as $key => $value): ?>
                          <?php
                             $dataCriacao = $value->getDateCreated();
                             $tempoDuracaoMeses = $value->getTempoDuracao();
                             
                             $dataVencimento = clone $dataCriacao;
                             $dataVencimento->modify("+$tempoDuracaoMeses months");
                             $hoje = new DateTime();
                             
                             if ($hoje >= $dataVencimento) {
                                 $status = "Vencido"; 
                             } else {
                                 $status = "Em Dia";
                             }
                          ?>
                            <tr>
                                <td><?=$value->getName()?></td>
                                <td><?=$value->getDateCreated()->format('d/m/Y')?></td>
                                <td><?=$status?></td>
                              </tr>
                        <?php endforeach ?>
                        <?php if (empty($treinos)): ?>
                            <tr>
                                <td style="color: #fff;" colspan="6">Não há treinos cadastrados.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
      </div>
      <div class="section col-md-6" style="display: grid;margin-left: 40px;">
        <div class="col-md-12 link-header" style="display: flex;justify-content: space-around;">
            <h4 style="margin-left: 50px;color: #fff;">Pagamentos</h4>
            <a onclick="registrarPagamento(<?=$object->getId()?>)" style="display:flex; align-items: center; justify-content: center; margin-left:30 !important;" class="btn btnAdd"><i class="zmdi zmdi-plus" style="margin-right: 5px;"></i> Registrar Pagamento</a>
        </div><br/>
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
      <div class="clearfix"> </div>
      <hr>
      <div class="section col-md-12" style="display: grid">
        <div class="col-md-12 link-header" style="display: flex;justify-content: space-around;">
            <h4 style="margin-left: 0px;color: #fff;">Medidas</h4>
            <a style="display:flex; align-items: center; justify-content: center; margin-left:30 !important;" href="<?= $baseUrl . 'adm/adicionar-medidas/' . $object->getId() ?>" class="btn btnAdd"><i class="zmdi zmdi-plus" style="margin-right: 5px;"></i> Registrar Novas</a>
        </div> <br/>
        <div style="display: flex;justify-content: center;">
        <div class="table-responsive m-t-10">
                <table class="table">
                    <th>#</th>
                    <th>Peso</th>
                    <th>Altura</th>
                    <th>IMC</th>
                    <th>Abdômen</th>
                    <th>Cintura</th>
                    <th>Quadril</th>
                    <th>Peito</th>
                    <th>Coxa</th>
                    <th>Panturrilha</th>
                    <th>Bíceps</th>
                    <th>Antebraço</th>
         
                <?php foreach ($medidas as $key => $value): ?>
                     <tr>
                        <td><?= $value->getDateCreated()->format('d/m/Y') ?></td>
                        <td><?= $value->getPeso() ?> kg</td>
                        <td><?= $value->getAltura() ?> cm</td>
                        <td><?= $value->getImc() ?></td>
                        <td><?= $value->getAbdomem() ?> cm</td>
                        <td><?= $value->getCintura() ?> cm</td>
                        <td><?= $value->getQuadril() ?> cm</td>
                        <td><?= $value->getPeito() ?> cm</td>
                        <td><?= $value->getCoxa() ?> cm</td>
                        <td><?= $value->getPanturilha() ?> cm</td>
                        <td><?= $value->getBiceps() ?> cm</td>
                        <td><?= $value->getAntebraco() ?> cm</td>
                    </tr>
                        <?php endforeach ?>
                       
                        <?php if (empty($medidas)): ?>
                            <tr>
                                <td style="color: #fff;" colspan="6">Não há medidas cadastrados.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table> 
            </div>
          </div>
            <hr/>
      <div class="div-btns">
        <a href="<?= $this->module->getUrl() ?>" class="btn m-t-10 m-l-10 btnAdd">Voltar</a>
      </div>
    </form>
  </div>
</div>

<div class="colab-min row removerBorderBoxMobile" style="height: unset; padding-bottom:20px;">
        <div id="myModalAlt" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header" style="border-bottom: 1px solid #E4E7EC;">
                    <h3 class="modal-title">Pagamento</h3>
                </div>
                    <div class="modal-body" style="padding: 16px 40px !important;height: 200px;border-bottom: 1px solid #E4E7EC;">
                      <div class="col-md-12">
                        <div class="form-group fg-line">
                          <label for="name">Tipo:</label>
                            <select class="form-control input-sm selectpicker descRequired doclimpa" id="tipo_pagamento" title="Selecione" name="tipo_pagamento">
                                  <option value="Integral">Integral</option>
                                  <option value="Promoção Casal">Promoção Casal</option>
                            </select>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group fg-line">
                          <label for="name">Forma:</label>
                            <select class="form-control input-sm selectpicker descRequired doclimpa" id="forma_pagamento" title="Selecione" name="forma_pagamento">
                              <option value="Cartão">Cartão</option>
                              <option value="Espécie">Espécie</option>
                              <option value="Pix">Pix</option>
                            </select>
                        </div>
                      </div>
                    </div>
        
                    <div class="modal-footer">
                      <a class="btn m-t-10 m-l-10 btnAdd" data-dismiss="modal">Voltar</a>
                      <button type="button" id="btnSalvaPagamento" class="btn btn-sync m-t-10">Registrar</button>
                    </div>
                </div>
        
            </div>
        </div>
    </div>  

<script>
 
 let pagamentoId = null;

function registrarPagamento(id) {
  pagamentoId = id; 
  $('#myModalAlt').modal('show');
}

$('#btnSalvaPagamento').on('click', function () {
  const tipo = $('#tipo_pagamento').val();
  const forma = $('#forma_pagamento').val();

  if (!tipo) {
    swal("Atenção", "Você precisa selecionar um tipo de pagamento.", "warning");
    return;
  }
  if (!forma) {
    swal("Atenção", "Você precisa selecionar uma forma de pagamento.", "warning");
    return;
  }

  $("#loadCompleto").show();

  $.ajax({
    url: baseUrl + "Admin/Main/registrarPagamento/" + pagamentoId,
    type: "POST",
    dataType: "json",
    data: {
      tipo_pagamento: tipo,
      forma_pagamento: forma
    }
  }).done(function(result) {
    $("#loadCompleto").hide();
    $('#myModalAlt').modal('hide');
    swal("Sucesso!", "Pagamento Registrado com Sucesso!", "success");
    location.reload();
  }).fail(function() {
    $("#loadCompleto").hide();
    swal("Erro!", "Erro ao registrar pagamento. Tente novamente!", "error");
  });
});
</script>


<style>
  body {
    font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';
  }

  #header,
  footer {
    display: none;
  }

  #main {
    padding: 20px 0 !important;
  }

  section, .card {
    background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;
  }
  .section {
    margin-top: 30px;
    padding-bottom: 10px;
  }
  .titulo-user {
    font-size: 29px !important;
    font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
    margin-bottom: 8px !important;
    color: #fff;
  }
  th {
    background-color: #fff;
    padding: 5px;
  }

  small {
    font-size: 16px !important;
  }
  td {
    color: #fff;
    text-align: center;
    padding: 10px;
  }
  .sidebar {
    background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    top: 0px;
    height: 100%;
  }

  .card {
    border-left: 1px solid #E4E7EC;
    box-shadow: none !important;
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

  .section-1,
  .section-2 {
    border-bottom: 1px solid #E4E7EC;
    display: flex;
  }

  .div-btns {
    display: flex;
    justify-content: flex-end;
    padding: 20px;
  }

  .titulo-user {
    margin-top: 20px !important;
    border-bottom: 1px solid #E4E7EC;
    padding-bottom: 15px;
    width: 90%;
    padding-left: 30px;
  }

  form {
    margin: 0px 150px 0px 30px;
  }

  .bootstrap-select {
    height: 20px;
  }
  
  .form-control {
    border: none !important;
    height: 20px;
    color: #373535;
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

  .btn-sync {
    font-size: 18px !important;
    background-color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
    color: #FFFFFF !important;
  }

  .btn-sync:hover {
    background-color: #FFFFFF !important;
    border: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
    color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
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
    background-color: #FFFFFF !important;
    border: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
    color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
  }

  .btnAdd:hover {
    background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?> !important;
    color: #FFFFFF !important;
  }

  #header-mobile {
    display: none;
  }

  .toggle-switch .ts-helper:before {
    border-radius: 10px !important;
    box-shadow: none !important;
  }

  .fg-line:not([class*=has-]):after {
    background: none !important;
  }

  .bootstrap-select>.btn-default {
    border-bottom: 0px !important;
  }

  .checkbox .input-helper:before {
    width: 22px;
    height: 22px;
    border-radius: 5px;
  }

  .checkbox input:checked+.input-helper:before {
    background-color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
  }

  .checkbox .input-helper:after {
    font-size: 18px;
  }

  .checkbox input:checked+.input-helper:before,
  .radio input:checked+.input-helper:before {
    border-color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
  }

  @media(max-width: 1004px) {

    .section-1,
    .section-2 {
      display: block !important;
    }

    form {
      margin: 0px 40px 0px 10px;
    }
  }

  @media(max-width: 1280px) {

    #main,
    #content,
    .container {
      padding: 0 !important;
    }

    #header-mobile {
      display: block !important;
    }

    .card {
      margin-top: 20px;
    }

    .pesquisar {
      width: 70%;
    }
  }
  @media(max-width: 880px) {
    .section {
      display: block !important;
      margin-left: 0 !important;
    }
    form {
        margin: 0px 10px 0px 10px !important;
    }
    .link-header {
      display: grid !important;
      text-align: center;
    }
    h4 {
      margin-left: 0 !important;
    }
    .div-btns {
      display: grid !important;
      justify-content: unset !important;
    }
  }

</style>