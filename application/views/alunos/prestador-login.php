    <body>
        <div class="login-content" style="background:<?= GTS_CONFIG_ENV["primary_color"]?>">
            <form class="lc-block toggled" action="<?=$baseUrl?>prestador-login/<?=$fluxo?>" method="POST" id="l-login">
                <div class="container">
                    <?php if (isset($message) && $message["message"] !== null): ?>
                        <div class="alert alert-warning animated zoomInDown  error-login" style=" background-color: <?=GTS_CONFIG_ENV['secondary_color']?>;" role="alert"><?=$message["message"]?></div>
                    <?php endif ?>
                    
                    <?php if (isset($mensagem) && $mensagem != null): ?>
                        <div class="alert alert-warning animated zoomInDown  error-login" style=" background-color: <?=GTS_CONFIG_ENV['secondary_color']?>;" role="alert"><?=$mensagem?></div>
                    <?php endif ?> 
                </div>


                <div class="lcb-form" style="border-radius: 20px;border-bottom-right-radius: 0px; margin-top: 0%;">
                    <p class="text-center"><b><img id="logoContainer" style="width: 320px;" src="<?=$baseUrl.GTS_CONFIG_ENV['logo_email']?>"/></b></p>
                    <p class="text-center" style="font-family: sans-serif;font-size:13px;">Informe suas credenciais para entrar no sistema</p>
                    <div class="input-group m-b-20">
                        <span class="input-group-addon"><i class="zmdi zmdi-email"></i></span>
                        <div class="fg-line">
                            <input type="email" name="email" class="form-control" required placeholder="E-mail" style="font-family: sans-serif;font-size:13px;">
                        </div>
                    </div>

                    <div class="input-group m-b-20">
                        <span class="input-group-addon"><i class="zmdi zmdi-male"></i></span>
                        <div class="fg-line">
                            <input type="password" name="pass" class="form-control" required placeholder="Senha" style="font-family: sans-serif;font-size:13px;">
                        </div>
                    </div>

                    <div class="text-center p-t-13 p-b-13">
                        <a class="txt2" style="color: <?= GTS_CONFIG_ENV['secondary_color']?>;" href="<?=$baseUrl?>prestador/esqueci-senha">Esqueceu sua senha?</a>
                    </div>
                    <button type="submit" class="btn btn-login bgm-green btn-float" style="background-color: <?= GTS_CONFIG_ENV['secondary_color']?>!important;"><i class="zmdi zmdi-arrow-forward"></i></button>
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

        <div class="page-loader">
            <div class="preloader pls-purple">
                <svg class="pl-circular" viewBox="25 25 50 50">
                    <circle class="plc-path" cx="50" cy="50" r="20" />
                </svg>

                <p>Por favor aguarde...</p>
            </div>
        </div>
    </body>

<style>
    .lc-block {
        animation-name: none !important;
        -webkit-animation-name: none !important;
    }

    .login-content {
        min-height: 90vh !important;
    }

    .lc-block:not(.lc-block-alt) .btn-login {
        top: 60%;
    }
    .lcb-form {
        padding: 15px 45px !important;
    }
    @media(max-width: 1704px) {
        .login-content {
            padding-top: 12% !important;
        }
    }
  
    @media(max-width: 664px) {
        .lcb-form {
            padding: 15px 25px !important;
            margin-top: 35% !important;
        }
       .lc-block {
        margin-bottom: 15% !important;
       }
       .login-content {
        margin-top: 8% !important;
        min-height: 76vh !important;
        }
        #logoContainer {
        width: 200px !important;
        }
        .error-login, #alert_default {
            margin-bottom: -25% !important;
            margin-top: 5em !important;
        }
    }
    #footerhome {
        position: relative !important; 
    }
</style>