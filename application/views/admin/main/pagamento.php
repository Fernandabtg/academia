<?php $this->load->view('header-mobile'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="card">
    <div class="card-header" style="display: inline-flex;width: 100%;">
        <div class="col-md-9">
            <h2 class="titulo-user" style="color: #fff;font-weight: 900;">
            <i class="fa-solid fa-sack-dollar"></i> Pagamentos </h2>
            </h2>
        </div>
        <div class="col-md-3 link-header" style="display: inline-flex">
            <a style="display:flex; align-items: center; justify-content: center; margin-left:0 !important;" onclick="registrarPagamento()" class="btn btnAdd"><i class="zmdi zmdi-plus" style="margin-right: 5px;"></i> Registrar Pagamento</a>
        </div>
    </div>
    <div class="card-body card-padding row" style="margin-bottom: 10px;">
        <h3 id="toggleFaturamento" style="cursor: pointer; color: #fff; margin: 15px;">
            Faturamentos <i class="fa fa-angle-down"></i>
        </h3>
        <div id="FaturamentoContainer" style="display:none;">
          <div class="col-sm-4 col-md-4">
              <div class="medium-charts">
                  <small>Recebido no dia</small>
                  <h2 class="text-color"><?= number_format($recebidoDia, 2, ',', '.'); ?></h2>

                  <small>No Pix: R$ <?= number_format($pixDia, 2, ',', '.') ?></small>
                  <small>No Cartão: R$ <?= number_format($cartaoDia, 2, ',', '.') ?></small>
                  <small>Em Espécie: R$ <?= number_format($especieDia, 2, ',', '.') ?></small>
                  <small>Vendas: R$ <?= number_format($vendaDia, 2, ',', '.') ?></small>
              </div>
          </div>
          <div class="col-sm-4 col-md-4">
              <div class="medium-charts">
                  <small>Recebido na semana</small>
                  <h2 class="text-color"><?= number_format($recebidoSemana, 2, ',', '.'); ?></h2>

                  <small>No Pix: R$ <?= number_format($pixSemana, 2, ',', '.') ?></small>
                  <small>No Cartão: R$ <?= number_format($cartaoSemana, 2, ',', '.') ?></small>
                  <small>Em Espécie: R$ <?= number_format($especieSemana, 2, ',', '.') ?></small>
                  <small>Vendas: R$ <?= number_format($vendaSemana, 2, ',', '.') ?></small>
              </div>
          </div>
          <div class="col-sm-4 col-md-4">
              <div class="medium-charts">
                  <small>Recebido no mes</small>
                  <h2 class="text-color"><?= number_format($recebidoMes, 2, ',', '.'); ?></h2>

                  <small>No Pix: R$ <?= number_format($pixMes, 2, ',', '.') ?></small>
                  <small>No Cartão: R$ <?= number_format($cartaoMes, 2, ',', '.') ?></small>
                  <small>Em Espécie: R$ <?= number_format($especieMes, 2, ',', '.') ?></small>
                  <small>Vendas: R$ <?= number_format($vendaMes, 2, ',', '.') ?></small>
              </div>
          </div>
        </div>
    </div>
   
    <div class="card-body card-padding row" style="margin-bottom: 10px;">
        <h3 id="togglePagPendentes" style="cursor: pointer; color: #fff; margin: 15px;">
            Pagamentos Pendentes <i class="fa fa-angle-down"></i>
        </h3>
        <div id="PagPendentesContainer" style="display:none;">
            <div class="card-header">
                <div class="col-md-3 buscaTxt">
                    <div class="pesquisar form-group">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="text" value="<?= isset($criteriaUsed) ? $criteriaUsed : '' ?>" name="criteria" class="form-control" id="criteria" placeholder="Buscar">
                    </div>
                </div>
            </div>              
            <div id="exibir10Lead" style="width: 100%; overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome do Aluno</th>
                            <th>Último Pagamento</th>
                            <th>Tempo de atraso</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagamentosPendentes as $key => $object): ?> 
                           <?php
                              $tempoAtraso = 0;
                              $hoje = new DateTime();
                              $dataUltimoPagamento = $object->getDateCreated();
                              $intervalo = $dataUltimoPagamento->diff($hoje);

                              // 🔹 Monta o texto do atraso
                              if ($intervalo->y > 0) {
                                  $tempoAtraso = $intervalo->y . ' ano(s) ';
                              }
                              if ($intervalo->m > 0) {
                                  $tempoAtraso .= $intervalo->m . ' mês(es) ';
                              }
                              if ($intervalo->d > 0) {
                                  $tempoAtraso .= $intervalo->d . ' dia(s)';
                              }
                              if (empty($tempoAtraso)) {
                                  $tempoAtraso = 'Hoje';
                              }
                              ?>
                            <tr>
                              <td><?=$object->getId()?></td>
                              <td><?=$object->getAluno()->getName()?></td>
                              <td><?=$object->getDateCreated()->format('d/m/Y H:i')?></td>
                              <td><?= $tempoAtraso ?></td>
                            </tr>
                        <?php endforeach ?>

                        <?php if (empty($pagamentosPendentes)): ?>
                            <tr>
                                <td style="color: #fff;" colspan="6">Não há pagamentos pendentes.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-12">
             <div id="data-table-basic-footer" class="bootgrid-footer container-fluid">
                  <div class="col-sm-6 infoBar" style="float: right;">
                      <div class="infos" style="border-radius: 10px;color: #fff;">Total de <?=count($pagamentosPendentes)?> pagamentos pendentes</div>
                  </div>
              </div>
            </div>
        </form>
      </div>
    </div>
    <div class="card-body card-padding row" style="margin-bottom: 10px;">
        <h3 id="toggleSemPag" style="cursor: pointer; color: #fff; margin: 15px;">
            Pendências de Registro <i class="fa fa-angle-down"></i>
        </h3>
        <div id="SemPagContainer" style="display:none;">
            <div class="card-header">
                <div class="col-md-3 buscaTxt">
                    <div class="pesquisar form-group">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="text" value="<?= isset($criteriaUsed) ? $criteriaUsed : '' ?>" name="criteria1" class="form-control" id="criteria1" placeholder="Buscar">
                    </div>
                </div>
            </div>              
            <div id="exibir10Lead1" style="width: 100%; overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome do Aluno</th>
                            <th>Data de início</th>
                            <th>Tempo do início</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alunosSemPagamento as $key => $object): ?> 
                            <?php
                                $tempoAtraso = '';
                                $hoje = new DateTime();
                                $dataRegistro = $object->getDateCreated();
                                $intervalo = $dataRegistro->diff($hoje);
                                
                                // 🔸 Monta o texto do atraso com zero à esquerda se for < 10
                                if ($intervalo->y > 0) {
                                    $tempoAtraso = str_pad($intervalo->y, 2, "0", STR_PAD_LEFT) . ' ano(s) ';
                                }
                                if ($intervalo->m > 0) {
                                    $tempoAtraso .= str_pad($intervalo->m, 2, "0", STR_PAD_LEFT) . ' mês(es) ';
                                }
                                if ($intervalo->d > 0) {
                                    $tempoAtraso .= str_pad($intervalo->d, 2, "0", STR_PAD_LEFT) . ' dia(s)';
                                }
                                
                                if (empty($tempoAtraso)) {
                                    $tempoAtraso = 'Hoje';
                                }
                              ?>
                            <tr>
                              <td><?=$object->getId()?></td>
                              <td><?=$object->getName()?></td>
                              <td><?=$object->getDateCreated()->format('d/m/Y H:i')?></td>
                              <td><?= $tempoAtraso ?></td>
                            </tr>
                        <?php endforeach ?>

                        <?php if (empty($alunosSemPagamento)): ?>
                            <tr>
                                <td style="color: #fff;" colspan="6">Não há registros pendentes.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-12">
             <div id="data-table-basic-footer" class="bootgrid-footer container-fluid">
                  <div class="col-sm-6 infoBar" style="float: right;">
                      <div class="infos" style="border-radius: 10px;color: #fff;">Total de <?=count($alunosSemPagamento)?> registros pendentes</div>
                  </div>
              </div>
            </div>
        </form>
      </div>
    </div>
    <div class="card-body card-padding row" style="margin-bottom: 10px;">
        <h3 id="togglePagVendas" style="cursor: pointer; color: #fff; margin: 15px;">
            Registros Vendas <i class="fa fa-angle-down"></i>
        </h3>
        <div id="PagVendasContainer" style="display:none;">
            <div class="card-header">
                <div class="col-md-3 buscaTxt">
                    <div class="pesquisar form-group">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="text" value="<?= isset($criteriaUsed) ? $criteriaUsed : '' ?>" name="criteria" class="form-control" id="criteria2" placeholder="Buscar">
                    </div>
                </div>
            </div>              
            <div id="exibir10Lead2" style="width: 100%; overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produto</th>
                            <th>Valor</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagamentosVenda as $key => $object): ?>
                            <tr>
                              <td><?=$object->getId()?></td>
                              <td><?=$object->getProduto()?></td>
                              <td>R$ <?= (strpos($object->getFormaPagamento(), ',') === false) ? $object->getFormaPagamento() . ',00' : $object->getFormaPagamento() ?>
                              </td>
                              <td><?=$object->getDateCreated()->format('d/m/Y H:i')?></td>
                            </tr>
                        <?php endforeach ?>

                        <?php if (empty($pagamentosVenda)): ?>
                            <tr>
                                <td style="color: #fff;" colspan="6">Não há vendas cadastradas.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-12">
             <div id="data-table-basic-footer" class="bootgrid-footer container-fluid">
                  <div class="col-sm-6 infoBar" style="float: right;">
                      <div class="infos" style="border-radius: 10px;color: #fff;">Total de <?=count($pagamentosVenda)?> vendas</div>
                  </div>
              </div>
            </div>
        </form>
      </div>
    </div>
    <div class="card-body card-padding row" style="margin-bottom: 10px;">
        <h3 id="togglePagAtual" style="cursor: pointer; color: #fff; margin: 15px;">
            Registros desse Mês <i class="fa fa-angle-down"></i>
        </h3>
        <div id="PagAtualContainer" style="display:none;">
            <div class="card-header">
                <div class="col-md-3 buscaTxt">
                    <div class="pesquisar form-group">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="text" value="<?= isset($criteriaUsed) ? $criteriaUsed : '' ?>" name="criteria" class="form-control" id="criteria3" placeholder="Buscar">
                    </div>
                </div>
            </div>              
            <div id="exibir10Lead3" style="width: 100%; overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome do Aluno</th>
                            <th>Tipo de Pagamento</th>
                            <th>Forma de Pagamento</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagamentosMesAtual as $key => $object): ?> 
                            <tr>
                              <td><?=$object->getId()?></td>
                              <td><?=$object->getAluno()->getName()?></td>
                              <td><?=$object->getTipoPagamento()?></td>
                              <td><?=$object->getFormaPagamento()?></td>
                              <td><?=$object->getDateCreated()->format('d/m/Y H:i')?></td>
                            </tr>
                        <?php endforeach ?>

                        <?php if (empty($pagamentosMesAtual)): ?>
                            <tr>
                                <td style="color: #fff;" colspan="6">Não há registros cadastrados.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-12">
             <div id="data-table-basic-footer" class="bootgrid-footer container-fluid">
                  <div class="col-sm-6 infoBar" style="float: right;">
                      <div class="infos" style="border-radius: 10px;color: #fff;">Total de <?=count($pagamentosMesAtual)?> registros</div>
                  </div>
              </div>
            </div>
        </form>
    </div>
    </div>

    <div class="card-body card-padding row" style="margin-bottom: 10px;">
        <h3 id="togglePagAnterior" style="cursor: pointer; color: #fff; margin: 15px;">
            Registros do Mês Anterior <i class="fa fa-angle-down"></i>
        </h3>
        <div id="PagAnteriorContainer" style="display:none;">
            <div class="card-header">
                <div class="col-md-3 buscaTxt">
                    <div class="pesquisar form-group">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="text" value="<?= isset($criteriaUsed) ? $criteriaUsed : '' ?>" name="criteria" class="form-control" id="criteria4" placeholder="Buscar">
                    </div>
                </div>
            </div>              
            <div id="exibir10Lead4" style="width: 100%; overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome do Aluno</th>
                            <th>Tipo de Pagamento</th>
                            <th>Forma de Pagamento</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagamentosMesAnterior as $key => $object): ?> 
                            <tr>
                              <td><?=$object->getId()?></td>
                              <td><?=$object->getAluno()->getName()?></td>
                              <td><?=$object->getTipoPagamento()?></td>
                              <td><?=$object->getFormaPagamento()?></td>
                              <td><?=$object->getDateCreated()->format('d/m/Y H:i')?></td>
                            </tr>
                        <?php endforeach ?>

                        <?php if (empty($pagamentosMesAnterior)): ?>
                            <tr>
                                <td style="color: #fff;" colspan="6">Não há registros cadastrados.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-12">
             <div id="data-table-basic-footer" class="bootgrid-footer container-fluid">
                  <div class="col-sm-6 infoBar" style="float: right;">
                      <div class="infos" style="border-radius: 10px;color: #fff;">Total de <?=count($pagamentosMesAnterior)?> registros</div>
                  </div>
              </div>
            </div>
        </form>
      </div>
    </div>
    <div class="card-body card-padding row" style="margin-bottom: 10px;">
        <h3 id="toggleGraficos" style="cursor: pointer; color: #fff; margin: 15px;">
            Gráficos <i class="fa fa-angle-down"></i>
        </h3>
        <div id="graficosContainer" style="display:none;">
            <div class="col-md-12">
                <canvas id="graficoPagamentosDia" height="80"></canvas>
            </div>
            <hr/>
            <div class="col-md-12">
                <canvas id="graficoPagamentosSemana" height="80"></canvas>
            </div>
            <hr/>
            <div class="col-md-12">
                <canvas id="graficoPagamentosMes" height="80"></canvas>
            </div>
        </div>
    </div>
