<?php $this->load->view('header-mobile'); ?>

<div class="card">
    <div class="card-header">
        <h2 class="titulo-user"> Edição de <?=$this->module->getName()?></h2>
    </div>

    <div class="card-body card-padding">
        <form role="form" action="<?=$this->module->getUrlEdit($this->object)?>" method="POST" enctype="multipart/form-data">
            <div class="section-1">
                <div class="col-md-4">
                    <h4 style="margin-left: 50px;">Dados pessoais</h4>
                    <p style="margin-left: 50px;">Preencha as informações pessoais necessárias para o cadastro do usuário backoffice.</p>
                </div>
                <div class="col-md-7" style="margin-left: 7%;">
                    <div class="form-group fg-line">
                        <label for="name">Nome</label>
                        <input type="text" class="form-control input-sm" required id="name" value="<?=$this->object->getName()?>" name="name" placeholder="Preencha um nome">
                    </div>
                
                    <div class="form-group fg-line">
                        <label for="email">Email (login de acesso)</label>
                        <input type="email" class="form-control input-sm" required id="email" value="<?=$this->object->getEmail()?>"  name="email" placeholder="Preencha um email">
                    </div>

                    <div class="form-group fg-line">
                        <label for="password">Senha de acesso</label>
                        <input type="password" class="form-control input-sm" id="password" name="password" placeholder="Preencha uma senha">
                    </div>

                    <div class="form-group fg-line">
                        <label for="password_confirm">Confirmar senha</label>
                        <input type="password" class="form-control input-sm" id="password_confirm" name="password_confirm" placeholder="Confirmar senha">
                    </div>

                    <div class="form-group fg-line">
                        <label for="bio">Biografia</label>
                        <textarea class="form-control auto-size" id="bio" name="bio"  placeholder="Digite uma biografia ou comentário sobre este usuário" data-autosize-on="true" style="overflow: hidden; word-wrap: break-word; height: 61px;"><?=$this->object->getBio()?></textarea>
                    </div>

                    <div class="fg-line">
                        <p class="f-500 m-b-20">Foto do usuário (<?=$this->imageWidth?> x <?=$this->imageHeight?>)</p>
                        <div class="fileinput fileinput-<?= $this->object->getPicture() == '' ? 'new' : 'exists' ?>" data-provides="fileinput">
                            <div class="fileinput-new" style="height: 170px; width: 250px;">
                                <div class="btn btn-file">
                                    <img class="icon-file" src="<?= $baseUrl ?>assets/img/icons/ICONE-PORTAL_2.svg" style="height: 30px;margin: 20px;">
                                    <p style="text-transform: math-auto;color:<?= GTS_CONFIG_ENV['primary_color'] ?>">Selecione o arquivo PNG,<br/> JPG ou PDF.</p>
                                    <input type="file" name="picture">
                                </div>
                                <label style="margin: 12px;;color:<?= GTS_CONFIG_ENV['secondary_color'] ?>"> Clique para selecionar o arquivo. </label>
                            </div>
                            <div id="file-prev" class="fileinput-exists">
                                <div style="display: flex;">
                                    <img class="icon-preview" src="<?= $baseUrl ?>assets/img/icons/ICONE-PORTAL_3.svg" style="height: 30px;margin: 20px;">
                                    <p class="col-md-8 f-500 m-b-20" style="padding-top: 15px;">Foto do usuário</p>
                                    <div class="fileinput-preview thumbnail fileinput-exists"></div>
                                    <a href="#" class="btn btnRemover fileinput-exists removerImg" data-dismiss="fileinput">
                                        <i class="fa fa-times" style="margin-right: 10px;margin-top: 3px;color: #a5a5a5;" ></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-2" style="margin-top: 20px;">
                <div class="col-md-4">
                    <h4 style="margin-left:50px">Configurações</h4>
                    <p style="margin-left:50px">Preencha os módulos de acesso do usuário e seu status.</p>
                </div>
                <div class="col-md-7" style="margin-left: 7%;">
                    <div class="form-group fg-line">
                        <label for="exampleInputPassword1">Acesso a Modulos do sistema</label>
                        <?php foreach ($this->modules as $key => $module): ?>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox" <?=$this->object->verifyAccess($module) ? 'checked' : ''?> name="modules[]" value="<?=$module->getId()?>">
                                    <i class="input-helper"></i>
                                    <?=$module->getName()?>
                                </label>
                            </div>                            
                        <?php endforeach ?>
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" <?=$this->object->hasAccessSistemas() ? 'checked' : ''?> name="sistemas">
                                <i class="input-helper"></i>
                                Sistemas (Sincronizações e Credenciais)
                            </label>
                        </div> 
                    </div>

                    <div class="form-group">
                        <div class="toggle-switch">
                            <label for="status" class="ts-label">Status</label>
                            <input id="status" name="status" type="checkbox" <?=$this->object->isActive() ? 'checked' : ''?> hidden="hidden">
                            <label for="status" class="ts-helper"></label>
                        </div>
                    </div>
                </div>
            </div>
           
            <div class="div-btns">
                <a href="<?=$this->module->getUrl()?>" class="btn btn-default m-t-10 m-l-10 btnAdd">Voltar</a>
                <button type="submit" class="btn btn-sync m-t-10">Cadastrar</button>
            </div>
        </form>
    </div>
