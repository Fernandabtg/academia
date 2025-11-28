<?php
function isActiveSidebar($slug) {
    return strpos($_SERVER['REQUEST_URI'], $slug) !== false ? 'active' : '';
}

$alunos = $this->doctrine->em->getRepository('Entities\Alunos')->findAll();
?>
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
        <a id="logo" href="<?= base_url() ?>adm/" style="background: url(<?= $baseUrl . GTS_CONFIG_ENV['logo_img'] ?>) left top no-repeat; height:165px;background-position: center; background-size:cover ;background-position-y: inherit;">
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
                <a href="<?= $adminBaseUrl . "logout" ?>"><i class="zmdi zmdi-time-restore"></i> Sair</a>
            </li>
            <?php if ($this->user->hasAccessSistemas()) : ?>
                <li>
                    <a href="<?= $adminBaseUrl . "edit_env" ?>"><i class="zmdi zmdi-lock-outline"></i> Configurações</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
    <ul class="main-menu">
    <?php $currentController = $this->module ? $this->module->getController() : ''; ?>

        <?php foreach ($this->user->getModules() as $module) : ?>
            <?php if ($module->getSequence() < 8 && $module->getStatus() == 1) : ?>
                <li class="li-sidebar <?= ($this->module && $this->module->isModule($module)) ? 'active ' : '' ?>">
                    <a href="<?= $module->getUrl() ?>">
                        <div style="font-weight: 700;">
                            <i class="<?= $module->getFontAwesomeClass() ?>" style="margin-right:10px"></i> <?= $module->getName() ?>
                            <?php if (isset($this->modules_alerts[$module->getController()])) : ?>
                                <span class="badge bgm-blue pull-right"><?= $this->modules_alerts[$module->getController()] ?></span>
                            <?php endif ?>
                        </div>
                    </a>
                </li>
            <?php endif ?>
        <?php endforeach ?>
                <li class="li-sidebar <?= isActiveSidebar('adicionar-medidas'); ?>">
                <a href="<?= $baseUrl . 'adm/adicionar-medidas' ?>">
                        <div style="font-weight: 700;">
                            <i class="fas fa-ruler-vertical" style="margin-right:10px"></i> Adicionar Medidas
                        </div>
                    </a>
                </li>
                <li class="li-sidebar <?= isActiveSidebar('registrar-venda'); ?>">
                    <a onclick="modalVenda()" style="cursor: pointer;">
                        <div style="font-weight: 700;">
                            <i class="fas fa-ruler-vertical" style="margin-right:10px"></i> Registrar Venda
                        </div>
                    </a>
                </li>
                <?php if ($this->user->hasAccessSistemas()) : ?>
                    <li class="li-sidebar <?= isActiveSidebar('pagamento'); ?>">
                        <a href="<?= $baseUrl . 'adm/pagamento' ?>">
                            <div style="font-weight: 700;">
                            <i class="fa-solid fa-sack-dollar" style="margin-right:10px"></i> Pagamentos
                            </div>
                        </a>
                    </li>
                <?php endif; ?>
    </ul>

    <div class="footer">
        <hr>
        <div id="card-bakcoffice" class="flex-container" style="">
            <div id="img-user" class="" style="">
            <?php if ($this->user->getPicture()) : ?>
                <div class="imgHeader" id="icon"><img id="Imghea" src="<?= base_url() . $this->user->getPicture() ?>"></div>
            <?php else : ?>
                <div class="imgHeader" id="icon"><img id="Imghea" src="<?= base_url() ?>/assets/img/icons/ICONE-PORTAL_7.svg"></div>
                <!-- <div class="fas fa-user" style="padding-top: 15%;color: #c2bbbb;font-size:130px;"></div>s -->
            <?php endif; ?>
            </div>
            <div id="dados-user" class="" style="text-align: left;">
                <p style="margin: 0px;color:#fff;font-weight: 700;"><?= $this->user->getName() ?></p>
                <p style="margin: 0px; color:#fff"><?= $this->user->getEmail() ?></p>
                <a href="<?= $adminBaseUrl . "edit-user/" . $this->user->getId() ?>" style="color: #fff !important;margin-right:10px;"><i class="fas fa-edit">&nbsp;</i>Editar</a>
                <a href="<?= $adminBaseUrl . "logout" ?>" style="color: #fff !important;"><i class="zmdi zmdi-time-restore"></i> Sair</a>
            </div>
        </div>
        <hr>
        <div>
            <div class="logo-login base">
                <img style="width:40%" src="<?= base_url() . GTS_CONFIG_ENV['logo_img'] ?>">
            </div>
        </div>
    </div>

</aside>