</div>


<div class="colab-min row removerBorderBoxMobile" style="height: unset; padding-bottom:20px;">
        <div id="myModalAlt" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header" style="border-bottom: 1px solid #E4E7EC;">
                    <h3 class="modal-title">Pagamento</h3>
                </div>
                    <div class="modal-body" style="padding: 16px 40px !important;height: 300px;border-bottom: 1px solid #E4E7EC;">
                    <div class="col-md-12">
                        <div class="form-group fg-line">
                          <label for="name">Aluno:</label>
                          <select class="form-control input-sm selectpicker descRequired doclimpa" id="alunoSelect" title="Selecione" data-live-search="true" name="alunoSelect[]">
                            <?php foreach ($alunos as $aluno) : ?>
                                <option value="<?= $aluno->getId() ?>"><?= $aluno->getName() ?></option>
                            <?php endforeach ?>
                        </select>
                        </div>
                      </div>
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

$('#toggleSemPag').on('click', function () {
  $('#SemPagContainer').slideToggle(200);

  // Troca o ícone de seta
  const icon = $('#toggleIcon');
  icon.text(icon.text() === '▼' ? '▲' : '▼');
});


$('#togglePagVendas').on('click', function () {
  $('#PagVendasContainer').slideToggle(200);

  // Troca o ícone de seta
  const icon = $('#toggleIcon');
  icon.text(icon.text() === '▼' ? '▲' : '▼');
});

