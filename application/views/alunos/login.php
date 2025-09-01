    <body style="display: flex; align-items: center; justify-content: center; background-color: #F8F7F7;">

        <section>

            <div class="login-content" style="margin-top: 0%; webkit-font-smoothing: antialiased !important; background-color: #F8F7F7;min-height: 75%; margin-bottom:30px">

                <div class="div-banner">
                    <a href="<?= base_url() . "prestador" ?>">
                        <img class="banner-login" src="<?= base_url() . GTS_CONFIG_ENV['banner_1'] ?>">
                    </a>
                </div>

                <div class="clearfix" style="margin-left: 25px; margin-right: 25px;"></div>
                <div class="form-login">
                    <div class="logo-login topo">
                        <a href="<?= base_url() . "prestador" ?>" style="display: flex; justify-content: center;">
                            <img style="width:70%" src="<?= base_url() . GTS_CONFIG_ENV['logo_portal_medico'] ?>">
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

                    <form class="wrap-login100" action="<?= $baseUrl ?>prestador/login" method="POST" id="l-login">


                        <div class="login100-form validate-form" style="padding: 15px 40px;">
                            <h1> Acessar conta </h1>

                            <p class="txtCinza">Preencha com seus dados de login</p>

                            <div class="wrap-input100 validate-input m-b-16" data-validate="Please enter username">
                                <input class="input100" type="email" name="email" required placeholder="email@email.com">
                                <span class="focus-input100"></span>
                            </div>

                            <div class="wrap-input100 validate-input" data-validate="Please enter password">
                                <input class="input100" type="password" name="pass" required placeholder="Senha de acesso">
                                <span class="focus-input100"></span>
                            </div>

                            <div class="p-t-13 p-b-13">
                                <a class="txt2" style="color: <?= GTS_CONFIG_ENV['primary_color'] ?>;text-decoration: underline;font-size: 15px;" href="<?= $baseUrl ?>prestador/esqueci-senha">Esqueci minha senha</a>
                            </div>

                            <div class="container-login100-form-btn">
                                <button class="login100-form-btn" style="background-color: <?= GTS_CONFIG_ENV['primary_color'] ?>">
                                    <i class="fa-thin fa-arrow-right-to-bracket"></i>
                                    Acessar
                                </button>
                            </div>
                            <div class="div-cad p-t-13 p-b-13">
                                <p class="txtCinza" id="bottom-login">
                                    Não possui uma conta?
                                    <a class="link-cad txt2" style="color: <?= GTS_CONFIG_ENV['primary_color'] ?>;margin-left: 40px;font-size: 15px;" href="<?= $baseUrl ?>prestador/cadastrar">Cadastre-se</a>
                                </p>
                            </div>
                        </div>
                    </form>

                    <div class="logo-login base">
                        <img style="width:40%" src="<?= base_url() . GTS_CONFIG_ENV['logo_cinza'] ?>">
                    </div>
                </div>

                <!-- Forgot Password -->
                <!-- <?php if (isset($requestMessage) && $requestMessage["status"] !== null) : ?>
                    <div class="alert alert-warning" role="alert" style="background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;"><?= $requestMessage["message"] ?></div>
                <?php endif ?> -->

                <form class="lc-block" id="l-forget-password" action="<?= $baseUrl ?>forget" method="POST">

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
        </section>

        <!--        <div class="page-loader">-->
        <!--            <div class="preloader pls-purple">-->
        <!--                <svg class="pl-circular" viewBox="25 25 50 50">-->
        <!--                    <circle class="plc-path" cx="50" cy="50" r="20" />-->
        <!--                </svg>-->
        <!--                <p>Por favor aguarde...</p>-->
        <!--            </div>-->
        <!--        </div>-->

        <!-- Javascript Libraries -->
        <script src="<?= $baseUrl ?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
        <script src="<?= $baseUrl ?>assets/vendor/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

        <script src="<?= $baseUrl ?>assets/vendor/bower_components/Waves/dist/waves.min.js"></script>
        <script src="<?= $baseUrl ?>assets/vendor/bower_components/jquery-validation/dist/jquery.validate.min.js"></script>

        <!-- Placeholder for IE9 -->
        <!--[if IE 9 ]>
            <script src="<?= $baseUrl ?>assets/vendor/bower_components/jquery-placeholder/jquery.placeholder.min.js"></script>
        <![endif]-->

        <script src="<?= $baseUrl ?>assets/js/admin/app.min.js"></script>


    </body>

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
            color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
        }

        .wrap-login100 {
            padding-bottom: 50px;
            width: 400px;
            height: 425px;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
        }

        .input100:hover {
            background-color: #fff;
            border: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
        }

        .input100 {
            color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
        }
    </style>