</div>

<style>
    body {
        font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';
    }
    section, .card {
        background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;
    }
    #header,
    footer {
        display: none;
    }
    .sidebar {
        background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
        top: 0px;
        height: 100%;
    }
    #main {
        padding: 20px 0 !important;
    }

    .titulo-user {
        font-size: 29px !important;
        font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
        margin-bottom: 8px !important;
        color: #fff;
    }
    h4, p {
        color: #fff;
    }
    small {
        font-size: 16px !important;
    }
    .toggle-switch:not([data-ts-color]) input:not(:disabled):checked + .ts-helper {
        background-color: #fe9797;
    }

    .card {
        border-left: 1px solid #E4E7EC;
        box-shadow: none !important;
    }

    .form-group,
    .bootstrap-select>.btn-default:before {
        background: #f7f6f6;
        border-radius: 10px;
        padding: 8px;
        padding-left: 20px;
    }

    .section-1,
    .section-2 {
        border-bottom: 1px solid #E4E7EC;
        display: flex;
    }

    .div-btns {
        display: flex;
        justify-content: flex-end;
        padding: 20px;
    }

    .titulo-user {
        margin-top: 20px !important;
        border-bottom: 1px solid #E4E7EC;
        padding-bottom: 15px;
        width: 90%;
        padding-left: 30px;
    }

    form {
        margin: 0px 150px 0px 30px;
    }

    .bootstrap-select {
        height: 20px;
    }

    .form-control {
        border: none !important;
        height: 20px;
        color: #373535;
    }

    label {
        margin-bottom: 0;
        color: #858585;
    }

    .dropdown-toggle {
        height: 30px !important;
    }

    .filter-option {
        font-size: 13px;
    }
    .toggle-switch:not([data-ts-color]) input:not(:disabled):checked + .ts-helper:before {
        background-color: <?= GTS_CONFIG_ENV['primary_color']?>;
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

    .btn {
        font-size: 16px;
        padding: 7px 25px;
        height: 45px;
        border-radius: 10px;
        text-transform: capitalize;
        margin-left: 10px;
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

    #header-mobile {
        display: none;
    }

    .toggle-switch .ts-helper:before {
        border-radius: 10px !important;
        box-shadow: none !important;
    }

    .fg-line:not([class*=has-]):after {
        background: none !important;
    }

    .bootstrap-select>.btn-default {
        border-bottom: 0px !important;
    }

    .checkbox .input-helper:before {
        width: 22px;
        height: 22px;
        border-radius: 5px;
    }

    .checkbox input:checked+.input-helper:before {
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }

    .checkbox .input-helper:after {
        font-size: 18px;
    }

    .checkbox input:checked+.input-helper:before,
    .radio input:checked+.input-helper:before {
        border-color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }

    @media(max-width: 1004px) {

        .section-1,
        .section-2 {
            display: block !important;
        }

        form {
            margin: 0px 40px 0px 10px;
        }
    }

    @media(max-width: 1280px) {

        #main,
        #content,
        .container {
            padding: 0 !important;
        }

        #header-mobile {
            display: block !important;
        }

        .card {
            margin-top: 20px;
        }

        .pesquisar {
            width: 70%;
        }
    }

    #div-file {
      display: flex;
    }
    .fileinput-preview {
        border: none;
        background: none !important;
        position: absolute !important;
        height: 75px !important;
        width: 100% !important;
    }
    .btn-file {
        height: 150px;
        width: 250px;
        border-radius: 15px;
        background: #f7f6f6;
        border: 2px dashed red;
        height: 140px;
        width: 230px;
    }
    .fileinput {
        display: flex !important;
        justify-content: center;
    }
    .icon-preview {
      filter: saturate(8%) brightness(120%) contrast(61%);
    }

    .icon-file {
       filter: invert(96%) sepia(9%) saturate(8653%) hue-rotate(298deg) brightness(53%) contrast(61%);
    }
    .fileinput-preview a {
      width: 100%;
      height: 100%;
      position: absolute;
    }
    .bootstrap-select {
      width: 90% !important;
    }
    
    .fileinput-preview img {
      position: absolute;
      top: 0;
      left: 0;
      opacity: 0;
      transition: opacity 0.3s ease; 
    }
    #file-prev {
        background: #f1f1f1;
        margin: 10px;
        height: 75px;
        border-radius: 10px;
        border: 1px solid #9d9b9b;
    }
</style>