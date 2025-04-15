<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta http-equiv="X-UA-Compatible" content="IE=edge,Chrome=1,IE=11"> 
        <meta charset="utf-8">

        <title><?=$this->seoTitle?></title>
        <meta name="description" content="<?=$this->seoDescription?>">
        <meta name="keywords" content="<?=$this->seoTags?>">
        <meta name="author" content="Fernanda">
        <meta name="contact" content="">

        <meta name="language" content="pt-br" />
        <meta name="distribution" content="Global" />
        <meta name="rating" content="General" /> 
        <meta name="robots" content="index, follow" />
        <meta name="revisit-after" content="30 days" />
        <meta name="copyright" content="Copyright (c) - All Rights Reserved.">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1.0">
        <meta name="apple-mobile-web-app-capable" content="yes" />
        
        <meta itemprop="url" content="<?=$this->seoUrl?>"/>
        <meta itemprop="headline" content="<?=$this->seoTitle?>"/>
        <meta itemprop="image" content="<?=$this->seoImage?>"/>
        <meta itemprop="description" content="<?=$this->seoDescription?>"/>

        <link rel="canonical" href="<?=$baseUrl?>" />
        <link rel="index" href="<?=$baseUrl?>">
        <link rel="publisher" type="text/plain" href="<?=$baseUrl?>" />

        <meta property="fb:app_id"  content="1574397982624787"/>
        <meta property="og:type" content="website"/>
        <meta property="og:title" content="<?=$this->seoTitle?>"/>
        <meta property="og:image" content="<?=$this->seoImage?>"/>
        <meta property="og:description" content="<?=$this->seoDescription?>"/>
        <meta property="og:url" content="<?=$this->seoUrl?>">

        <meta name="twitter:card" content="summary" />
        <meta name="twitter:site" content="<?=$baseUrl?>" />
        <meta name="twitter:title" content="<?=$this->seoTitle?>" />
        <meta name="twitter:description" content="<?=$this->seoDescription?>" />
        <meta name="twitter:image" content="<?=$this->seoImage?>" />
        <meta name="twitter:url" content="<?=$this->seoUrl?>" />

        <link rel="shortcut icon" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="author" type="text/plain" href="<?=$baseUrl?>humans.txt" />
        <link rel="alternate" href="<?=$baseUrl?>" hreflang="pt-BR" />



        <?php if (isset($banners) && !empty($banners)): ?>
            <style type="text/css">
              
                <?php $count = 1; ?>

                <?php foreach ($banners as $banner): ?>
                .slide-item-<?=$count?> {
                    background: rgba(0, 0, 0, 0.3) url('<?=$banner->getPictureUrl()?>') repeat scroll 0 0;
                }
                <?php $count++ ?>
                <?php endforeach ?>

            </style>
        <?php endif ?>
        
        <link rel="stylesheet" href="<?=$baseUrl?>assets/css/vendor.min.css?<?php echo filemtime('assets/css/vendor.min.css'); ?>">
        <link rel="stylesheet" href="<?=$baseUrl?>assets/css/style.min.css?<?php echo filemtime('assets/css/style.min.css'); ?>">
        <link href="<?=$baseUrl?>assets/vendor/bower_components/animate.css/animate.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/vendor/bower_components/material-design-iconic-font/dist/css/material-design-iconic-font.min.css" rel="stylesheet">

        <!-- BASE CSS -->
        <link rel="stylesheet" href="<?=$baseUrl?>assets/css/icon_fonts/css/all_icons_min.css?<?php echo filemtime('assets/css/icon_fonts/css/all_icons_min.css');?>" >
        <link rel="stylesheet" href="<?=$baseUrl?>assets/css/skins/square/grey.css?<?php echo filemtime('assets/css/skins/square/grey.css');?>" >
        <link href="<?=$baseUrl?>assets/css/admin/app_1.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/css/admin/app_2.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
       
        <script src="<?=$baseUrl?>assets/js/modernizr.js"></script>


        <!-- YOUR CUSTOM CSS -->
      
        <link rel="apple-touch-icon" sizes="48x48" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="apple-touch-icon" sizes="70x70" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="apple-touch-icon" sizes="72x72" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="apple-touch-icon" sizes="144x144" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="apple-touch-icon" sizes="150x150" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="icon" type="image/png" sizes="192x192"  href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="icon" type="image/png" sizes="36x36" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <link rel="icon" type="image/png" sizes="96x96" href="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="<?=$baseUrl.GTS_CONFIG_ENV['logo_img']?>">
        <meta name="theme-color" content="#ffffff">

    </head>
    <body>
        <!-- <div class="container"> -->
            <div id="wrapper"> 
                <div class="container-externo">
                    <div id="loader_form">
                        <div data-loader="circle-side-2"></div>
                    </div><!-- /loader_form -->
                    
                    <div class="container-principal">
                        <?php $this->load->view($view); ?>
                    </div>
                </div>
            </div>    
        <!-- </div>  -->


        <div class="cd-overlay-nav hidden-xl-up">
            <span></span>
        </div>
        <!-- cd-overlay-nav -->

        <div class="cd-overlay-content hidden-xl-up">
            <span></span>
        </div>

        <a href="#0" class="cd-nav-trigger hidden-xl-up">Menu<span class="cd-icon"></span></a>


        <!-- Scripts -->
        <script>
            var baseUrl = baseurl = '<?=$baseUrl?>';
        </script>



        <script type="text/javascript" src="<?=$baseUrl?>assets/js/plugins.min.js?<?php echo filemtime('assets/js/plugins.min.js'); ?>"></script>      
        <script type="text/javascript" src="<?=$baseUrl?>assets/js/script.min.js?<?php echo filemtime('assets/js/script.min.js'); ?>"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

        <script src="<?=$baseUrl?>assets/vendor/bower_components/Waves/dist/waves.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery-validation/dist/jquery.validate.min.js"></script>
        <script src="<?=$baseUrl?>assets/js/admin/app.min.js"></script>

        <?php if(isset($run_script_salesforce) && !empty($run_script_salesforce)): ?>


            <script type="text/javascript">
                
                jQuery(function ($) {

                    $.ajax({
                        url: baseUrl+'background/<?=$run_script_salesforce?>/<?=$proposta->getCode()?>',
                        type: 'POST',
                        dataType: 'json'
                    })
                    .done(function(result) {
                        console.log("success", result);
                    })
                    .fail(function() {
                        console.log("error");
                    })
                    .always(function() {
                        console.log("complete");
                    });

                });


            </script>


        <?php endif ?>

    </body>
</html>