<div class="colab-min row removerBorderBoxMobile" style="height: unset;">
        <div id="modalVenda" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 15px;">
                    <div class="modal-header" style="border-bottom: 1px solid #E4E7EC;">
                        <h3 class="modal-title">Registrar Venda</h3>
                    </div>
                    <div class="col-md-12" style="padding: 10px 60px;">
                        <div class="form-group fg-line">
                            <select class="form-control input-sm selectpicker descRequired doclimpa" id="alunos" title="Selecione" data-live-search="true" name="alunos[]">
                                <?php foreach ($alunos as $value) : ?>
                                    <option value="<?= $value->getId() ?>"><?= $value->getName() ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>   
                    <div class="col-md-12" style="padding: 10px 60px;">
                        <div class="form-group fg-line">
                          <label for="name">Produto:</label>
                           <input type="text" class="form-control" name="produto" id="produto">
                        </div>
                      </div>
                      <div class="col-md-12" style="padding: 10px 60px;">
                        <div class="form-group fg-line">
                          <label for="name">Valor:</label>
                           <input type="number" class="form-control" name="valor" id="valor">
                        </div>
                      </div>
                        <div class="col-md-12" style="padding: 10px 60px;">
                            <div class="form-group fg-line">
                                <label>Pagamento feito?</label>

                                <div style="margin-top: 8px;">
                                    <label class="radio-inline" style="margin-right: 20px;">
                                        <input type="radio" name="pagamento_feito" value="1"> Sim
                                    </label>

                                    <label class="radio-inline">
                                        <input type="radio" name="pagamento_feito" value="0" checked> Não
                                    </label>
                                </div>
                            </div>
                        </div>

                    <div class="modal-footer">
                      <a class="btn m-t-10 m-l-10 btnAdd" data-dismiss="modal">Voltar</a>
                      <button type="button" id="btnSalvaVenda" class="btn btn-sync m-t-10">Registrar</button>
                    </div>
                </div>
        
            </div>
        </div>
    </div>  

<script>
     function modalVenda() {
        $('#modalVenda').modal('show');
    }
    $('#btnSalvaVenda').on('click', function () {
        const valor = $('#valor').val();
        const produto = $('#produto').val();
        const alunos = $('#alunos').val(); // múltiplos alunos?
        const pagamento = $('input[name="pagamento_feito"]:checked').val(); // 1 ou 0

        // validações
        if (!produto) {
            notify("Você precisa preencher o produto.");
            return;
        }

        if (!valor) {
            notify("Você precisa preencher um valor.");
            return;
        }

        if (!alunos || alunos.length === 0) {
            notify("Você precisa selecionar pelo menos um aluno.");
            return;
        }

        $("#loadCompleto").show();

        $.ajax({
            url: baseUrl + "Admin/Main/registrarVenda",
            type: "POST",
            dataType: "json",
            data: {
                valor: valor,
                produto: produto,
                alunos: alunos,         // envia lista de alunos
                pagamento: pagamento,   // envia sim/não
            }
        })
        .done(function(result) {
            $("#loadCompleto").hide();
            $('#myModalAlt').modal('hide');
            swal("Sucesso!", "Venda Registrada com Sucesso!", "success");
            location.reload();
        })
        .fail(function() {
            $("#loadCompleto").hide();
            swal("Erro!", "Erro ao registrar venda. Tente novamente!", "error");
        });

        });


</script>
<style>
      body, h4, a, p {
        font-family: <?= GTS_CONFIG_ENV['font-roman'] ?> !important;
    }
    .logo-login {
        justify-content: space-around;
        display: flex;
    }
    .fa-times {
        color: #fff;
    }
    .flex-container {
        display: flex;
        flex-direction: row;

    }
    hr {
        border-top: 1px solid #e72020 !important;
    }

    #img-user {
        display: flex;
        align-content: center;
        align-items: center;
        width: 16.66666667%;
    }
    
    .btn {
        font-size: 16px;
        padding: 7px 25px;
        height: 45px;
        border-radius: 10px;
        text-transform: capitalize;
        margin-left: 10px;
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
        color: #e8e8e8 !important;
        background-color:#121418 !important;
    }

    .li-sidebar a:hover {
        background-color: rgb(168, 11, 11) !important;
    }

    .active a {
        background-color: #000 !important;
        color: #e8e8e8 !important;
        display: block;
        /* pointer-events: none !important; */
    }
    .form-group {
        margin-bottom: 5px !important;
    }
    .active a:hover {
        background-color:rgb(168, 11, 11) !important;
        color: #fff !important;
    }

    .active .badge {
        background-color: #f6f6f7 !important;
        color: #004953 !important;
    }

    .s-profile>a {
        height: 100px !important;
        margin: 10px;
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
            width: 100% !important;
            height: 79px !important;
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