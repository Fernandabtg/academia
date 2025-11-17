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

    <body>
        <div class="login-content bgm-black" style="background: <?= GTS_CONFIG_ENV['primary_color'] ?>!important;">
            <form class="lc-block toggled" action="<?=$adminBaseUrl?>login" method="POST" id="l-login">

            <div class="logo-login topo">
                <a href="<?= base_url() . "prestador" ?>">
                    <img style="width: 80%;" src="<?= base_url() . GTS_CONFIG_ENV['logo_img']  ?>"> 
                </a>
            </div>

                <?php if (isset($requestMessage) && $requestMessage["status"] !== null): ?>
                    <div class="alert alert-warning animated zoomInDown error-login" role="alert" style="background-color: <?=GTS_CONFIG_ENV['secondary_color']?>;"><?=$requestMessage['message']?></div>
                <?php endif ?>

                <div class="lcb-form" style="border-radius: 20px;">
                    <p class="text-center" style="font-size:18px;color: #fff;">Informe suas credenciais para entrar no sistema.</p>
                    <div class="input-group m-b-20">
                        <span class="input-group-addon"><i class="zmdi zmdi-email"></i></span>
                        <div class="fg-line">
                            <input type="email" name="email" class="form-control" required placeholder="E-mail">
                        </div>
                    </div>

                    <div class="input-group m-b-20">
                        <span class="input-group-addon"><i class="zmdi zmdi-male"></i></span>
                        <div class="fg-line">
                            <input type="password" id="senha" name="pass" class="form-control" required placeholder="Senha">
                            <i id="olharSenha" class="zmdi zmdi-eye eye"></i>
                        </div>
                    </div>

                    <div class="container-login100-form-btn">
                        <button class="login100-form-btn m-t-20" style="background: linear-gradient(80deg, <?= GTS_CONFIG_ENV['secondary_color'] ?>, #f3584b);">
                            Acessar
                        </button>
                    </div>
                </div>


            </form>
            <!-- Forgot Password -->
            <form class="lc-block" id="l-forget-password" action="<?=$adminBaseUrl?>forget" method="POST">
                <?php if (isset($requestMessage) && $requestMessage["status"] !== null): ?>
                    <div class="alert alert-warning" role="alert" style="background-color: <?=GTS_CONFIG_ENV['secondary_color']?>;"><?=$requestMessage["message"]?></div>
                <?php endif ?>
                <div class="lcb-form">
                    <p class="text-left">Informe seu e-mail para enviarmos as instruções para recuperar a sua senha.</p>

                    <div class="input-group m-b-20">
                        <span class="input-group-addon"><i class="zmdi zmdi-email"></i></span>
                        <div class="fg-line">
                            <input type="text" class="form-control" name="email" required placeholder="E-mail">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login bgm-red btn-float"><i class="zmdi zmdi-check"></i></button>
                </div>

                <div class="lcb-navigation">
                    <a href="" data-ma-action="login-switch" data-ma-block="#l-login"><i class="zmdi zmdi-long-arrow-right"></i><span>Login</span></a>
                </div>
            </form>
        </div>



        <!-- Older IE warning message -->
        <!--[if lt IE 9]>
            <div class="ie-warning">
                <h1 class="c-white">Aviso!!</h1>
                <p>Seu browser é um browser antigo. Funcionalidades neste adminstrador não irão funcionar, por favor atualize seu browser para uma versão mais nova.</p>
                <div class="iew-container">
                    <ul class="iew-download">
                        <li>
                            <a href="http://www.google.com/chrome/">
                                <img src="assets/img/browsers/chrome.png" alt="">
                                <div>Chrome</div>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.mozilla.org/en-US/firefox/new/">
                                <img src="assets/img/browsers/firefox.png" alt="">
                                <div>Firefox</div>
                            </a>
                        </li>
                        <li>
                            <a href="http://www.opera.com">
                                <img src="assets/img/browsers/opera.png" alt="">
                                <div>Opera</div>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.apple.com/safari/">
                                <img src="assets/img/browsers/safari.png" alt="">
                                <div>Safari</div>
                            </a>
                        </li>
                        <li>
                            <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                                <img src="assets/img/browsers/ie.png" alt="">
                                <div>IE (Novo)</div>
                            </a>
                        </li>
                    </ul>
                </div>
                <p>Desculpe o incoveniente!</p>
            </div>
        <![endif]-->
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

        <script src="<?=$baseUrl?>assets/js/admin/fileuploader.js"></script>
        <script src="<?=$baseUrl?>assets/js/admin/jquery-ui.custom.min.js"></script>

        <script src="<?=$baseUrl?>assets/vendor/sparklines/jquery.sparkline.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery.easy-pie-chart/dist/jquery.easypiechart.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/moment/min/moment.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/bootstrap-select/dist/js/bootstrap-select.js"></script>
        <script src="<?=$baseUrl?>assets/js/admin/jquery.chained.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>

        <script src="<?=$baseUrl?>assets/vendor/bower_components/fullcalendar/dist/fullcalendar.min.js "></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/simpleWeather/jquery.simpleWeather.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/Waves/dist/waves.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bootstrap-growl/bootstrap-growl.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bootgrid/jquery.bootgrid.updated.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/sweetalert/dist/sweetalert.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/autosize/dist/autosize.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery-validation/dist/jquery.validate.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/input-mask/input-mask.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/fileinput/fileinput.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/farbtastic/farbtastic.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/eonasdan-bootstrap-datetimepicker/build/js/bootstrap-datetimepicker.min.js"></script>
  
        <script src="<?=$baseUrl?>assets/vendor/flot/jquery.flot.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/flot/jquery.flot.resize.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/flot/jquery.flot.pie.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/flot-orderBars/js/jquery.flot.orderBars.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/flot.curvedlines/curvedLines.js"></script>                         
        <script src="<?=$baseUrl?>assets/vendor/flot-orderBars/js/jquery.flot.orderBars.js"></script>

        <script src="<?=$baseUrl?>assets/js/admin/select2/select2.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/summernote/dist/summernote-updated.min.js"></script>
        <script src="<?=$baseUrl?>assets/js/admin/tinymce/js/tinymce/tinymce.min.js"></script>
        <script src="https://js.pusher.com/4.2/pusher.min.js"></script>

        <script src="<?=$baseUrl?>assets/js/admin/app.min.js?<?php echo filemtime('assets/js/admin/app.min.js'); ?>"></script>
    </body>
