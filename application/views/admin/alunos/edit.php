<?php $this->load->view('header-mobile'); ?>

<div class="card">
  <div class="card-header">
    <div class="col-md-4">
      <h2 class=" titulo-user"> Dados do Aluno</h2>
    </div>
     <div class="col-md-6 div-btns">
        <a href="<?= $this->module->getUrl() ?>" class="btn m-t-10 m-l-10 btnAdd">Voltar</a>
      </div>
  </div>
  <div class="clearfix"></div>

  <div class="card-body card-padding">
    <form role="form" action="<?= $this->module->getUrl() . "/edit/" . $object->getId() ?>" method="POST" enctype="multipart/form-data">
      <div class="section-1" style="border-top: 1px solid #fff;padding-top: 20px;">
        <div class="col-md-4">
          <h4 style="margin-left: 50px;color: #fff;">Definições</h4>
          <p style="margin-left: 50px;color: #fff;">Preencha o treino, medidas e informações de pagamento do aluno.</p>
        </div>
        <div class="col-md-7">
          <div>  
            <div class="col-md-12 div-profile">
              <div class="profile-wrapper" id="profile-display" style="background-image: url('<?= base_url() . $object->getPicture() ?: '' ?>')">
                  <?php if (!$object->getPicture()): ?>
                      <i class="fas fa-user" style="font-size: 78px;"></i>
                  <?php endif; ?>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group fg-line">
                <label for="name">Nome</label>
                <input type="text" class="form-control input-sm" required id="name" <?= getRetryInput('name') ?> name="name" value="<?= $object->getName() ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group fg-line">
                <label for="email">CPF </label>
                <input type="cpf" class="form-control input-sm" id="cpf" <?= getRetryInput('cpf') ?> name="cpf" value="<?= $object->getCpf() ?>">
              </div>
            </div>
            <div class="col-md-6">
                <div class="form-group fg-line">
                  <label for="bio">Data de Nascimento</label>
                  <input type="dtNascimento" class="form-control input-sm data_nascimento dataAjustada date-picker somenteNumeros" required id="dtNascimento" <?= getRetryInput('dtNascimento') ?> name="dtNascimento" value="<?= $object->getDtNascimento() ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group fg-line">
                  <label for="bio">Whatsapp</label>
                  <input type="telefone" class="form-control input-sm somenteNumeros telefone" id="telefone" <?= getRetryInput('telefone') ?> name="telefone" value="<?= $object->getNumero() ?>">
                </div>
            </div>
            <div class="col-md-6">
                        <div class="form-group fg-line">
                            <label for="bio">Dia de Vencimento</label>
                            <select class="form-control input-sm selectpicker descRequired doclimpa" id="diaVencimento" title="Selecione" name="diaVencimento">
                                <option value="1" <?= $object->getDiaVencimento() == '1' ? 'selected' : '' ?>>1</option>
                                <option value="5" <?= $object->getDiaVencimento() == '5' ? 'selected' : '' ?>>5</option>
                                <option value="10" <?= $object->getDiaVencimento() == '10' ? 'selected' : '' ?>>10</option>
                                <option value="15" <?= $object->getDiaVencimento() == '15' ? 'selected' : '' ?>>15</option>
                                <option value="20" <?= $object->getDiaVencimento() == '20' ? 'selected' : '' ?>>20</option>
                                <option value="25" <?= $object->getDiaVencimento() == '25' ? 'selected' : '' ?>>25</option>
                            </select>
                        </div>
                    </div>
            <div class="col-md-6">
              <div class="form-group">
                <div class="toggle-switch">
                  <label for="status" class="ts-label">Status</label>
                  <input id="status" class="status_aluno" data-id='<?= $object->getId() ?>' name="status" type="checkbox" <?= $object->isActive() ? 'checked' : '' ?> hidden="hidden">
                  <label for="status" class="ts-helper"></label>
                </div>
              </div>
            </div>
              
            <div class="col-md-12 div-btns" style="padding-top: 0 !important;justify-content: space-around !important;">
                <button type="button" onclick="remover(<?=$object->getId()?>)" class="btn btnRem m-t-10">Remover Aluno</button>
                <button type="submit" class="btn btnAdd m-t-10">Editar Aluno</button>
            </div>
            </div>
        </div>
    </form>
  </div>
    <div class="section-1 col-12 col-md-11" style="justify-content: center;">
      <div class="section col-md-8" style="display: grid;">
          <div class="col-md-12 link-header" style="display: flex;justify-content: space-around;">
            <h4 style="margin-left: 0px;color: #fff;">Treino</h4>
             <a style="display:flex; align-items: center; justify-content: center; margin-left:30 !important;" href="<?= $baseUrl . 'adm/adicionar-treino/' . $object->getId() ?>" class="btn btnAdd"><i class="zmdi zmdi-plus" style="margin-right: 5px;"></i> Adicionar</a>
          </div><br/>
          <div class="table-responsive m-t-10">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($treinos as $key => $value): ?>
                          <?php
                             $dataCriacao = $value->getDateCreated();
                             $tempoDuracaoMeses = $value->getTempoDuracao();
                             
                             $dataVencimento = clone $dataCriacao;
                             $dataVencimento->modify("+$tempoDuracaoMeses weeks");
                             $hoje = new DateTime();
                             
                             if ($hoje >= $dataVencimento) {
                                 $status = "Vencido"; 
                             } else {
                                 $status = "Em Dia";
                             }
                          ?>
                            <tr>
                                <td><a onclick="modalTreino(<?=$value->getId()?>)">
                               <h4 style="color: #fff;cursor: pointer;"><?=$value->getName()?></h4>
                                <?=$value->getGruposMusculares()?>
                              </a></td>

                                <td> <a onclick="modalTreino(<?=$value->getId()?>)">
                                <?=$value->getDateCreated()->format('d/m/Y')?></a></td>
                                <td> <a onclick="modalTreino(<?=$value->getId()?>)">
                                <?=$status?></a></td>
                                <td><a href="<?= $baseUrl . 'adm/treino/editar/' . $value->getId() ?>" class="btn btnAdd"><i class="fas fa-edit"></i></a>
                             <a href="<?= $baseUrl . 'adm/desativar-treino/' . $value->getId() ?>" onclick="return confirm('Deseja realmente remover este treino?');" class="btn btn-sync"><i class="zmdi zmdi-close"></i></a></td>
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
    
    </div>
    <div class="section-1 col-12 col-md-11" style="justify-content: center;">
    <div class="section col-md-8" style="display: grid;">
        <div class="col-md-12 link-header" style="display: flex;justify-content: space-around;">
            <h4 style="margin-left: 0px;color: #fff;">Medidas</h4>
            <a style="display:flex; align-items: center; justify-content: center; margin-left:30 !important;" href="<?= $baseUrl . 'adm/adicionar-medidas/' . $object->getId() ?>" class="btn btnAdd"><i class="zmdi zmdi-plus" style="margin-right: 5px;"></i> Registrar Novas</a>
        </div> <br/>
        <div style="display: flex;justify-content: center;">
          <div class="table-responsive m-t-10">
                <table class="table">
                    <th>Data</th>
                    <th>Status</th>
         
                <?php foreach ($medidas as $key => $value): ?>
                          <?php
                              $hoje = new DateTime();
                              $dataMedidas = $value->getDateCreated();
                              $diferenca = $hoje->diff($dataMedidas);
                              if ($diferenca->days <= 30) {
                                  $status = "Em Dia";
                              } else {
                                  $status = "Vencida";
                              }
                          ?>
                     <tr>
                        <td><a onclick="modalMedidas(<?=$value->getId()?>)">
                          <?= $value->getDateCreated()->format('d/m/Y') ?></a></td>
                        <td><a onclick="modalMedidas(<?=$value->getId()?>)">
                          <?=$status?></a></td>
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
      </div>
    </div>
     <div class="col-12 col-md-12">
      <div class="section-1 section col-md-11" style="display: grid;">

        <div class="col-md-12 link-header" style="display: flex;justify-content: space-around;">
            <h4 style="margin-left: 50px;color: #fff;">Pagamentos</h4>
            <a onclick="registrarPagamento(<?=$object->getId()?>)" style="display:flex; align-items: center; justify-content: center; margin-left:30 !important;" class="btn btnAdd"><i class="zmdi zmdi-plus" style="margin-right: 5px;"></i> Registrar Pagamento</a>
        </div><br/>
          <div class="table-responsive m-t-10" style="display: flex;justify-content: center;">
                <table class="table" style="width: auto;">
                    <thead>
                        <tr>
                            <th>Data Referente</th>
                            <th>Status</th>
                            <th>Tipo</th>
                            <th>Forma</th>
                            <th>Data Pagamento</th>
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
                                <td><?= $value->getDataReferente() ? $value->getDataReferente()->format('d/m/Y') : $value->getDateCreated()->format('d/m/Y')?></td> 
                                <td><?=$status?></td>
                                <td><?=$value->getTipoPagamento()?></td>
                                <td><?=$value->getFormaPagamento()?></td>
                                <td><?=$value->getDateCreated()->format('d/m/Y')?></td>
                            </tr>
                        <?php endforeach ?>

                        <?php if (empty($pagamento)): ?>
                            <tr>
                                <td style="color: #fff;" colspan="6">Não há pagamentos registrados.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
              </div> <br/>
              <?php if (!empty($produtos)): ?>
              <div class="table-responsive m-t-10" style="display: flex;justify-content: center;">
                <table class="table" style="width: auto;">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Status</th>
                            <th>Valor</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $key => $value): ?>
                            <tr>
                                <td><?=$value->getProduto()?></td>
                                <td><?=$value->getPago() ? 'Pagamento feito' : 'Pagamento Pendente'?></td>
                                <td><?=$value->getFormaPagamento()?></td>
                                <td>
                                <?php if ($value->getPago() == false): ?>
                                  <a onclick="registrarPagamentoProduto(<?=$value->getId()?>)" style="display:flex; align-items: center; justify-content: center; margin-left:30 !important;" class="btn btnAdd"> Pagamento</a>
                                  <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>

                        <?php if (empty($pagamento)): ?>
                            <tr>
                                <td style="color: #fff;" colspan="6">Não há pagamentos registrados.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
              </div>
              <?php endif ?>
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
  <?php foreach ($treinos as $value): ?>
      <div class="colab-min row removerBorderBoxMobile" style="height: unset; padding-bottom:20px;">
        <div id="modalTreino<?=$value->getId()?>" class="modal fade" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 15px;">
              <div class="modal-header" style="border-bottom: 1px solid #E4E7EC;">
                    <h3 class="modal-title" id="labelTreino<?=$value->getId()?>"><?=$value->getName()?></h3>
                </div>
                <div class="modal-body" style="margin-top: 20px;">
                    <h5><strong>Criado em:</strong> <?=$value->getDateCreated()->format('d/m/Y')?></h5>
                    <h5><strong>Grupos Musculares:</strong> <?=$value->getGruposMusculares()?></h5>
                    <h5><strong>Tempo de Duração:</strong> <?=$value->getTempoDuracao()?> semanas</h5>

                    <hr>
                    <h4 class="colorRed">Exercícios</h4>
                    <ul>
                        <?php foreach ($value->getExercicio() as $ex): ?>
                          <?php 
                              $repeticoes = $ex->getRepeticoes();
                              if (preg_match('/\d$/', $repeticoes)) {
                                  $textoRepeticoes = $repeticoes . ' repetições';
                              } else {
                                  $textoRepeticoes = $repeticoes;
                              }
                          ?>
                            <li>
                            <h4><?=$ex->getExercicio()->getName()?> </h4>
                                <h5><?=$ex->getSeries()?> séries x <?=$textoRepeticoes?> </h5>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div> 
                <div class="modal-footer" style="text-align: center;">
                  <a class="btn m-t-10 m-l-10 btn-sync" data-dismiss="modal">OK</a>
                </div>
            </div>
           
        </div>
    </div>  
  <?php endforeach; ?>

  
  <?php foreach ($medidas as $value): ?>
      <div class="colab-min row removerBorderBoxMobile" style="height: unset; padding-bottom:20px;">
        <div id="modalMedidas<?=$value->getId()?>" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header" style="border-bottom: 1px solid #E4E7EC;">
                    <h3 class="modal-title" id="labelTreino<?=$value->getId()?>"> Data: <?=$value->getDateCreated()->format('d/m/Y')?></h3>
                </div>
                <div class="modal-body" style="margin-top: 20px;">
                  <div class="m-t-10">
                  <table class="table table-bordered" style="background-color: #585858;">
                    <tr>
                        <th>Peso</th>
                        <td><?= $value->getPeso() ?> kg</td>
                    </tr>
                    <tr>
                        <th>Altura</th>
                        <td><?= $value->getAltura() ?> cm</td>
                    </tr>
                    <tr>
                        <th>IMC</th>
                        <td><?= $value->getImc() ?></td>
                    </tr>
                    <tr>
                        <th>Abdômen</th>
                        <td><?= $value->getAbdomem() ?> cm</td>
                    </tr>
                    <tr>
                        <th>Cintura</th>
                        <td><?= $value->getCintura() ?> cm</td>
                    </tr>
                    <tr>
                        <th>Quadril</th>
                        <td><?= $value->getQuadril() ?> cm</td>
                    </tr>
                    <tr>
                        <th>Peito</th>
                        <td><?= $value->getPeito() ?> cm</td>
                    </tr>
                    <tr>
                        <th>Coxa</th>
                        <td><?= $value->getCoxa() ?> cm</td>
                    </tr>
                    <tr>
                        <th>Panturrilha</th>
                        <td><?= $value->getPanturilha() ?> cm</td>
                    </tr>
                    <tr>
                        <th>Bíceps</th>
                        <td><?= $value->getBiceps() ?> cm</td>
                    </tr>
                    <tr>
                        <th>Antebraço</th>
                        <td><?= $value->getAntebraco() ?> cm</td>
                    </tr>
                </table>
                </div>
                <div class="modal-footer" style="text-align: center;">
                  <a class="btn m-t-10 m-l-10 btn-sync" data-dismiss="modal">OK</a>
                </div>
            </div>
        </div>
    </div>  
  <?php endforeach; ?>
