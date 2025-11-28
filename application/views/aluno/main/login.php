<!DOCTYPE html>
    <!--[if IE 9 ]><html class="ie9"><![endif]-->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?=CLIENT_NAME?></title>
      
        <!-- Vendor CSS -->
        <link href="<?=$baseUrl?>assets/vendor/bower_components/animate.css/animate.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/vendor/bower_components/material-design-iconic-font/dist/css/material-design-iconic-font.min.css" rel="stylesheet">
      
        <!-- CSS -->
        <link href="<?=$baseUrl?>assets/css/admin/app_1.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/css/admin/app_2.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/jquery-growl/1.3.6/jquery.growl.min.css" rel="stylesheet" />
       
        <link rel="apple-touch-icon" sizes="48x48" href="<?=$baseUrl.GTS_CONFIG_ENV['favicon']?>">
        <link rel="apple-touch-icon" sizes="70x70" href="<?=$baseUrl.GTS_CONFIG_ENV['favicon']?>">
        <link rel="apple-touch-icon" sizes="72x72" href="<?=$baseUrl.GTS_CONFIG_ENV['favicon']?>">
        <link rel="apple-touch-icon" sizes="144x144" href="<?=$baseUrl.GTS_CONFIG_ENV['favicon']?>">
        <link rel="apple-touch-icon" sizes="150x150" href="<?=$baseUrl.GTS_CONFIG_ENV['favicon']?>">
        <link rel="icon" type="image/png" sizes="192x192"  href="<?=$baseUrl.GTS_CONFIG_ENV['favicon']?>">
        <link rel="icon" type="image/png" sizes="36x36" href="<?=$baseUrl.GTS_CONFIG_ENV['favicon']?>">
        <link rel="icon" type="image/png" sizes="96x96" href="<?=$baseUrl.GTS_CONFIG_ENV['favicon']?>">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="<?=$baseUrl.GTS_CONFIG_ENV['favicon']?>">
        <meta name="theme-color" content="#ffffff">
       
    </head>

    <body style="display: flex; align-items: center; justify-content: center; background: <?= GTS_CONFIG_ENV["primary_color"] ?>;">

    <section>

        <div class="login-content" style="margin-top: 0%; background-color: <?= GTS_CONFIG_ENV["primary_color"] ?>;min-height: 75%; margin-bottom:30px">

            <div class="div-banner">
                <a href="<?= base_url() ?>">
                    <img class="banner-login" src="">
                </a>
            </div>

            <div class="clearfix" style="margin-left: 25px; margin-right: 25px;"></div>
            <div class="form-login">
                <div class="logo-login topo">
                    <a href="<?= base_url() ?>" style="display: flex; justify-content: center;">
                        <img style="width:70%" src="<?= base_url() . GTS_CONFIG_ENV['logo_img'] ?>">
                    </a>
                </div>

                <div class="container">
                    <?php if (isset($message) && $message["message"] !== null) : ?>
                        <div class="alert alert-warning animated zoomInDown error-login" style="background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;" role="alert"><?= $message["message"] ?></div>
                    <?php endif ?>

                    <?php if (isset($mensagem) && $mensagem != null) : ?>
                        <div class="alert alert-warning animated zoomInDown error-login" style="background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;" role="alert"><?= $mensagem ?></div>
                    <?php endif ?>
                </div>

                <form class="wrap-login100" action="<?= $baseUrl ?>aluno/login" method="POST" id="l-login">


                    <div class="login100-form validate-form" style="padding: 15px 40px;">
                        <h3 style="color: #edece9;font-weight: 600;text-align: center;font-family: sans-serif;"> Acessar meu treino </h3>
                        <h4 style="color: #9b9b9b; text-align: center;margin-bottom: 23px;"> Entre com os seus dados para continuar</h4>

                        <div style="margin-bottom: 15px;">
                            <label style="color: #fff;">
                                <input type="radio" name="tipo_contato" value="cpf" checked>
                                CPF
                            </label>

                            <label style="margin-left: 20px;color: #fff;">
                                <input type="radio" name="tipo_contato" value="whatsapp">
                                WhatsApp
                            </label>
                        </div>

                        <div id="campo-cpf" class="wrap-input100 validate-input m-b-16">
                            <input class="input100 cpf" id="cpf" type="cpf" name="cpf" placeholder="CPF">
                            <span class="focus-input100"></span>
                        </div>
                        <div id="campo-telefone" class="wrap-input100 validate-input m-b-16" style="display: none;">
                            <input class="input100 telefone somenteNumeros" id="telefone" type="telefone" name="telefone" placeholder="Whatsapp">
                            <span class="focus-input100"></span>
                        </div>
                        <div class="wrap-input100 validate-input m-b-16">
                            <input class="input100 data_nascimento validaData" type="dtNascimento" id="dtNascimento" name="dtNascimento" required placeholder="Data de Nascimento">
                            <span class="focus-input100"></span>
                        </div>


                        <div class="container-login100-form-btn">
                            <button class="login100-form-btn" id="submitForm" style="background: linear-gradient(80deg, <?= GTS_CONFIG_ENV['secondary_color'] ?>, #f3584b);transition: transform 0.2s, box-shadow 0.2s;font-size: 20px;font-weight: bold;">
                            <i class="fa-solid fa-share"></i>
                                Acessar
                            </button>
                        </div>                        
                    </div>
                </form>
            </div>
        </div>
    </section>
  
  
