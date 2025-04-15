<?php $this->load->view('header-mobile'); ?>

<div class="card">
  <div class="card-header">
     <h2 class="titulo-user"> Adicionar Medidas</h2>
  
  </div>

  <div class="card-body card-padding">
    <form role="form" action="<?= $baseUrl ?>adm/salvar-medidas/<?= isset($object) ? $object->getId() : '' ?>" method="POST" enctype="multipart/form-data">
      <div class="section-1">
        <div class="col-md-4">
          <h4 style="margin-left: 50px;color: #fff;">Definições</h4>
          <p style="margin-left: 50px;color: #fff;">Preencha o treino para o aluno.</p>
        </div>
        <div class="col-md-7" style="margin-left: 7%;">
          <div class="col-md-12">
            <div class="form-group fg-line">
              <label for="name">Nome</label>
              <?php if (isset($object)) : ?>
                <input type="text" class="form-control input-sm" required id="name" <?= getRetryInput('name') ?> name="name" value="<?= $object->getName() ?>" readonly>
              <?php else : ?>
                <select class="form-control input-sm selectpicker descRequired doclimpa" id="alunos" title="Selecione" data-live-search="true" name="alunos">
                  <?php foreach ($alunos as $value) : ?>
                      <option value="<?= $value->getId() ?>"><?= $value->getName() ?></option>
                  <?php endforeach ?>
                </select>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <div class="section">
        <div class="col-md-12" style="border-bottom: 1px solid #fff;">
          <div class="col-md-4">
            <div class="form-group fg-line">
              <label for="name">Peso (kg)</label>
              <input type="text" class="form-control input-sm" required id="peso" <?= getRetryInput('peso') ?> name="peso">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group fg-line">
              <label for="name">Altura (cm)</label>
              <input type="text" class="form-control input-sm" required id="altura" <?= getRetryInput('altura') ?> name="altura">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group fg-line">
              <label for="name">IMC</label>
              <input type="text" class="form-control input-sm" required id="imc" <?= getRetryInput('imc') ?> name="imc" readonly>
            </div>
          </div>
        </div>
        <div class="col-md-12" style="margin-top: 15px;">
          <div class="col-md-3">
            <div class="form-group fg-line">
              <label for="name">Abdômen (cm)</label>
              <input type="text" class="form-control input-sm" required id="abdomen" <?= getRetryInput('abdomen') ?> name="abdomen">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group fg-line">
              <label for="name">Cintura (cm)</label>
              <input type="text" class="form-control input-sm" required id="cintura" <?= getRetryInput('cintura') ?> name="cintura">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group fg-line">
              <label for="name">Quadril (cm)</label>
              <input type="text" class="form-control input-sm" required id="quadril" <?= getRetryInput('quadril') ?> name="quadril">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group fg-line">
              <label for="name">Peito (cm)</label>
              <input type="text" class="form-control input-sm" required id="peito" <?= getRetryInput('peito') ?> name="peito">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group fg-line">
              <label for="name">Coxa (cm)</label>
              <input type="text" class="form-control input-sm" required id="coxa" <?= getRetryInput('coxa') ?> name="coxa">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group fg-line">
              <label for="name">Panturrilha (cm)</label>
              <input type="text" class="form-control input-sm" required id="panturrilha" <?= getRetryInput('panturrilha') ?> name="panturrilha">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group fg-line">
              <label for="name">Biceps (cm)</label>
              <input type="text" class="form-control input-sm somenteNumeros" required id="biceps" <?= getRetryInput('biceps') ?> name="biceps">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group fg-line">
              <label for="name">Antebraço (cm)</label>
              <input type="text" class="form-control input-sm" required id="antebraco" <?= getRetryInput('antebraco') ?> name="antebraco">
            </div>
          </div>
        </div>

      <div class="div-btns">
        <a href="<?= $baseUrl ?>adm/aluno/visualizar/<?= isset($object) ? $object->getId() : '' ?>" class="btn m-t-10 m-l-10 btnAdd">Voltar</a>
        <button type="submit" class="btn btn-sync m-t-10">Finalizar</button>
      </div>
    </form>
  </div>
</div>

<script>    

  $('#altura').on('change', function() {
    var peso = $('#peso').val();
    var altura = $('#altura').val();
    var alturaMetros = altura / 100;
    let msg;

    if (alturaMetros <= 0) {
        return "Altura inválida!";
    }

    var imc = peso / (alturaMetros * alturaMetros);
    console.log(imc);

    imcFormat = imc.toFixed(2);
    console.log(imcFormat);

    if (imcFormat < 18.5) {
      msg = imcFormat + " - Classificação: Abaixo do peso";
    } else if (imcFormat >= 18.5 && imcFormat < 24.9) {
       msg = imcFormat + " - Classificação: Peso normal";
    } else if (imcFormat >= 25 && imcFormat < 29.9) {
       msg = imcFormat + " - Classificação: Sobrepeso";
    } else {
      msg = imcFormat + " - Classificação: Obesidade";
    }
    console.log(msg);
    $('#imc').val(msg);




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
 .btnAluno {
        background-color: #000;
        color: #fff;
        padding: 15px 30px;
        border-radius: 10px;
        font-size: 18px;
        margin: 10px;
        width: 100%;
    }
  small {
    font-size: 16px !important;
  }
  .div-exerc {
    border-top: 1px solid #fff;
    padding-top: 10px;
  }
  .div-prin {
    border: 1px solid #fff;
    padding-top: 20px;
    border-radius: 10px;
    margin-top: 20px;
  }
  .bootstrap-select>.btn-default {
    width: 90%;
  }

  .sidebar {
    background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    top: 0px;
    height: 100%;
  }

  .add-exerc {
    color: #fff;
    font-size: 20px;
    border: 1px solid;
    border-radius: 30px;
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
</style>