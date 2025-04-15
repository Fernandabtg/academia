
<?php 
    if(isset($prestador)){
        $object = $prestador->getCredenciamento();
    }
?>
<head>
    <script src="<?= base_url() ?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/bower_components/font-awesome/css/font-awesome.min.css">
</head>

<header id="header" class="clearfix" data-ma-theme="green-tec" style="background-color: white; min-height: 110px; padding: 10px">
    <ul class="h-inner">
        <!-- <li class="hi-trigger ma-trigger" data-ma-action="sidebar-open" data-ma-target="#sidebar">
            <div class="line-wrap" style>
                <div class="line top"></div>
                <div class="line center"></div>
                <div class="line bottom"></div>
            </div>
        </li> -->

        <li class="logo">
            <a href="<?= $adminBaseUrl ?>">
                <img src="<?= $baseUrl.GTS_CONFIG_ENV['logo_email']?>" style="height: 90px">
            </a>
        </li>
    </ul>
    <?php if (isset($object)) : ?>
        <div class="dropdown div_perfil" id="divPerfil">
            <button type="button" id="btnMenu">
                  <div class="imgHeader" id="icon"><img id="Imghea" src="<?= base_url() . $object->getPrestador()->getFotoPerfil() ?>"></div>
                <div class="txtButtons" id="txtButton">
                    <div class="nome"><?= $object->getPrestador()->getName() ?></div>
                    <div class="tipo"><?= $object->getPrestador()->getTipoPrestador()->getNome() ?></div>
                </div>
                <i class="fas fa-chevron-down icone"></i>
            </button>
            <div class="dropdown-content">
                <a href="<?= $baseUrl . "prestador/perfil/" . $object->getPrestador()->getId() ?>"> <i class="icon fas fa-user"></i> Perfil</a>
                <button onclick="window.location.href='<?= base_url('aluno/logout') ?>'"> <i class="icon fas fa-sign-out-alt"></i> Sair</button>
            </div>
        </div>
    <?php endif; ?>

</header>
<style>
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
        border: 1px solid #999898;
    }

    .icone {
        font-size: 18px;
        padding-left: 5px;
        margin-top: 5%;
    }

    .txtButtons {
        padding: 0 10px;
    }

    #btnMenu {
        display: flex;
        text-align: center;
        color: #a2a2a2;
        align-items: center;
        width: 100%;
    }

    .div_perfil {
        margin-right: 60px;
        float: right;
    }

    .dropbtn {
        cursor: pointer;
        float: right;
        margin-top: -40px;
        margin-right: 120px;
        width: 120px;
        background-color: #b3b2b2;
        color: white;
    }

    .dropdown-content {
        font-size: 11px;
        display: none;
        position: absolute;
        background-color: #fbf9fd;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
        width: 150px;
        margin-left: 25px;
    }

    .dropdown-content a,
    .dropdown-content button {
        text-transform: uppercase;
        margin-left: 10px;
        border-bottom: 1px solid #d5d2d2;
        padding: 10px 14px;
        text-decoration: none;
        display: block;
        color: #8d8181;
        text-align: left;
    }

    .icon {
        margin-right: 20px;
    }

    .dropdown:hover .dropdown-content {
        display: block;
    }

     @media(max-width: 769px) {
        .div_perfil {
            width: 40% !important;
            margin-left: auto;
            margin-right: auto;
            margin-top: 50px;
            float: none;
        }
        #btnMenu {
            margin-left: 0 !important;
        }
    }

</style>
<script>
    $(document).ready(function() {
        const div = document.querySelector('.nome');
        if(div != null){
            var divIcon = document.getElementById("icon");
            var divPerfil = document.getElementById("divPerfil");
            var conteudo = div.textContent.trim();
            var nomes = conteudo.split(' ');
            var tamanhoNome = nomes[0] + nomes[1];
            if (divPerfil != null) {
                if (tamanhoNome.length <= 8) {
                    divPerfil.style.width = "12%";
                } else if (tamanhoNome.length <= 11){
                    divPerfil.style.width = "14%";
                } else if (tamanhoNome.length <= 15){
                    divPerfil.style.width = "16%";
                } else if (tamanhoNome.length <= 20){
                    divPerfil.style.width = "19%";
                } else {
                    divPerfil.style.width = "22%";
                }

                if (nomes.length >= 2) {
                    const primeiroNome = nomes[0];
                    const segundoNome = nomes[1];
                    div.textContent = primeiroNome + ' ' + segundoNome;
                }
            }
        }
    });
</script>