<!-- Javascript Libraries -->
<script src="<?= $baseUrl ?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
<script src="<?= $baseUrl ?>assets/vendor/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

<script src="<?= $baseUrl ?>assets/vendor/bower_components/Waves/dist/waves.min.js"></script>
<script src="<?= $baseUrl ?>assets/vendor/bower_components/jquery-validation/dist/jquery.validate.min.js"></script>

<script src="<?= $baseUrl ?>assets/js/admin/app.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-bootgrid/1.3.1/jquery.bootgrid.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-notify/0.2.0/js/bootstrap-notify.min.js"></script>
<!-- Placeholder for IE9 --> <script src="<?=$baseUrl?>assets/vendor/bootstrap-growl/bootstrap-growl.min.js"></script>
<!--[if IE 9 ]>
    <script src="<?= $baseUrl ?>assets/vendor/bower_components/jquery-placeholder/jquery.placeholder.min.js"></script>
<![endif]-->



    </body>
</html>
<script>
     $(".telefone").mask("(99)99999-9999");

    $('input[name="tipo_contato"]').on('change', function () {
        let tipo = $(this).val();

        if (tipo === 'cpf') {
            $('#campo-cpf').show();
            $('#campo-telefone').hide();
            $('#telefone').val(''); // limpa telefone
        } else {
            $('#campo-cpf').hide();
            $('#campo-telefone').show();
            $('#cpf').val(''); // limpa cpf
        }
    });

    $('#submitForm').on('click', function (e) {
        let tipo = $('input[name="tipo_contato"]:checked').val();
        let cpf = $('#cpf').val();
        let telefone = $('#telefone').val();
        let dataNascimento = $('#dtNascimento').val();

        // validar CPF
        if (tipo === 'cpf') {
            if (cpf === '') {
                notify("Por favor, preencha o CPF.");
                e.preventDefault();
                return;
            }

            if (dataNascimento === '') {
                notify("Por favor, preencha a data de nascimento.");
                e.preventDefault();
                return;
            }
        }

        if (tipo === 'whatsapp') {
            if (telefone === '') {
                notify("Por favor, preencha o WhatsApp.");
                e.preventDefault();
                return;
            }

            if (dataNascimento === '') {
                notify("Por favor, preencha a data de nascimento.");
                e.preventDefault();
                return;
            }
        }
    });

</script>
<style>
h1 {
    letter-spacing: -1px;
    font-weight: 100;
}

body {
    font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';
}

.topo {
    margin-top: 20px;
    margin-bottom: 30px;
}

.base {
    margin-top: 100px;
}

.banner-login {
    width: 75%;
    border-radius: 15px;
}

.div-cad {
    display: inline-flex;
    width: 100%;
    padding: 13px 5px;
}

#bottom-login {
    width: 100%;
    display: flex;
    justify-content: space-between;
}

.logo-login {
    display: flex;
    justify-content: center;
}

.txtCinza {
    font-size: 15px;
    color: #666D7F;
}

header,
footer {
    display: none !important;
}

@media screen and (max-width: 1081px) {
    .wrap-login100 {
        margin-left: 3%;
        margin-right: 3%;
        width: 94% !important;
    }

    .div-banner {
        width: 50%;
    }

    .div-cad {
        text-align: center;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .link-cad {
        margin-left: 0 !important;
    }
}

@media screen and (max-width: 868px) {

    .form-login {
        width: 100%;
    }

    .div-banner {
        display: none !important;
    }
}

#alert_default {
    color: #fff;
    background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;
}

@media screen and (max-width: 520px) {
    .login-content {
        padding: 0 !important;
    }
    .input100 {
        font-weight: bold;
    }

    .topo {
        margin-bottom: 40px;
    }

    .base {
        margin-top: 50px;
    }

    #alert_default {
        margin-bottom: 50px;
    }
}

@media (max-width:380px) {
    #bottom-login {                
        justify-content: space-around;
        flex-wrap: wrap;
    }
}
@media screen and (max-width: 320px) {
    .wrap-login100 {
        height: 485px !important;
    }

    #bottom-login {
        width: 100%;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
    }

}

.login100-form {
    height: 20em;
}

.login100-form-btn {
    transition: 0.5s;
}

.login100-form-btn:hover {
    background-color: #FFFFFF !important;
    border: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
    color: #1a1c21;
}
.login-content {
    padding: 0 30%;
}
.wrap-login100 {
    width: 100%;
    height: 385px;
    border-radius: 20px !important;
    background: linear-gradient(278deg, #1f2229, #1f2229);
    overflow: hidden;
    transition: initial;
    border: 1px solid #5a5a5a;
}

.input100:hover {
    border: 2px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
}

.input100 {
    color: white
    background:#1a1c21;
}
</style>