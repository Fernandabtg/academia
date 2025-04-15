<?php

?>
<div class="box-documentos">
  <?php foreach ($tiposDocumentos as $key => $value) : ?>
    <?php
    $this->load->view('prestadores/anexos/index', [
      'document' => [
        'nome' => $value->getTitulo(),
        'tipoDocumentoId' => $value->getId(),
        'expedicao_required' => $value->getExpedicaoRequired(), //
        'facultativo' => $value->getFacultativo(),
      ],
    ]);
    ?>
  <?php endforeach; ?>

  <div class="col-md-6 other-file" style="display:none">
    <input type="hidden" id="tipoOutroArquivo0" name="tipoOutroArquivo0" value="0" />
    <div class="form-group fg-line">
      <p class="f-500 c-black m-b-20"><span class="nome">Outro arquivo</span> <span class="count">0</span></p>
      <!-- <div class="form-group fg-line">
        <label for="title">Data de Expedição</label>
        <input type="text" class="form-control input-sm data_nascimento  dataAjustada date-picker somenteNumeros" id="dt_expedicao_OutroArquivo0" name="dt_expedicao_OutroArquivo0" value=""  style="width: 60%;margin-left: 20%;text-align:center;">
      </div> -->
      <div class="p-0 fileinput fileinput-new" data-provides="fileinput">
        <div class="fileinput-preview thumbnail" data-trigger="fileinput">
          <img id="outroArquivo0" src="">
        </div>

        <div class="text-center">
          <span class="btn btn-info btn-file" style="background-color:<?= GTS_CONFIG_ENV['secondary_color'] ?>; color: #FFF; position: initial;">
            <span class=" fileLab">Selecionar arquivo</span>
            <input type="file" name="outroArquivo0" id="outroArquivo0" class="arquivo_change" nomeArquivo="Outro arquivo 0">
          </span>
          <a href="#" class=" btnRemover btn btn-danger fileinput-exists removerImg" data-dismiss="fileinput">Remover</a>
        </div>
      </div>
    </div>
  </div>

  <?php for ($i = 1; $i <= 15; $i++) : ?>
    <?php if (empty($prestador) || !($arquivo = $prestador->getArquivoDoc("outroArquivo$i"))) : ?>
    <?php else : ?>
      <?php $documento = $prestador->getArquivoObject("outroArquivo$i"); ?>  
      <?php  if (!isset($documento) || $documento == null || $documento->getCorrecao() || !$prestador->getCredenciamento()->isCorrecao()) : ?>
        <div class="col-md-6 other-file">
          <input type="hidden" id=<?= "tipoOutroArquivo$i" ?> name=<?= "tipoOutroArquivo$i" ?> value="<?= $prestador->getArquivoObject("outroArquivo$i")->getTipoDocumento()->getId() ?>" />
          <div class="form-group fg-line">
            <p class="f-500 c-black m-b-20"> <?= $prestador->getArquivoObject("outroArquivo$i")->getTipoDocumento()->getTitulo() ?> <?= $i ?></p>
            <!-- <div class="form-group fg-line">
              <label for="title">Data de Expedição</label>
              <input type="text" class="form-control input-sm data_nascimento  dataAjustada date-picker somenteNumeros" id="<?= "dt_expedicao_OutroArquivo$i" ?>"  name="<?= "dt_expedicao_OutroArquivo$i" ?>" value="<?= (isset($documento) && $documento->getDataExpedicao() != null) ? $documento->getDataExpedicao()->format('d/m/Y') : ''  ?>" style="width: 60%;margin-left: 20%;text-align:center;">
            </div> -->
            <div class="p-0 fileinput fileinput-new" data-provides="fileinput">
              <div class="fileinput-preview thumbnail" style="display:flex;justify-content:center;align-items:center;<?= isset($documento) && $documento->getExpirado() == true ? "border: 4px solid red" : "" ?>" data-trigger="fileinput">
                <?php
                if ($arquivo != "") {
                  $path_parths = pathinfo($arquivo);
                  $extension = $path_parths['extension'];
                } else {
                  $extension = "";
                }
                ?>
                <?php if ($extension == "pdf") : ?>
                  <div>
                    <?php die() ?>
                    <img id="outroArquivo<?= $i ?>" src="<?= base_url() ?>assets\img\pdficon.png">
                  </div>
                <?php elseif ($extension == "jpg" || $extension == "jpeg" || $extension == "png" || $extension == "gif" || $extension == "jfif" || $extension == "jpe" || $extension == "bmp" || $extension == "svg") : ?>
                  <img id="outroArquivo<?= $i ?>" src="<?= $arquivo ?>">
                <?php elseif ($extension != "") : ?>
                  <img id="outroArquivo<?= $i ?>" src="<?= base_url() ?>assets\img\generic_img.png">
                <?php endif ?>

              </div>

              <div class="text-center">
                <span class="btn btn-info btn-file" style="background-color:<?= GTS_CONFIG_ENV['secondary_color'] ?>; color: #FFF; position: initial;">
                  <span class=" fileLab">Selecionar arquivo</span>
                  <input type="file" name="outroArquivo<?= $i ?>" id="outroArquivo<?= $i ?>" class="arquivo_change" nomeArquivo="Outro arquivo <?= $i ?>">
                </span>
                <a href="#" class="btn btn-danger fileinput-exists removerImg" data-id="<?= $prestador->getArquivoDocUrlCompleta("outroArquivo$i") ?>" style="display:initial" data-dismiss="fileinput">Remover</a>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  <?php endfor; ?>
  <div class="col-md-12" style="display: flex;justify-content: center; margin-bottom: 5px">
    <div class="col-md-6">
      <select class="form-control input-sm selectpicker center" id="tipoDocumento" style="" name="tipoDocumento">
        <option value="">Selecione uma opção</option>
        <?php foreach ($tiposDocumentos as $key => $value) : ?>
          <option value="<?= $value->getTitulo() ?>" data-id="<?= $value->getId() ?>" data-formatado="<?= $value->getNomeFormatado() ?>"><?= $value->getTitulo() ?></option>
        <?php endforeach ?>
      </select>
    </div>
  </div>
  <br>
  <div class="box-categorias col-md-12 m-b-20" style="display: flex;justify-content: center;">
    <div class="btn btn-primary waves-effect button-style" id="adicionar-arquivo" style="background-color:<?= GTS_CONFIG_ENV['primary_color'] ?>; color: #FFF;">
      <i class="zmdi zmdi-plus"></i> Adicionar arquivo
    </div>
  </div>
