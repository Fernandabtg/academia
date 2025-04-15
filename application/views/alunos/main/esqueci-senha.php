

<body style="display: flex; align-items: center; justify-content: center; background-color: #F8F7F7;">
    
    <section>

        <div class="login-content" style="margin-top: 0%;height: 100%; webkit-font-smoothing: antialiased !important; background-color: #F8F7F7; margin-bottom:30px">

            <div class="div-banner">
                <a href="<?= base_url() . "prestador" ?>">
                    <img class="banner-login" src="<?= base_url() . GTS_CONFIG_ENV['banner_1'] ?>">  
                </a>  
            </div>

            <div class="clearfix" style="margin-left: 25px; margin-right: 25px;"></div>  
           <div class="form-login" style="width:400px;">
                <div class="logo-login topo">
                    <a href="<?= base_url() . "prestador" ?>" style="display: flex; justify-content: center;" >
                        <img style="width:70%;" src="<?= base_url() . GTS_CONFIG_ENV['logo_portal_medico'] ?>">
                    </a> 
                </div>
                <form class="lc-block toggled" action="<?=$baseUrl?>prestador/esqueci-senha-email" method="POST" id="l-login">
                    <?php if (isset($message) && $message["message"] !== null): ?>
                        <div class="alert alert-warning animated zoomInDown error-login" role="alert" style="background-color: <?=GTS_CONFIG_ENV['secondary_color']?>;"><?=$message['message']?></div>
                    <?php endif ?>
                
                    <div class="lcb-form" style="border-radius: 20px;">              

                        <p class="titulo">Redefinir senha</p>
                        
                        <p class='textCinza' style="font-size: 15px; line-height: 1.5;">Informe seu e-mail:</p>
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
                </form>  
        
                <div class="logo-login base">
                    <img style="width:40%" src="<?= base_url() . GTS_CONFIG_ENV['logo_cinza'] ?>"> 
                </div> 
            </div>  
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
    .lc-block {
        width: 100% !important;
    }
    .lcb-form {
        padding: 25px 40px 40px !important;
    }

    .cd-nav-trigger {
        display: none;
    }
    
    h1 {
        letter-spacing: -1px;
        font-weight: 100;
        text-align: left;
    }
    body, p {
        font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?> !important';
        text-align: left;
    }
    .topo {
        margin-top: 20px;
        margin-bottom: 20px;
    }
    .base {
        margin-top: 90px;
    }
    .banner-login {
        width: 75%;
        border-radius: 15px;
    }
    .logo-login {
        justify-content: space-around;
        display: flex;
    }
    .txtCinza {
        font-size: 15px;
        color: #666D7F;
    }
    header, footer {
        display:none !important;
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
        .login-content {
            min-height: 100%;
        }
    }

    @media screen and (max-width: 968px) {
        .form-login {
            width: 90% !important; 
        }
         .div-banner {
            display: none !important;
        }
        .lc-block {
            padding: 0 !important;
        }
    }

    #alert_default {
        color: #fff;
        background-color: <?=GTS_CONFIG_ENV['secondary_color']?>;
    }

    @media screen and (max-width: 520px) {
        .input100 {
            font-weight: bold;
        }
    }

    .login100-form {
        height: 20em;
    }
    .login100-form-btn {
        transition: 0.5s;
    }

    .login100-form-btn:hover {
        background-color: #FFFFFF!important;
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color']?>;
        color: <?= GTS_CONFIG_ENV['primary_color']?>;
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
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color']?>;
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
    .txtCinza {
        font-size: 15px;
        color: #666D7F;
    }
</style>
