<head>
    <script src="<?= base_url() ?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
</head>
<div id="loadCompleto" style="display:none;background: #ffffff8a; position: absolute; width: 100%; height: 100%; top: 0px; left: 0px; z-index: 9999; text-align: center;">
    <!-- DIVS PARA FUNCIONAR O GIF -->
    <div style="position: fixed; text-align:center; left: 50%; transform: translateX(-50%); margin-top:9%;">
        <div class="loadingio-spinner-dual-ring-0r6kmh4jw6k">
            <div class="ldio-49yik66bs38">
                <div></div>
                <div>
                    <div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<aside id="sidebar" class="sidebar c-overflow" style="top: 0;">
    <div class="s-profile" style="display: flex; justify-content: center; align-items: center;width: 100%;">
        <a id="logo" href="<?= base_url() ?>cirurgico/" style="background: url(<?= $baseUrl ?>assets/img/logoSantaJoana.png) left top no-repeat; height:165px;background-position: center; background-size:cover ;background-position-y: inherit;">
            <div class="sp-pic" style="padding-top:30px;">
                <img src="<?= $baseUrl ?>assets/img/green-tec/gt.png" alt="" style="display: none;">
            </div>
        </a>
        <div class="box-close">
            <a id="close-sidebar" data-ma-action="sidebar-close" data-ma-target="#sidebar" style="background: none!important;display:none;">
                <i class="fa fa-times" aria-hidden="true"></i>
            </a>
        </div>
        <ul class="main-menu">            
            <li>
                <a href="<?= $cirurgicoBaseUrl . "logout" ?>"><i class="zmdi zmdi-time-restore"></i> Sair</a>
            </li>
            <!-- <?php //if ($this->user->hasAccessSistemas()) : 
                    ?> -->
            <li>
                <a href="<?= $cirurgicoBaseUrl . "edit_env" ?>"><i class="zmdi zmdi-lock-outline"></i> Configurações</a>
            </li>
            <!-- <?php //endif; 
                    ?> -->
        </ul>
    </div>
        <div>
            <h4 style="text-align: center;">Módulo Atendente</h4>
        </div>
    <ul class="main-menu">

        <?php foreach ($this->user->getModules() as $module) : ?>
            <?php if ($module->getSequence() < 6 && $module->getStatus() == 1) : ?>
                <li class="li-sidebar <?= ($this->module && $this->module->isModule($module)) ? 'active ' : '' ?>">
                    <a href="<?= $module->getUrl() ?>">
                        <div>
                            <i class="<?= $module->getFontAwesomeClass() ?>" style="margin-right:10px"></i><?= $module->getName() ?>
                            <?php if ($module->getAdminUrl() !== 'index') : ?>
                                <span class="badge bgm-blue pull-right" style=""><?= $this->modules_alerts[$module->getAdminUrl()] ?></span>
                            <?php endif ?>
                        </div>
                    </a>
                </li>
            <?php endif ?>
        <?php endforeach ?>
    </ul>

    <div class="footer">
        <hr>
        <div id="card-bakcoffice" class="flex-container" style="">
            <div id="img-user" class="" style="">
                <div class="imgHeader" id="icon"><img id="Imghea" src="<?= base_url() ?>/assets/img/icons/ICONE-PORTAL_7.svg"></div>
                <!-- <div class="fas fa-user" style="padding-top: 15%;color: #c2bbbb;font-size:130px;"></div>s -->

            </div>
            <div id="dados-user" class="" style="text-align: left;">
                <p style="margin: 0px;"><?= $this->user->getName() ?></p>
                <p style="margin: 0px; color:#999898;font-size:14px"><?= $this->user->getEmail() ?></p>
                <a href="<?=  "edit-user/" . $this->user->getId() ?>" style="color: #474646 !important;margin-right:10px;"><i class="fas fa-edit">&nbsp;</i>Editar</a>
                <a href="<?= $cirurgicoBaseUrl . "logout" ?>" style="color: #474646 !important;"><i class="zmdi zmdi-time-restore"></i> Sair</a>
            </div>
        </div>
        <hr>
        <div style="margin-bottom: 10px;">
            <div class="logo-login base">
                <img style="width:40%" src="<?= base_url() . GTS_CONFIG_ENV['logo_cinza'] ?>">
            </div>
        </div>
    </div>