</div>
<script>
  $('.solicitar-requireds').on('change', function() {
    const tipoPrestador = $('#tipo :selected').text();
    const idEspecializacoes = $('#especialidades').val();
    if(tipoPrestador == 'Bucomaxilo' && idEspecializacoes == '') {
      return;
    }
    solicitaDocsRequired();
    setTimeout(function() {
      addDocEspecial();
    }, 1000);
  });

  $(window).load(function() {
    if($('#tipo').val() != "") {  
      $('#loadCompleto').show();
    }
    setTimeout(function() {
      var idEspecializacoes = $('#especialidades').val();
      var idTipoPrestador = $('#tipo').val();
      if(idTipoPrestador != ""){
        $.when(solicitaDocsRequired()).then(function() {
          setTimeout(function() {
            addDocEspecial();
          }, 1000);
        });        
      }
    }, 1000);
  });


  function solicitaDocsRequired() {
    var idEspecializacoes = $('#especialidades').val();
    var idTipoPrestador = $('#tipo').val();
    var data = new FormData();
    const tipoSelec = $('#tipo :selected').text();
    // if (tipoSelec != 'Médico(a)' && tipoSelec != 'Médico') {
    //   var idEspecializacoes = '';
    // }
    data.append('idEspecializacoes', idEspecializacoes);
    data.append('idTipoPrestador', idTipoPrestador);
    $.ajax({
        url: baseUrl + "Prestador/Main/getRequiredDocuments",
        type: "POST",
        dataType: "json",
        data: data,
        async: true,
        processData: false,
        contentType: false
      })
      .done(function(result) {
     
        limpaArquivos();
       
        const elementos = document.querySelectorAll('.valor-qualificacoes');
          elementos.forEach((elemento) => {
            if(elemento.value != undefined && elemento.value != '') {
              result.data.push('doc_titulo_academico');
            }
          });
    
          const elementosRes = document.querySelectorAll('.valor-residencias');
          elementosRes.forEach((elementoRes) => {
            if(elementoRes.value != undefined && elementoRes.value != '') {
              result.data.push('doc_residencia_medica_frente_verso');
            }
          });

        adicionarClasseRequired(result.data);
      })
      .fail(function() {})
      .always(function() {
        $('#loadCompleto').hide();
      });
  }

  function limpaArquivos() {
    // seleciona todos os inputs do tipo "file"
    const fileInputs = $('input[type="file"]');
    const divsDocs = $('.divDocs');

    // percorre todos os inputs e modifica as propriedades
    fileInputs.each(function() {
      const inputName = $(this).attr('name');
        labelTitulo = 'doc_titulo_academico';
        labelResid = 'doc_residencia_medica_frente_verso';
        
      if (labelResid.startsWith(inputName) && labelTitulo.startsWith(inputName)) {
        $(this).removeClass('required');
      }
    });
    divsDocs.each(function() {
      const divName = $(this).attr('name');
      labelTitulo = 'doc_titulo_academico';
      labelResid = 'doc_residencia_medica_frente_verso';
        
      if (labelResid.startsWith(divName) && labelTitulo.startsWith(divName)) {
        $(this).css('display', 'none');
      }
    });

  }

  function adicionarClasseRequired(arquivosRequired) {
    const tipoSelec = $('#tipo :selected').text();
    const id = $('#idPrestador').val();
    var idEspecializacoes = $('#especialidades').val();
    // seleciona todos os inputs do tipo "file"
    const fileInputs = $('input[type="file"]');
    const divsDocs = $('.divDocs');
    var data = arquivosRequired;
    var docFacultativos = '';
      // percorre todos os inputs e adiciona a classe "required" caso o campo "name" esteja no array
    var data = new FormData();
    data.append('arquivosRequired', arquivosRequired);
      $.ajax({
        url: baseUrl + "Prestador/Main/getFacultativoDocuments",
        type: "POST",
        dataType: "json",
        data: data,
        async: true,
        processData: false,
        contentType: false
      })
      .done(function(result_facult) {   
      var result = result_facult.data;
      docFacultativos = result.split(",");
      var dataPost = {
            "arquivosRequired": arquivosRequired,
            "docsFacultativos": docFacultativos
        };
        var data_json = JSON.stringify(dataPost);
        if (id == '') {
          if (tipoSelec != 'Médico' || (tipoSelec == 'Médico' && idEspecializacoes != '')) {
            $.ajax({
              url: baseUrl + "Prestador/Main/getNomeDocuments",
              type: "POST",
              dataType: "json",
              data: data_json,
            }).done(function(result) {
              var result = result.data;
              nomeDocs = result.split(",");
  
              var nomeObrigatorios = [];
              var ocorrencias_obg = {};
              for (var i = 0; i < nomeDocs.length; i++) {
                var elemento = nomeDocs[i];
                if (!ocorrencias_obg[elemento]) {
                  ocorrencias_obg[elemento] = 1;
                } else {
                  ocorrencias_obg[elemento]++;
                }
              }
              for (var elemento in ocorrencias_obg) {
                 if (elemento != 'Título acadêmico' && elemento != 'Residência Médica (Frente e verso)') {
                    if (ocorrencias_obg[elemento] === 1) {
                      nomeObrigatorios.push(elemento);
                    }
                  } else {
                    for (var i = 0; i < ocorrencias_obg[elemento]; i++ ){
                      nomeObrigatorios.push(elemento + " " + (i+1));
                    }
                  }
              }

              var nomeFacultativos = [];
              var ocorrencias = {};
              for (var i = 0; i < nomeDocs.length; i++) {
                if (nomeDocs[i] != 'Título acadêmico' && nomeDocs[i] != 'Residência Médica (Frente e verso)') {
                  if (ocorrencias[nomeDocs[i]]) {
                    if (ocorrencias[nomeDocs[i]] === 1) {
                      nomeFacultativos.push(nomeDocs[i]);
                    }
                    ocorrencias[nomeDocs[i]]++;
                  } else {
                    ocorrencias[nomeDocs[i]] = 1;
                  }
                }
              }

              var divDocsObg = document.getElementById('docsObrigatorios');
              divDocsObg.innerHTML = '';
              var ul = document.createElement('ul');
              for (var i = 0; i < nomeObrigatorios.length; i++)   {
                var li = document.createElement('li');
                li.textContent = nomeObrigatorios[i];
                ul.appendChild(li);
              }
              divDocsObg.appendChild(ul);
          
              var divDocsModal = document.getElementById('docsFacultativos');
              divDocsModal.innerHTML = '';
              if(nomeFacultativos.length > 0) {
                divDocsModal.innerHTML = '<p> Você também pode inserir os <b> Documentos Facultativos</b>:</p>'
              }
              var ul = document.createElement('ul');
              for (var i = 0; i < nomeFacultativos.length; i++)   {
                var li = document.createElement('li');
                li.textContent = nomeFacultativos[i];
                ul.appendChild(li);
              } 
              divDocsModal.appendChild(ul);
            });
            $('#modalDocs').modal('show');
          }
        }

      fileInputs.each(function() {
        const inputName = $(this).attr('name');
        if (!docFacultativos.includes(inputName)) {
          if (arquivosRequired.includes(inputName) && inputName != 'doc_titulo_academico'  && inputName != 'doc_residencia_medica_frente_verso') {
              $(this).addClass('required');
              $(this).css('display', 'block');
          }
        }
      });

    // percorre todos as divs de files e torna visível
    divsDocs.each(function() {
      const divName = $(this).attr('name');
      if (arquivosRequired.includes(divName) && divName != 'doc_titulo_academico'  && divName != 'doc_residencia_medica_frente_verso') {
        $(this).css('display', 'block');
      }
    });
  });
  }

  $('.tituloEspecialista').on('change', function() {
    addDocEspecial();
  });
  // $('#residencia_medica').on('change', function() {
  //   addDocEspecial();
  // });

  function addDocEspecial() {
    const divsDocs = $('.divDocs');
    
    if($('#tituloEspecialista').val() == 'true') {
      var docEspecialista = true;      
    }else {
      var docEspecialista = false;
    }
    // if($("#residencia_medica").val() == 'Sim' || $("#residencia_medica").val() == 'Cursando') {
    //   var docResidencia = true;
    // }else{
    //   var docResidencia = false;
    // }
    // percorre todos as divs de files e torna visível
    divsDocs.each(function() {
      const divName = $(this).attr('name');
      if (divName == 'doc_titulo_especialista_frente_verso') {
        if(docEspecialista) {
          $(this).css('display', 'block');
          $(this).addClass('required');
        }else{
          $(this).css('display', 'none');
          $(this).removeClass('required');
        }
      }
      // if (divName == 'doc_residencia_medica_frente_verso') {
      //   if(docResidencia) {
      //     $(this).css('display', 'block');
      //     $(this).addClass('required');
      //   }else{
      //     $(this).css('display', 'none');
      //     $(this).removeClass('required');
      //   }
      // }
    });
  }

</script>