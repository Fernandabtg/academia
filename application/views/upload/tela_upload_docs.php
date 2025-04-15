<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url()?>assets/vendor/bower_components/font-awesome/css/font-awesome.min.css">
    <script type="text/javascript" src="<?=$baseUrl?>assets/js/plugins.min.js?<?php echo filemtime('assets/js/plugins.min.js'); ?>"></script>      
    <script type="text/javascript" src="<?=$baseUrl?>assets/js/script.min.js?<?php echo filemtime('assets/js/script.min.js'); ?>"></script>
    <script src="<?=$baseUrl?>assets/vendor/fileinput/fileinput.min.js"></script>
    <script src="<?=$baseUrl?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>

</head>
<div class="container">
    <?php if (isset($message) && $message["message"] !== null): ?>
        <div class="alert alert-warning animated zoomInDown  error-login" style=" background-color: #30466A;" role="alert"><?=$message["message"]?></div>
    <?php endif ?>
    
    <?php if (isset($mensagem) && $mensagem != null): ?>
        <div class="alert alert-warning animated zoomInDown  error-login" style=" background-color: #30466A;" role="alert"><?=$mensagem?></div>
    <?php endif ?> 
</div>
<div class="other-file flex-box" id="iframe">
  <form role="form" id="formIframeDoc" action="<?= base_url() ?>upload/doc-form" method="POST" enctype="multipart/form-data">

    <div class="col-md-12" style="display: flex;justify-content: center; margin-top: 20px; width: 100%;">    
        <select class="form-control input-sm selectpicker center" id="tipoDocumento" style="" name="tipoDocumento" <?= isset($documento) ? "disabled" : "" ?> >
          <option value="">Selecione uma opção</option>
          <?php foreach ($tiposDocumentos as $key => $value) : ?>
            <option value="<?= $value->getNomeFormatado() ?>" <?= isset($documento) && $documento->getTipoDocumento()->getId() == $value->getId() ? "selected" : "" ?> data-id="<?= $value->getId() ?>" data-formatado="<?= $value->getNomeFormatado() ?>"><?= $value->getTitulo() ?></option>
          <?php endforeach ?>
        </select>    
    </div>
    <br>
      <input type="hidden" id="tipoOutroArquivo0" name="tipoOutroArquivo0" value="0" />
      <input type="hidden" id="id_sales" name="id_sales" value="<?= $id_sales ?>" />
      <input type="hidden" id="idDoc" name="idDoc" value="<?= isset($documento) ? $documento->getId() : "" ?>" />
      <div class="clearfix"></div>
      <div class="form-group fg-line">
        <div class="p-0 fileinput fileinput-new div-input" data-provides="fileinput" hidden>
          <div class="fileinput-preview thumbnail" id="input-arquivo" data-trigger="fileinput">
            <img src="<?= isset($documento) ? $documento->getUrlCompleta() : ""?>">
          </div>

          <div class="text-center">
            <span class="btn btn-info btn-file" style="background-color:<?= GTS_CONFIG_ENV['secondary_color'] ?>; color: #FFF; position: initial;">
              <span class=" fileLab">Selecionar arquivo</span>
              <input type="file" name="outroArquivo0" required id="outroArquivo0" class="arquivo_change" nomeArquivo="Outro arquivo 0">
            </span>
          </div>
        </div>
      </div>  
    
    <a href="#" class=" btnRemover btn btn-danger fileinput-exists removerImg" style="display:none;" data-dismiss="fileinput">Remover</a>

    <div class="box-categorias col-md-12 m-t-20 m-b-20">
      <button type="submit" class="btn btn-primary waves-effect button-style" style="background-color:<?= GTS_CONFIG_ENV['primary_color'] ?>; color: #FFF;">
        Enviar Arquivo
      </button>
    </div>
  </form>
</div>

<style>
    .cd-nav-trigger {
        display: none;
    }

    .other-file {
      /* margin: 50px;  */
      background: #FFF; 
      display: flex;
      width: 30em;
      flex-direction: column;
      align-items: center; 
      border: 1px solid <?= GTS_CONFIG_ENV['primary_color']?>; 
      border-radius: 20px; 
      border-bottom-right-radius: 20px;
      justify-content: center;
    }

    .form-control {
      width: 100% !important;
      font-family: inherit !important;
    }

    .form-group {
      margin-bottom: 0px !important;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .fileinput {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-top: 10px;
    }

    .fileinput {
      margin-bottom: 10px !important;
    }

    .container-principal {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }
    
    #iframe {
      width: 80%;
      height: 30em;
      margin-top: 10%;
      display: flex;
      justify-content: flex-start;
    }

    @media(max-width: 500px) {
      #iframe {
        width: 80%;
        height: 100%;
        margin-top: 10%;
        display: flex;
        justify-content: flex-start;
      }

      .select2-container, .select2-hidden-accessible {
        width: 80% !important;
      }
      
    }
    
</style>

<script>
    $('.arquivo_change').change(function() {
        var nomeArquivo = $(this).attr('nomeArquivo');
        var id = $(this).attr('id');
        var file = $(this)[0].files[0];
        var reader = new FileReader();
        if($('.arquivo_change').val() == '') {
            $('.removerImg').hide();
        }
        reader.onload = function(e) {
            $('.removerImg').show();
        }
        reader.readAsDataURL(file);
    });
    
    $('.removerImg').click(function() {
        document.getElementById('input-arquivo').getElementsByTagName('img')[0].setAttribute('src', '');
        $('.arquivo_change').val('');
        $('.removerImg').hide();
    });

    $(document).ready(function() {
      abrirInput();
      $('select[id="tipoDocumento"]').select2();
      $('#tipoDocumento').change(function() {
        abrirInput();
      });
    });

    function abrirInput() {
      const tipoDocumento = $('select[id="tipoDocumento"]').val();
      const id = $('select[id="tipoDocumento"] option:selected').attr('data-id');
      if(tipoDocumento != ""){
        $('.arquivo_change').attr('name', tipoDocumento);
        $('input[id="tipoOutroArquivo0"]').val(id);
        console.log('teste');
        $('.div-input').removeAttr('hidden');
      }else{
        $('.div-input').attr('hidden', 'hidden');
      }
    };
</script>