<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url()?>assets/vendor/bower_components/font-awesome/css/font-awesome.min.css">
    <script type="text/javascript" src="<?=$baseUrl?>assets/js/plugins.min.js?<?php echo filemtime('assets/js/plugins.min.js'); ?>"></script>      
    <script type="text/javascript" src="<?=$baseUrl?>assets/js/script.min.js?<?php echo filemtime('assets/js/script.min.js'); ?>"></script>
    <script src="<?=$baseUrl?>assets/vendor/fileinput/fileinput.min.js"></script>
    <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
</head>

<div class="container">
    <?php if (isset($message) && $message["message"] !== null): ?>
        <div class="alert alert-warning animated zoomInDown  error-login" style=" background-color: #30466A;" role="alert"><?=$message["message"]?></div>
    <?php endif ?>
    
    <?php if (isset($mensagem) && $mensagem != null): ?>
        <div class="alert alert-warning animated zoomInDown  error-login" style=" background-color: #30466A;" role="alert"><?=$mensagem?></div>
    <?php endif ?>
</div>
<!-- Container com mensagem sobre localização do arquivo salvo -->
<?php if (isset($message) && $message["class"] == "success"): ?>
  <div class="container">
      <div class="col-md-12">
        <strong>Arquivo salvo em: </strong><a href="<?= GTS_CONFIG_ENV['url_salesforce']?>lightning/r/Lead/<?= $id_sales ?>/view" target="_blank">Credenciamento</a>
        <br>
        <strong>ID do Arquivo: </strong><a href="<?= GTS_CONFIG_ENV['url_salesforce']?>lightning/r/Documentos__c/<?= $id_doc ?>/view" target="_blank"><?= $id_doc ?></a>
      </div>
      <br>
      <button type="button" class="btn btn-primary waves-effect button-style" style="background-color:<?= GTS_CONFIG_ENV['primary_color'] ?>; color: #FFF;" onclick="window.location.href='<?= base_url() ?>upload?user=<?= GTS_CONFIG_ENV['iframe_user'] ?>&token=<?= GTS_CONFIG_ENV['iframe_token'] ?>&id=<?= $id_sales ?>'">
        Enviar outro arquivo
      </button>
  </div>
<?php endif ?>

<style>
  .cd-nav-trigger{
    display: none;
  }
</style>