    
<header>
    <div class="container-interno menu-principal">
        <div class="logo-principal">
            <?php if(!$this->client): ?>
            <a href="<?=$baseUrl?>">
                <img class="imagemLogooo" src="<?=$baseUrl.GTS_CONFIG_ENV['logo_email']?>" id="logo_home" class="logoHeadMob">
            </a>
            <?php else: ?>
            <a href="<?=$baseUrl?>proposta">
                <img src="<?=$baseUrl.GTS_CONFIG_ENV['logo_email']?>" id="logo_home" class="logoHeadMob">
            </a>
            <?php endif ?>
        </div>

        <nav class="hidden-xl-up menu-principal-itens">
            <ul class="cd-primary-nav">
                <?php if(!$this->client): ?>
                    <li class="portlet">
                        <a href="<?=$baseUrl?>login" id="btnFazerLogin" class="btn-fazer-login">
                            <i class="icomoon-usuario"></i>
                            Fazer Login
                        </a>       
                    </li>        
                <?php elseif($this->client): ?>   
                    <li class="portlet">
                        <a href="<?=$baseUrl?>">
                        Nova proposta
                        </a>
                    </li>  
                    <li class="portlet">
                        <a href="<?=$baseUrl?>minha-conta">
                        Minha conta
                        </a>
                    </li> 
                    <li class="portlet">
                        <a href="<?=$baseUrl?>logout">
                        Sair
                        </a>
                    </li>                                         
                <?php endif ?>   

                <li class="portlet">
                    <a href="<?=$baseUrl?>faq">
                    FAQ
                    </a>
                </li>        
            </ul>
        </nav>

        <ul class="hidden-lg-down menu-navegacao">

            <div class="flex-grow"></div>
        <?php if(!$this->client): ?>

            <li><a class="btn_3 mt20 fr" href="<?=$baseUrl?>login"><i class="icomoon-usuario"></i> Acesse sua conta</a></li>

        <?php elseif($this->client): ?>   
            <li><a href="<?=$baseUrl?>minha-conta" class="btn_3 mt20 fr"  style="margin-right: 10px;margin-left: 10px;"><i class="icomoon-usuario"></i> Minha conta</a></li>
            <li><a href="<?=$baseUrl?>" class="btn_3 mt20 fr">Nova proposta</a></li>
            <li><a href="<?=$baseUrl?>logout" class="btn_3 mt20 fr"  title="Sair da conta">Sair</a></li>
        <?php endif ?>   

            <li><a class="btn_3 mt20 " href="<?=$baseUrl?>faq">FAQ</a></li>
        </ul>

    </div>
    
</header>
   


