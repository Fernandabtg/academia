<?php $this->load->view('header-mobile'); ?>
<?php $alunos = $this->doctrine->em->getRepository('Entities\Alunos')->findBy(['status' => \Entities\Base::ACTIVED]); ?>

<div class="card">
    <div class="card-header">
        <h2 class="titulo-user">Cadastro de <?= $this->module->getName() ?></h2>
    </div>

    <div class="card-padding">
        <form role="form" action="<?= $this->module->getUrl() . "/add" ?>" method="POST" enctype="multipart/form-data">
            <div class="section-1">
                <div class="col-md-4">
                    <h4 style="margin-left: 50px;">Dados pessoais</h4>
                    <p style="margin-left: 50px;">Preencha as informações pessoais necessárias para o cadastro do usuário.</p>
                </div>
                <div class="col-md-7" style="margin-left: 7%;">
                    <div class="col-md-12">
                        <div class="form-group fg-line">
                            <label for="name">Nome</label>
                            <input type="text" class="form-control input-sm" required id="name" <?= getRetryInput('name') ?> name="name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group fg-line">
                            <label for="email">CPF </label>
                            <input type="cpf" class="form-control input-sm" id="cpf" <?= getRetryInput('cpf') ?> name="cpf">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group fg-line">
                            <label for="bio">Data de Nascimento</label>
                            <input type="dtNascimento" class="form-control input-sm data_nascimento dataAjustada somenteNumeros" required id="dtNascimento" <?= getRetryInput('dtNascimento') ?> name="dtNascimento">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group fg-line">
                        <label for="bio">Whatsapp</label>
                        <input type="telefone" class="form-control input-sm somenteNumeros telefone" id="telefone" <?= getRetryInput('telefone') ?> name="telefone">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group fg-line">
                            <label for="bio">Indicado por alguém?</label>
                            <select class="form-control input-sm selectpicker descRequired doclimpa" id="indicacao" title="Selecione" data-live-search="true" name="indicacao">
                                <?php foreach ($alunos as $value) : ?>
                                    <option value="<?= $value->getId() ?>"><?= $value->getName() ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group fg-line">
                            <label for="bio">Dia de Vencimento</label>
                            <select class="form-control input-sm selectpicker descRequired doclimpa" id="diaVencimento" title="Selecione" name="diaVencimento">
                                <option value="1">1</option>
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="15">15</option>
                                <option value="20">20</option>
                                <option value="25">25</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group fg-line">
                            <div class="checkbox">
                                <label style="color: #211f1f !important;">
                                    <input type="checkbox" id="check_pagamento" name="pagamento">
                                    <i class="input-helper"></i>
                                    <label for="exampleInputPassword1">Primeiro Pagamento</label>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="div-pagamento" style="display: none;">
                        <div class="col-md-6">
                            <div class="form-group fg-line">
                                <label for="email">Tipo de Pagamento </label>
                                <select class="form-control input-sm selectpicker descRequired doclimpa" id="tipo_pagamento" title="Selecione" name="tipo_pagamento">
                                  <option value="Integral">Integral</option>
                                  <option value="Promoção Casal">Promoção Casal</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group fg-line">
                                <label for="email">Forma de pagamento </label>
                                    <select class="form-control input-sm selectpicker descRequired doclimpa" id="forma_pagamento" title="Selecione" name="forma_pagamento">
                                        <option value="Cartão">Cartão</option>
                                        <option value="Espécie">Espécie</option>
                                        <option value="Pix">Pix</option>
                                    </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="div-btns">
                <a href="<?= $this->module->getUrl() ?>" class="btn btn-default m-t-10 m-l-10 btnAdd">Voltar</a>
                <button type="submit" class="btn btn-sync m-t-10">Cadastrar</button>
            </div>
        </form>
    </div>
</div>

<script>
      $(document).ready(function() {
        $('#check_pagamento').on('change', function() {
            if ($(this).is(':checked')) {
                $('.div-pagamento').show();
            } else {
                $('.div-pagamento').hide();
            }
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

        // 🔥 Data mínima = hoje - 5 anos
        const minDate = new Date();
        minDate.setFullYear(today.getFullYear() - 5);

        return (
            date.getFullYear() === year &&
            date.getMonth() === month - 1 &&
            date.getDate() === day &&
            date <= today &&
            date <= minDate && // ✅ Data tem que ser no mínimo há 5 anos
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



  // Intercepta o envio do formulário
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
    section, .card {
         background: linear-gradient(278deg, #1f2229, #1f2229);
    }
    #header,
    footer {
        display: none;
    }
    .sidebar {
        background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
        top: 0px;
        height: 100%;
    }
    #main {
        padding: 20px 0 !important;
    }
    .dropdown-toggle {
        width: 90% !important;
    }
    .titulo-user {
        font-size: 29px !important;
        font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
        margin-bottom: 8px !important;
        color: #fff;
    }
    h4, p {
        color: #fff;
    }
    small {
        font-size: 16px !important;
    }
    .toggle-switch[data-ts-color=green] input:not(:disabled):checked+.ts-helper:before {
        background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }
    .toggle-switch[data-ts-color=green] input:not(:disabled):checked+.ts-helper {
        background: #ffc1c1;
    }
    
    .toggle-switch:not([data-ts-color]) input:not(:disabled):checked + .ts-helper {
        background-color: #fe9797;
    }

    .card {
        border-left: 1px solid #E4E7EC;
        box-shadow: none !important;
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
    .toggle-switch:not([data-ts-color]) input:not(:disabled):checked + .ts-helper:before {
        background-color: <?= GTS_CONFIG_ENV['primary_color']?>;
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