<script>

function modalTreino(id) {
  $('#modalTreino' + id).modal('show');
}

function modalMedidas(id) {
  $('#modalMedidas' + id).modal('show');
}

function remover(id) {
    swal({
      title: "Tem certeza que deseja remover o aluno?",
      type: "warning",
      showCancelButton: true,
      confirmButtonColor: "#DD6B55",
      confirmButtonText: "Remover",
      cancelButtonText: "Cancelar",
      closeOnConfirm: false
    }, function () {
      $.ajax({
        url: baseUrl + 'Admin/Alunos/remover/' + id,
        type: 'POST', 
        dataType: 'json',
        data: {
          id: id
        },
        success: function(response) {
          if (response.status) {
            notify('Aluno removido com sucesso!', 'success');
            window.location.href = baseUrl + 'Admin/Alunos';
          } else {
            notify('Erro ao remover aluno!', 'error');
          }
        }
      });
    });
  }
  
   $('.status_aluno').on('change', function() {
        const id = $(this).data('id');
        const status = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: baseUrl + 'Admin/Alunos/alterarStatus',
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


 let pagamentoId = null;

function registrarPagamento(id) {
  pagamentoId = id; 
  $('#myModalAlt').modal('show');
}

function registrarPagamentoProduto(id) {
  produtoId = id; 
  $.ajax({
    url: baseUrl + "Admin/Main/registrarPagamentoProduto/" + produtoId,
    type: "POST",
    dataType: "json",
   
  }).done(function(result) {
    $("#loadCompleto").hide();
    swal("Sucesso!", "Pagamento Registrado com Sucesso!", "success");
    location.reload();
  }).fail(function() {
    $("#loadCompleto").hide();
    swal("Erro!", "Erro ao registrar pagamento. Tente novamente!", "error");
  });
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


function isValidCPF(cpf) {
    cpf = cpf.replace(/[^\d]+/g, '');
    if (cpf === '' || cpf.length !== 11 || /^(\d)\1+$/.test(cpf)) return false;
    
    let soma = 0, resto;
    for (let i = 1; i <= 9; i++) soma += parseInt(cpf[i - 1]) * (11 - i);
    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf[9])) return false;

    soma = 0;
    for (let i = 1; i <= 10; i++) soma += parseInt(cpf[i - 1]) * (12 - i);
    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    return resto === parseInt(cpf[10]);
  }

  // Valida Data de Nascimento (formato brasileiro DD/MM/AAAA ou ISO AAAA-MM-DD)
  function isValidDate(dateStr) {
    const parts = dateStr.includes('/') ? dateStr.split('/') : dateStr.split('-');
    let day, month, year;
    
    if (parts.length === 3) {
      if (dateStr.includes('/')) {
        [day, month, year] = parts.map(Number);
      } else {
        [year, month, day] = parts.map(Number);
      }
      const date = new Date(year, month - 1, day);
      const today = new Date();
      return (
        date.getFullYear() === year &&
        date.getMonth() === month - 1 &&
        date.getDate() === day &&
        date <= today &&
        year > 1900
      );
    }
    return false;
  }

  function isValidPhone(phoneStr) {
    const regex = /^\(\d{2}\)\d{5}-\d{4}$/;
    return regex.test(phoneStr);
  }

  function isCpfOrPhoneFilled(cpf, telefone) {
    return (cpf.trim() !== '' || telefone.trim() !== '');
  }


  document.querySelector('form').addEventListener('submit', function (e) {
    const cpfInput = document.getElementById('cpf');
    const dtNascimentoInput = document.getElementById('dtNascimento');
    const telefoneInput = document.getElementById('telefone');

    const cpfValido = isValidCPF(cpfInput.value);
    const dataValida = isValidDate(dtNascimentoInput.value);
    const telefoneValida = isValidPhone(telefoneInput.value);
    const cpfOuTelefone = isCpfOrPhoneFilled(cpfInput.value, telefoneInput.value);

    if (!cpfOuTelefone) {
        notify("Preencha o CPF ou o Whatsapp.");
        cpfInput.focus();
        e.preventDefault();
        return false;
    }

    if (cpfInput.value.trim() !== '' && !cpfValido) {
      notify('CPF inválido!');
      cpfInput.focus();
      e.preventDefault();
      return false;
    }

    if (telefoneInput.value.trim() !== '' && !telefoneValida) {
      notify('Telefone inválido!');
      telefoneInput.focus();
      e.preventDefault();
      return false;
    }

    if (!dataValida) {
      notify('Data de nascimento inválida!');
      dtNascimentoInput.focus();
      e.preventDefault();
      return false;
    }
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
a {
  color: #fff;
  cursor: pointer;
}
  section, .card {
    background: linear-gradient(278deg, #1f2229, #1f2229);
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
    padding-bottom: 15px;
    width: 90%;
    padding-left: 30px;
  }

  form {
    margin: 0px 150px 0px 30px;
  }
  .div-profile {
    justify-content: center;
    display: flex;
    padding: 10px;
  }
  .profile-wrapper {
        border: 1px solid #fff;
        width: 170px;
        height: 170px;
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

  .btnRem {
    font-size: 18px;
    background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?> !important;
    color: #fff !important;
  }

  .btnRem:hover {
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
    .table-responsive {
      justify-content: flex-start !important;
    }
  }

</style>