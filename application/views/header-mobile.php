<header id="header-mobile">
    <div class="container-interno menu-principal">
        <div class="logo-principal">
            <a href="">
                <img class="imagemLogo" src="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>" id="logo_home" class="logoHeadMob">
            </a>
        </div>
        <div class="menu-mobile">
            <a class="active-hamburg" data-ma-action="sidebar-open" data-ma-target="#sidebar">
                <i class="fa fa-bars iconeHeader" aria-hidden="true"></i>
            </a>  
        </div>
    </div>
</header>

<style>  
    header {
        height: 90px;
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
        margin: 0;
    }
    .menu-mobile{
        width: 30%;
        display: flex;
        align-items: center;
        justify-content: end;        
        padding: 15px 30px;
    }
    .active-hamburg  {
        
        display: flex !important;
        justify-content: end !important;
        
    }
    .imagemLogo {
        height: 90px;
        padding: 15px 15px;
    }
    .container-interno {
        width: 70%;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
    }
    .iconeHeader {
        cursor: pointer;
        font-size: 30px !important;
        color: #fff;
    }
    .menu-principal {
        width: 100%;
    }
</style>