</aside>
<style>
    body, h4, a, p {
        font-family: <?= GTS_CONFIG_ENV['font-roman'] ?> !important;
    }
    .logo-login {
        justify-content: space-around;
        display: flex;
    }

    .flex-container {
        display: flex;
        flex-direction: row;

    }

    #img-user {
        display: flex;
        align-content: center;
        align-items: center;
        width: 16.66666667%;
    }

    #dados-user {
        margin-left: 15px;
        width: 83.33333333%;
    }

    #card-bakcoffice {
        width: 100%;

    }

    .iconHeader {
        border: 1px solid #c2bbbb;
        padding: 3%;
        border-radius: 50%;
        font-size: 18px;
    }

    #Imghea {
        object-fit: cover;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        position: initial !important;
        background: #e5e5e5;
        padding: 5px;
    }

    .icon {
        margin-right: 20px;
    }

    .icon-home {
        width: 16px;
        height: 16px;
        background-image: url('<?= base_url() ?>/assets/img/icons/ICONE-PORTAL_11.svg');
        background-size: cover;
        margin-right: 7px;
    }

    .icon-outorga {
        width: 16px;
        height: 16px;
        background-image: url('<?= base_url() ?>/assets/img/icons/ICONE-PORTAL_9.svg');
        background-size: cover;
        margin-right: 7px;
    }

    .icon-documento {
        width: 16px;
        height: 16px;
        background-image: url('<?= base_url() ?>/assets/img/icons/ICONE-PORTAL_1.svg');
        background-size: cover;
        margin-right: 7px;
    }


    aside {
        font-family: "Frutiger 55 Roman", Frutiger-Roman;
        font-size: 15px;
    }

    .badge {
        padding: 5px 8px !important;
        border-radius: 5px !important;
    }

    #sidebar {
        width: 288px;
    }

    .li-sidebar {
        padding: 5px 10px;
    }

    #logo {
        background-size: 60%;
    }

    .main-menu>li>a {
        padding: 14px 7px 15px 14px;
    }

    .footer {
        /* background: #333; */
        width: 100%;
        /* color: #fff; */
        text-align: center;
        padding: 20px;
        position: absolute;
        bottom: 0;
    }

    #mCSB_1_container {
        width: 100%;
        height: 100%;
        /* 100% da altura da janela */
    }

    .li-sidebar a {
        border-radius: 10px;
        background-color: #f4f4f4 !important;
    }

    .li-sidebar a:hover {
        background-color: #e8e8e8 !important;
    }

    .active a {
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
        color: #fff !important;
        display: block;
        /* pointer-events: none !important; */
    }

    .active a:hover {
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
        color: #fff !important;
    }

    .active .badge {
        background-color: #f6f6f7 !important;
        color: #004953 !important;
    }

    .s-profile>a {
        height: 179px !important;
    }

    .main-menu>li>a {
        padding: 10px 7px 10px 14px !important;
    }

    #mCSB_1_container {
        height: 100%;
    }

    @media screen and (min-width: 1280px) {
        #sidebar {
            width: 318px;
        }
    }

    @media (max-height:600px) {

        #mCSB_1_container{
            display:flex;
            flex-direction: column;
            justify-content:center;
        }
        .mCustomScrollBox {
        }
             #logo {
            background-size: 95% !important;
        }


    }

    @media screen and (max-width: 520px) {
        .toggled {
            width: 100vw !important;
            height: 100% !important;
            top: 0 !important;
        }

        #logo {
            width: 50% !important;
            margin-right: 25%;
            position: relative;
            right: 45px;
        }

        #close-sidebar {
            display: block !important;
            font-size: 30px;
        }

        .s-profile {

            width: 100%;
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            padding: 5px 30px 10px 30px;
            margin-bottom: 15px;

        }

        #logo {}

        .s-profile>a {
            width: 70%;
            height: 89px !important;
        }

        .box-close {
            width: 20%;
            display: flex;
            align-items: center;
            justify-content: end;
        }

    }

    @media (max-height:690px) {
        .footer {
            position: relative;
        }
    }
</style>