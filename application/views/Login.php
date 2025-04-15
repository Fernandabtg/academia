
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
        <div class="login-content bgm-black" style="margin-top: 0% !important">
            <form class="lc-block toggled" action="<?=$baseUrl?>prestador/login" method="POST" id="l-login">
                <?php if (isset($requestMessage) && $requestMessage["status"] !== null): ?>
                    <div class="alert alert-warning animated zoomInDown error-login" role="alert" style="background-color: <?=GTS_CONFIG_ENV['secondary_color']?>;"><?=$requestMessage['message']?></div>
                <?php endif ?>


                <div class="lcb-form">
                    <p class="text-center"><b><img style="width: 150px;" src="<?=$baseUrl.GTS_CONFIG_ENV['logo_email']?>"/></b></p>
                    <p class="text-center">Informe suas credenciais para entrar no sistema.</p>
                    <div class="input-group m-b-20">
                        <span class="input-group-addon"><i class="zmdi zmdi-email"></i></span>
                        <div class="fg-line">
                            <input type="email" name="email" class="form-control" required placeholder="E-mail">
                        </div>
                    </div>

                    <div class="input-group m-b-20">
                        <span class="input-group-addon"><i class="zmdi zmdi-male"></i></span>
                        <div class="fg-line">
                            <input type="password" name="pass" class="form-control" required placeholder="Senha">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login bgm-green btn-float"><i class="zmdi zmdi-arrow-forward"></i></button>
                </div>


            </form>
            <!-- Forgot Password -->
            <form class="lc-block" id="l-forget-password" action="<?=$baseUrl?>forget" method="POST">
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

        <script src="<?=$baseUrl?>assets/vendor/bower_components/Waves/dist/waves.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery-validation/dist/jquery.validate.min.js"></script>

        <!-- Placeholder for IE9 -->
        <!--[if IE 9 ]>
            <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery-placeholder/jquery.placeholder.min.js"></script>
        <![endif]-->

        <script src="<?=$baseUrl?>assets/js/admin/app.min.js"></script>
    </body>
</html>
