<aside id="sidebar" class="sidebar c-overflow">
    <div class="s-profile" style="padding-top: 8%;">
        <a href="" data-ma-action="profile-menu-toggle">
            <div class="sp-pic" style="padding-top:30px;">
                <img src="<?=$baseUrl?>assets/img/green-tec/gt.png" alt="" style="display: none;">
            </div>

            <div class="sp-info" style="background-color: #fff; color:#000">
                <?=$this->user->getName();?>
                <i class="zmdi zmdi-caret-down"></i>
            </div>
        </a>

        <ul class="main-menu">
            <li style="background-color: #fff;">
                <a href="<?=$adminBaseUrl."configuracoes"?>"><i class="zmdi zmdi-assignment-account"></i>Meu Perfil</a>
            </li>
            
            <li style="background-color: #fff;">
                <a href="<?=$adminBaseUrl."logout"?>"><i class="zmdi zmdi-close"></i>Sair</a>
            </li>
        </ul>
    </div>

    <ul class="main-menu">

        <?php foreach ($modulesLateral as $module): ?>
            <?php if($this->user->verifyAccess($module) ): ?>
            <li class="<?=($this->module && $this->module->isModule($module)) ? 'active ' : ''?>">
                <a href="<?=$baseUrl.'prestador/'.$module->getAdminUrl()?>">
                    <i class="<?=$module->getFontAwesomeClass()?>"> </i> <?=$module->getName()?>
                <?php if (isset($this->modules_alerts[$module->getController()])): ?>
                    <span title="<?=$module->tooltipLateral($module->getName())?>" data-toggle="tooltip"
                    class="badge bgm-blue pull-right ttp"><?=$this->modules_alerts[$module->getController()]?></span>
                <?php endif ?>
                </a>
            </li>
            <?php endif ?>
        <?php endforeach ?>

    </ul>
</aside>