$('#togglePagAnterior').on('click', function () {
  $('#PagAnteriorContainer').slideToggle(200);

  // Troca o ícone de seta
  const icon = $('#toggleIcon');
  icon.text(icon.text() === '▼' ? '▲' : '▼');
});

$('#togglePagPendentes').on('click', function () {
  $('#PagPendentesContainer').slideToggle(200);

  // Troca o ícone de seta
  const icon = $('#toggleIcon');
  icon.text(icon.text() === '▼' ? '▲' : '▼');
});

$('#togglePagAtual').on('click', function () {
  $('#PagAtualContainer').slideToggle(200);

  // Troca o ícone de seta
  const icon = $('#toggleIcon');
  icon.text(icon.text() === '▼' ? '▲' : '▼');
});

$('#toggleGraficos').on('click', function () {
  $('#graficosContainer').slideToggle(200);

  // Troca o ícone de seta
  const icon = $('#toggleIcon');
  icon.text(icon.text() === '▼' ? '▲' : '▼');
});

$('#toggleFaturamento').on('click', function () {
  $('#FaturamentoContainer').slideToggle(200);

  // Troca o ícone de seta
  const icon = $('#toggleIcon');
  icon.text(icon.text() === '▼' ? '▲' : '▼');
});

  document.getElementById("criteria").addEventListener("input", function() {
            var busca = this.value.toLowerCase();
            var tabela = document.getElementById("exibir10Lead");
            var linhas = tabela.getElementsByTagName("tr");

            for (var i = 0; i < linhas.length; i++) {
                var linha = linhas[i];
                var colunas = linha.getElementsByTagName("td");
                var colunasTitu = linha.getElementsByTagName("th");
                var linhaVisivel = false;

                if (colunasTitu.length > 0) {
                    linhaVisivel = true;
                } else {

                    for (var j = 0; j < colunas.length; j++) {
                        var coluna = colunas[j];

                        if (coluna.innerText.toLowerCase().indexOf(busca) > -1) {
                            linhaVisivel = true;
                            break;
                        }
                    }
                }
                linha.style.display = linhaVisivel ? "" : "none";
            }
        });

        document.getElementById("criteria1").addEventListener("input", function() {
            var busca = this.value.toLowerCase();
            var tabela = document.getElementById("exibir10Lead1");
            var linhas = tabela.getElementsByTagName("tr");

            for (var i = 0; i < linhas.length; i++) {
                var linha = linhas[i];
                var colunas = linha.getElementsByTagName("td");
                var colunasTitu = linha.getElementsByTagName("th");
                var linhaVisivel = false;

                if (colunasTitu.length > 0) {
                    linhaVisivel = true;
                } else {

                    for (var j = 0; j < colunas.length; j++) {
                        var coluna = colunas[j];

                        if (coluna.innerText.toLowerCase().indexOf(busca) > -1) {
                            linhaVisivel = true;
                            break;
                        }
                    }
                }
                linha.style.display = linhaVisivel ? "" : "none";
            }
        });

        document.getElementById("criteria2").addEventListener("input", function() {
            var busca = this.value.toLowerCase();
            var tabela = document.getElementById("exibir10Lead2");
            var linhas = tabela.getElementsByTagName("tr");

            for (var i = 0; i < linhas.length; i++) {
                var linha = linhas[i];
                var colunas = linha.getElementsByTagName("td");
                var colunasTitu = linha.getElementsByTagName("th");
                var linhaVisivel = false;

                if (colunasTitu.length > 0) {
                    linhaVisivel = true;
                } else {

                    for (var j = 0; j < colunas.length; j++) {
                        var coluna = colunas[j];

                        if (coluna.innerText.toLowerCase().indexOf(busca) > -1) {
                            linhaVisivel = true;
                            break;
                        }
                    }
                }
                linha.style.display = linhaVisivel ? "" : "none";
            }
        });

        document.getElementById("criteria3").addEventListener("input", function() {
            var busca = this.value.toLowerCase();
            var tabela = document.getElementById("exibir10Lead3");
            var linhas = tabela.getElementsByTagName("tr");

            for (var i = 0; i < linhas.length; i++) {
                var linha = linhas[i];
                var colunas = linha.getElementsByTagName("td");
                var colunasTitu = linha.getElementsByTagName("th");
                var linhaVisivel = false;

                if (colunasTitu.length > 0) {
                    linhaVisivel = true;
                } else {

                    for (var j = 0; j < colunas.length; j++) {
                        var coluna = colunas[j];

                        if (coluna.innerText.toLowerCase().indexOf(busca) > -1) {
                            linhaVisivel = true;
                            break;
                        }
                    }
                }
                linha.style.display = linhaVisivel ? "" : "none";
            }
        });

        document.getElementById("criteria4").addEventListener("input", function() {
            var busca = this.value.toLowerCase();
            var tabela = document.getElementById("exibir10Lead4");
            var linhas = tabela.getElementsByTagName("tr");

            for (var i = 0; i < linhas.length; i++) {
                var linha = linhas[i];
                var colunas = linha.getElementsByTagName("td");
                var colunasTitu = linha.getElementsByTagName("th");
                var linhaVisivel = false;

                if (colunasTitu.length > 0) {
                    linhaVisivel = true;
                } else {

                    for (var j = 0; j < colunas.length; j++) {
                        var coluna = colunas[j];

                        if (coluna.innerText.toLowerCase().indexOf(busca) > -1) {
                            linhaVisivel = true;
                            break;
                        }
                    }
                }
                linha.style.display = linhaVisivel ? "" : "none";
            }
        });


 let pagamentoId = null;

  function registrarPagamento() {
    $('#myModalAlt').modal('show');
  }

  $('#btnSalvaPagamento').on('click', function () {
       const tipo = $('#tipo_pagamento').val();
      const forma = $('#forma_pagamento').val();
      const select = document.getElementById('alunoSelect');
    
    const alunoIds = Array.from(select.selectedOptions).map(option => option.value);
    console.log(alunoIds);
    
    if (alunoIds.length == 0) {
        swal("Atenção", "Você precisa selecionar um aluno.", "warning");
        return;
    }
   
      if (!tipo) {
        notify("Você precisa selecionar um tipo de pagamento.");
        return;
      }
      if (!forma) {
        notify("Você precisa selecionar uma forma de pagamento.");
        return;
      }

      $("#loadCompleto").show();

      $.ajax({
        url: baseUrl + "Admin/Main/registrarPagamento",
        type: "POST",
        dataType: "json",
        data: {
          aluno: alunoIds,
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


const pagamentosPorDia = <?= json_encode($pagamentosDia) ?>;

const labels = Object.keys(pagamentosPorDia); // Datas
const dados = Object.values(pagamentosPorDia); // Quantidades

const ctx = document.getElementById('graficoPagamentosDia').getContext('2d');
    new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
        label: 'Pagamentos por Dia',
        data: dados,
        backgroundColor: 'rgba(247, 91, 85, 0.7)',
        borderColor: 'rgb(255, 255, 255)',
        borderWidth: 1
        }]
    },
    options: {
        plugins: {
        legend: {
            display: true,
            position: 'top',
            labels: {
            color: '#fff'
            }
        }
        },
        scales: {
        x: {
            ticks: {
            color: '#fff' 
            },
            title: {
            display: true,
            color: '#fff',
            text: 'Data'
            },
            grid: {
            color: '#767676'
            },
        },
        y: {
            beginAtZero: true,
            ticks: {
            color: '#fff', 
            precision: 0
            },
            title: {
            display: true,
            color: '#fff',
            text: 'Pagamentos'
            },
            grid: {
            color: '#767676'
            },
        }
        }
    }
});

