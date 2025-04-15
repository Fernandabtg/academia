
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
        <div class="login-content" style="margin-top: 0% !important; background-color: #F8F7F7;">
            <form class="lc-block toggled" action="<?=$baseUrl?>cirurgico/esqueci-senha-email" method="POST" id="l-login">

                <div class="logo-login topo">
                    <a href="<?= base_url() ?>backoffice" >
                        <img style="width: 100%;" src="<?= base_url() . GTS_CONFIG_ENV['logo_portal_medico'] ?>"> 
                    </a>
                </div>

                <?php if (isset($message) && $message["message"] !== null): ?>
                    <div class="alert alert-warning animated zoomInDown error-login" role="alert" style="background-color: <?=GTS_CONFIG_ENV['secondary_color']?>;"><?=$message['message']?></div>
                <?php endif ?>

                <div class="lcb-form" style="border-radius: 20px;">              
                    <p class="titulo mt-0" style="text-transform: initial;">Redefinir senha</p>
                    
                    <p class='textCinza text-left m-b-20' style="font-size: 16px; line-height: 1.5; margin-bottom: 0.5rem;">Informe seu e-mail:</p>
                    <div class="wrap-input100 validate-input m-b-16" data-validate="Please enter username">
                        <input class="input100" type="email" name="email" required placeholder="email@email.com">
                        <span class="focus-input100"></span>
                    </div>

                    
                    <div class="container-login100-form-btn" style="margin-top: 35px;">
                        <button class="login100-form-btn" style="background-color: <?= GTS_CONFIG_ENV['primary_color']?>;">
                            Enviar
                        </button>
                    </div>               
                </div>
                <div class="logo-login base">
                    <img style="width:40%" src="<?= base_url() . GTS_CONFIG_ENV['logo_cinza'] ?>"> 
                </div>
            </form>           
        </div>
       
<!--        <div class="page-loader">-->
<!--            <div class="preloader pls-purple">-->
<!--                <svg class="pl-circular" viewBox="25 25 50 50">-->
<!--                    <circle class="plc-path" cx="50" cy="50" r="20" />-->
<!--                </svg>-->
<!--                <p>Por favor aguarde...</p>-->
<!--            </div>-->
<!--        </div>-->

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
<style>
    .cd-nav-trigger {
        display: none;
    }
    .lcb-form {
        padding: 25px 40px 40px !important;
    }
    @media(max-width: 664px) {
        .lcb-form {
            padding: 15px 25px !important;
        }
        .input100 {
            font-weight: bold;
        }
    }

    h1 {
        letter-spacing: -1px;
        font-weight: 100;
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
    .txtCinza {
        font-size: 15px;
        color: #666D7F;
    }

    .login100-form-btn:hover {
        background-color: #FFFFFF!important;
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color']?>;
        color: <?= GTS_CONFIG_ENV['primary_color']?>;
    }
    .titulo {
        text-transform: initial;
        text-align: left;
        color: black;
        font-size: 28px;
    }
    .input100 {
        color: <?= GTS_CONFIG_ENV['primary_color']?>;
    }
    .input100:hover {
        background-color: #fff;
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color']?>;
    }
    .txtCinza {
        font-size: 15px;
        color: #666D7F;
    }
</style>
