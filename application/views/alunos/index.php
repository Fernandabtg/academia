<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php 
if ($view == 'prestadores/main/'): ?>

    <?php $view = 'prestadores/login'; ?>

<?php endif; ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?=$seoTitle?></title>
        
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="author" content="Fernanda.">
        <meta name="contact" content="contato@greentecsistemas.com">
        <meta name="robots" content="noindex, nofollow, nosnippet, noodp" />
        <meta name="copyright" content="Copyright (c) - All Rights Reserved.">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1.0">
    
        <!-- Vendor CSS -->
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet" />

        <link href="<?=$baseUrl?>assets/vendor/bower_components/fullcalendar/dist/fullcalendar.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/vendor/bower_components/animate.css/animate.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/vendor/bower_components/sweetalert/dist/sweetalert.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/vendor/bower_components/material-design-iconic-font/dist/css/material-design-iconic-font.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/vendor/bower_components/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/vendor/bower_components/eonasdan-bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/vendor/bower_components/lightgallery/dist/css/lightgallery.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/vendor/bootgrid/jquery.bootgrid.min.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/vendor/bower_components/bootstrap-select/dist/css/bootstrap-select.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
       
        <!-- <link href="<?=$baseUrl?>assets/vendor/bower_components/chosen/chosen.css" rel="stylesheet"> -->
        <link href="<?=$baseUrl?>assets/vendor/farbtastic/farbtastic.css" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/js/admin/select2/select2.css" rel="stylesheet" />
        <link href="<?=$baseUrl?>assets/js/admin/select2/select2-bootstrap.css" rel="stylesheet" />
        <script src="<?= base_url() ?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
        <!-- CSS -->
        <link href="<?=$baseUrl?>assets/css/admin/app_1.min.css?<?php echo filemtime('assets/css/admin/app_1.min.css'); ?>" rel="stylesheet">
        <link href="<?=$baseUrl?>assets/css/admin/app_2.min.css?<?php echo filemtime('assets/css/admin/app_2.min.css'); ?>" rel="stylesheet">
        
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

        <!-- <?php // $this->load->view('prestadores/header'); ?> -->
        <section id="">
            <section id="">
                <div class="body">
                    <?php $this->load->view('alunos/alert'); ?>
                    <?php $this->load->view($view); ?>
                </div>
            </section>

        </section> <!-- /container -->

        <div id="loadCompleto" style="display:none;background: #ffffff8a; position: absolute; width: 100%; height: 100%; top: 0px; left: 0px; z-index: 9999; text-align: center;">
            <!-- DIVS PARA FUNCIONAR O GIF -->
            <div style="position: fixed; text-align:center; left: 50%; transform: translateX(-50%); margin-top:9%;">
            <div class="loadingio-spinner-dual-ring-0r6kmh4jw6k"><div class="ldio-49yik66bs38">
                <div></div>
                    <div>
                        <div></div>
                    </div>
                </div>
                </div>
            </div>
        </div>
        

        <!-- <?php $this->load->view('footer'); ?> -->


        <!-- Older IE warning message -->
        <!--[if lt IE 9]>
            <div class="ie-warning">
                <h1 class="c-white">Aviso!!</h1>
                <p>Seu browser é um browser antigo. Funcionalidades neste adminstrador não irão funcionar, por favor atualize seu browser para uma versão mais nova.</p>
                <div class="iew-container">
                    <ul class="iew-download">
                        <li>
                            <a href="http://www.google.com/chrome/">
                                <img src="assets/img/browsers/chrome.png" alt="">
                                <div>Chrome</div>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.mozilla.org/en-US/firefox/new/">
                                <img src="assets/img/browsers/firefox.png" alt="">
                                <div>Firefox</div>
                            </a>
                        </li>
                        <li>
                            <a href="http://www.opera.com">
                                <img src="assets/img/browsers/opera.png" alt="">
                                <div>Opera</div>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.apple.com/safari/">
                                <img src="assets/img/browsers/safari.png" alt="">
                                <div>Safari</div>
                            </a>
                        </li>
                        <li>
                            <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                                <img src="assets/img/browsers/ie.png" alt="">
                                <div>IE (Novo)</div>
                            </a>
                        </li>
                    </ul>
                </div>
                <p>Desculpe o incoveniente!</p>
            </div>
        <![endif]-->


        <script>
          var baseUrl = '<?=$baseUrl?>';
          var adminBaseUrl = '<?=$adminBaseUrl?>';

          <?php if ($this->module): ?>
            var moduleUrl = '<?=$this->module->getUrl()?>';
          <?php endif ?>

          <?php /*
            var empresa_id = null;
          <?php if($this->user): ?>
            empresa_id = '<?=$this->user->getEmpresa()->getId()?>';
          <?php endif ?>

          */?>
             
        </script>


        <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

        <script src="<?=$baseUrl?>assets/js/admin/fileuploader.js"></script>
        <script src="<?=$baseUrl?>assets/js/admin/jquery-ui.custom.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/sparklines/jquery.sparkline.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery.easy-pie-chart/dist/jquery.easypiechart.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/moment/min/moment.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/bootstrap-select/dist/js/bootstrap-select.js"></script>
        <script src="<?=$baseUrl?>assets/js/admin/jquery.chained.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>

        <script src="<?=$baseUrl?>assets/vendor/bower_components/fullcalendar/dist/fullcalendar.min.js "></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/simpleWeather/jquery.simpleWeather.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/Waves/dist/waves.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bootstrap-growl/bootstrap-growl.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bootgrid/jquery.bootgrid.updated.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/sweetalert/dist/sweetalert.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/autosize/dist/autosize.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery-validation/dist/jquery.validate.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/input-mask/input-mask.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/fileinput/fileinput.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/farbtastic/farbtastic.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/bower_components/eonasdan-bootstrap-datetimepicker/build/js/bootstrap-datetimepicker.min.js"></script>

      
        
        
        <script src="<?=$baseUrl?>assets/vendor/flot/jquery.flot.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/flot/jquery.flot.resize.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/flot/jquery.flot.pie.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/flot-orderBars/js/jquery.flot.orderBars.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/flot.curvedlines/curvedLines.js"></script>                         
        <script src="<?=$baseUrl?>assets/vendor/flot-orderBars/js/jquery.flot.orderBars.js"></script>

        <script src="<?=$baseUrl?>assets/js/admin/select2/select2.min.js"></script>
        <script src="<?=$baseUrl?>assets/vendor/summernote/dist/summernote-updated.min.js"></script>
        <script src="<?=$baseUrl?>assets/js/admin/tinymce/js/tinymce/tinymce.min.js"></script>
        <script src="https://js.pusher.com/4.2/pusher.min.js"></script>

        <script src="<?=$baseUrl?>assets/js/admin/app.min.js?<?php echo filemtime('assets/js/admin/app.min.js'); ?>"></script>
    </body>
</html>