
<!DOCTYPE html>
    <!--[if IE 9 ]><html class="ie9"><![endif]-->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?=CLIENT_NAME?> Admin</title>

        <!-- Vendor CSS -->
        <link href="<?=$baseUrl?>assets/vendor/bower_components/animate.css/animate.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/vendor/bower_components/material-design-iconic-font/dist/css/material-design-iconic-font.min.css" rel="stylesheet">

        <!-- CSS -->
        <link href="<?=$baseUrl?>assets/css/admin/app_1.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/css/admin/app_2.min.css" rel="stylesheet">


        <link rel="apple-touch-icon" sizes="48x48" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="apple-touch-icon" sizes="70x70" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="apple-touch-icon" sizes="72x72" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="apple-touch-icon" sizes="144x144" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="apple-touch-icon" sizes="150x150" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="icon" type="image/png" sizes="192x192"  href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="icon" type="image/png" sizes="36x36" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="icon" type="image/png" sizes="96x96" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <meta name="theme-color" content="#ffffff">
        
    </head>

    <body>
        <div class="login-content" style="margin-top: 0%!important;background-color: #F8F7F7;">
            <form class="lc-block toggled" action="<?=$baseUrl?>cirurgico/senha-gerada/<?=$token?>" method="POST" id="l-login">
                
                <div class="logo-login topo">
                    <a href="<?= base_url() . "cirurgico" ?>" style="display: flex; justify-content: center;" >
                        <img style="width:100%" src="<?= base_url() . GTS_CONFIG_ENV['logo_portal_medico'] ?>">
                    </a> 
                </div>
                <?php if (isset($message) && $message["message"] !== null): ?>
                    <div class="alert alert-warning animated zoomInDown error-login" role="alert" style="background-color: <?=GTS_CONFIG_ENV['secondary_color']?>;"><?=$message['message']?></div>
                <?php endif ?>

                <div class="lcb-form" style="border-radius: 20px;">
                    <p class="textCinza">Digite sua nova senha e confirme</p>
                    
                    <div class="input-group">
                        <span class="input-group-addon"><i class="zmdi zmdi-lock-open"></i></span>
                        <div class="fg-line">
                            <input type="password" id="senha" name="senha" class="form-control input-sm validaSenha"  style="padding: 5%; font-family: inherit!important; font-size: 13px;"required placeholder="Senha">
                            <i id="olharSenha" class="zmdi zmdi-eye eye"></i>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="zmdi zmdi-lock-open"></i></span>
                        <div class="fg-line">
                            <input type="password" id="senhaConf" name="senhaConf" class="form-control input-sm validaSenha" style="margin-top: 5%;padding: 5%; font-family: inherit!important; font-size: 13px;" required placeholder="Confirmação de Senha">
                        </div>
                    </div>
                    <div class="form-group fg-line" style="display: inline-grid;">
                        <span class="error" id="errorSenhaPequena" style="color: red; display: none;"></span>
                        <span class="error" id="errorSenhaMaiuscula" style="color: red; display: none;"></span>
                        <span class="error" id="errorSenhaMinuscula" style="color: red; display: none;"></span>
                        <span class="error" id="errorSenhaNumero" style="color: red; display: none;"></span>
                        <span class="error" id="errorSenhaEspecial" style="color: red; display: none;"></span>
                        <span class="error" id="errorSenhaDiferentes" style="color: red; display: none;"></span>
                    </div>

                    <div class="container-login100-form-btn" style="margin-top: 10px;">
                        <button class="login100-form-btn" style="background-color: <?= GTS_CONFIG_ENV['primary_color']?>;">
                            Salvar
                        </button>
                    </div>        
                </div>

                <div class="logo-login base">
                    <img style="width:40%" src="<?= base_url() . GTS_CONFIG_ENV['logo_cinza'] ?>"> 
                </div>
            </form>
           
        </div>


        <div class="page-loader">
            <div class="preloader pls-purple">
                <svg class="pl-circular" viewBox="25 25 50 50">
                    <circle class="plc-path" cx="50" cy="50" r="20" />
                </svg>

                <p>Por favor aguarde...</p>
            </div>
        </div>
        <!-- Javascript Libraries -->
        <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

        <script src="<?=$baseUrl?>assets/vendor/bower_components/Waves/dist/waves.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery-validation/dist/jquery.validate.min.js"></script>

        <!-- Placeholder for IE9 -->
        <!--[if IE 9 ]>
            <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery-placeholder/jquery.placeholder.min.js"></script>
        <![endif]-->

        <script src="<?=$baseUrl?>assets/js/admin/app.min.js"></script>
    </body>
</html>

<script>

    $('#olharSenha').on('click', function() {
        console.log('clicou');
        if ($('#senha').attr('type') == 'password') {
        $('#senha').attr('type', 'text');
        $('#senhaConf').attr('type', 'text');
        $('#olharSenha').removeClass('zmdi-eye');
        $('#olharSenha').addClass('zmdi-eye-off');
        } else {
        $('#senha').attr('type', 'password');
        $('#senhaConf').attr('type', 'password');
        $('#olharSenha').removeClass('zmdi-eye-off');
        $('#olharSenha').addClass('zmdi-eye');
        }
    });

    $('.validaSenha').on('keyup change paste', function() {
    const senha = $('input[name="senha"]').val();
    console.log(validaSenha(senha));
    if (validaSenha(senha)) {
        $("#errorSenhaPequena").show();
        $("#errorSenhaMaiuscula").show();
        $("#errorSenhaMinuscula").show();
        $("#errorSenhaNumero").show();
        $("#errorSenhaEspecial").show();
        $("#errorSenhaDiferentes").show();
        $("#salvarSenha").attr('disabled', true);
    }else{
        $("#salvarSenha").attr('disabled', false);
    }
       
  });

</script>

<style> 
    .cd-nav-trigger {
        display: none;
    }
    .eye {
        position: absolute;
        cursor: pointer;
    }

    .error {
        float: center !important;
        background-color:transparent!important; 
        position: relative !important;
        width: 100% !important;
    }

    .form-control{
        font-family: inherit !important;
    }
   
    @media(max-width: 664px) {
        .lcb-form {
            padding: 25px 35px !important;
        }
        .input100 {
            font-weight: bold;
        }
    }

    body, p {
        font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>' !important;
    }
    .topo {
        margin-top: 20px;
        margin-bottom: 20px;
    }
    .base {
        margin-top: 90px;
    }
    .logo-login {
        justify-content: space-around;
        display: flex;
    }

    .login100-form-btn:hover {
        background-color: #FFFFFF!important;
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color']?>;
        color: <?= GTS_CONFIG_ENV['primary_color']?>;
    }

    .input100 {
        color: <?= GTS_CONFIG_ENV['primary_color']?>;
    }

    .textCinza {
        font-size: 18px;
        color: #666D7F;
        text-align: left;
    }
    input.form-control {
        border-color: #666D7F !important;
    }
</style>