const labelsSemana = <?= json_encode(array_keys($pagamentosSemana)) ?>;
const dadosSemana = <?= json_encode(array_values($pagamentosSemana)) ?>;

const ctxSemana = document.getElementById('graficoPagamentosSemana').getContext('2d');
new Chart(ctxSemana, {
  type: 'bar',
  data: {
    labels: labelsSemana,
    datasets: [{
      label: 'Pagamentos por Semana',
      data: dadosSemana,
      backgroundColor: 'rgba(202, 26, 26, 0.7)',
      borderColor: 'rgb(255, 255, 255)',
      borderWidth: 1
    }]
  },
  options: {
    plugins: {
      legend: {
        labels: {
          color: '#fff'
        }
      }
    },
    scales: {
      x: {
        title: {
          display: true,
          text: 'Semana',
          color: '#fff'
        },
        grid: {
          color: '#767676'
        },
        ticks: {
          color: '#fff'
        }
      },
      y: {
        title: {
          display: true,
          text: 'Pagamentos',
          color: '#fff'
        },
        grid: {
          color: '#767676'
        },
        beginAtZero: true,
        ticks: {
          color: '#fff',
          precision: 0
        }
      }
    }
  }
});

const labelsMes = <?= json_encode(array_keys($pagamentosMes)) ?>;
const dadosMes = <?= json_encode(array_values($pagamentosMes)) ?>;

const ctxMes = document.getElementById('graficoPagamentosMes').getContext('2d');
new Chart(ctxMes, {
  type: 'bar',
  data: {
    labels: labelsMes,
    datasets: [{
      label: 'Pagamentos por Mês',
      data: dadosMes,
      backgroundColor: 'rgba(116, 7, 7, 0.7)',
      borderColor: 'rgb(255, 255, 255)',
      borderWidth: 1
    }]
  },
  options: {
    plugins: {
      legend: {
        labels: {
          color: '#fff'
        }
      }
    },
    scales: {
      x: {
        title: {
          display: true,
          text: 'Mês',
          color: '#fff'
        },
        grid: {
          color: '#767676'
        },
        ticks: {
          color: '#fff'
        }
      },
      y: {
        beginAtZero: true,
        title: {
          display: true,
          text: 'Pagamentos',
          color: '#fff'
        },
        grid: {
          color: '#767676' 
        },
        ticks: {
          color: '#fff',
          precision: 0
        }
      }
    }
  }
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