</html>

<script>
      $('#olharSenha').on('click', function() {
        if ($('#senha').attr('type') == 'password') {
            $('#senha').attr('type', 'text');
            $('#olharSenha').removeClass('zmdi-eye');
            $('#olharSenha').addClass('zmdi-eye-off');
        } else {
            $('#senha').attr('type', 'password');
            $('#olharSenha').removeClass('zmdi-eye-off');
            $('#olharSenha').addClass('zmdi-eye');
      }
  });
</script>

<style>
    ::-ms-reveal {
        display: none;
    } 
    .lcb-form {
        width: 100%;
        height: 325px;
        border-radius: 10px !important;
        background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }
    .login-content {
        padding: 0 30%;
        text-align: center;
    }
  .eye {
        position: absolute;
        cursor: pointer;
        color: #fff;
    }
    .form-control, .zmdi-email, .zmdi-male {
        color: #fff;
    }
    .fg-line:not([class*=has-]):after {
        background-color: #fff;
    }
    @media(max-width: 964px) {
        .login-content {
            padding: 0 !important;
        }
    }
    @media(max-width: 664px) {
        .lcb-form {
            padding: 15px 25px !important;
        }
    }

    h1 {
        letter-spacing: -1px;
        font-weight: 100;
    }
    body {
        font-family: <?= GTS_CONFIG_ENV['font-roman'] ?>;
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


</style>
