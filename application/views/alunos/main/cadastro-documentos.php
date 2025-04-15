<?php

?>
<div class="box-documentos">
  <?php foreach ($tiposDocumentos as $key => $value) : ?>
    <?php
    $this->load->view('prestadores/anexos/cadastro', [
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
    <div class="fg-line">
      <p class="f-500 c-black m-b-20 text-center" style="margin-bottom: 5px !important;"><span class="nome">Outro arquivo</span> <span class="count">0</span></p>
        <div class="p-0 fileinput fileinput-new" data-provides="fileinput">
          <div class="fileinput-new" style="height: 170px; width: 250px;">
            <div class="btn btn-file">
              <img class="icon-file" src="<?= $baseUrl ?>assets/img/icons/ICONE-PORTAL_2.svg" style="height: 30px;margin: 20px;">
              <p style="text-transform: math-auto;color:<?= GTS_CONFIG_ENV['primary_color'] ?>">Selecione o arquivo PNG,<br/> JPG ou PDF.</p>
              <input type="file" name="outroArquivo0" id="outroArquivo0" class="arquivo_change" nomeArquivo="Outro arquivo 0">
            </div>
              <label style="margin: 12px;color:<?= GTS_CONFIG_ENV['secondary_color'] ?>"> Clique para selecionar o arquivo. </label>
          </div>
            <div id="file-prev"class="fileinput-exists" style="width: 100%;">
              <div style="display: flex;width: 100%; height: 100%; justify-content: center;align-items: center;">
                <img class="icon-preview" src="<?= $baseUrl ?>assets/img/icons/ICONE-PORTAL_3.svg" style="height: 30px;margin: 20px;">
                <a class="col-md-8 f-500 c-black" style="display:flex; width: 150px; height: 100%; margin-right: 10px; align-items: center; justify-content: center;text-align: center;text-decoration: underline;"><span class="nome">Outro arquivo</span></a>
                <div onclick="ModalDoc(this)" class="fileinput-preview thumbnail fileinput-exists" style="color: transparent;"></div>
                  <a href="#" class="btn btnRemover fileinput-exists removerImg" data-dismiss="fileinput" style="margin-top: -30px;">
                    <i class="fa fa-times" style="margin-right: 10px;margin-top: 3px;color: #a5a5a5;"></i>
                  </a>
              </div>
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
            <div class="fg-line">   
              <p class="f-500 c-black m-b-20 text-center" style="margin-bottom: 5px !important;"> <?= $prestador->getArquivoObject("outroArquivo$i")->getTipoDocumento()->getTitulo() ?> <?= $i ?></p>

              <div class="p-0 fileinput fileinput-<?= empty($prestador) || (!empty($prestador) && $arquivo == '') ? 'new' : 'exists' ?>" data-provides="fileinput">
                    <div class="fileinput-new" style="height: 170px; width: 250px;">
                        <div class="btn btn-file">
                            <img class="icon-file" src="<?= $baseUrl ?>assets/img/icons/ICONE-PORTAL_2.svg" style="height: 30px;margin: 20px;">
                            <p style="text-transform: math-auto;color:<?= GTS_CONFIG_ENV['primary_color'] ?>">Selecione o arquivo PNG,<br/> JPG ou PDF.</p>
                            <input type="file" name="outroArquivo<?= $i ?>" id="outroArquivo<?= $i ?>" class="arquivo_change" nomeArquivo="Outro arquivo <?= $i ?>">
                        </div>
                        <label style="margin: 12px;color:<?= GTS_CONFIG_ENV['secondary_color'] ?>"> Clique para selecionar o arquivo. </label>
                    </div>
                    <div id="file-prev" class="fileinput-exists" style="width: 100%;">
                      <div style="display: flex;width: 100%; height: 100%; justify-content: center;align-items: center;">
                        <img class="icon-preview" src="<?= $baseUrl ?>assets/img/icons/ICONE-PORTAL_3.svg" style="height: 30px;margin: 20px;">
                        <a class="col-md-8 f-500 c-black text-center" style="text-decoration: underline;text-align: center;"> <?= $prestador->getArquivoObject("outroArquivo$i")->getTipoDocumento()->getTitulo() ?></a>      
                            <div id="outroArquivo<?= $i ?>" onclick="ModalDoc(this)" class="fileinput-preview thumbnail fileinput-exists" style="color: transparent;">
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
                        <a href="#" class="btn btnRemover fileinput-exists removerImg" data-dismiss="fileinput" style="margin-top: -30px;">
                          <i class="fa fa-times" style="margin-right: 10px;margin-top: 3px;color: #a5a5a5;" ></i>
                        </a>
                      </div>
                    </div>
                </div>
                </div>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  <?php endfor; ?> 
  
  <div class="clearfix"></div>   
    <div style="border: 1px solid #d7d7d7;border-radius: 10px;margin: 20px;">
      <p style="font-size: 14px; margin: 12px !important;"> Se houver necessidade de enviar mais documentos, <b>selecione o tipo do documento</b> que deseja inserir e clique em <b>'Adicionar Arquivo'</b>.</p>
    </div>
    <div class="col-md-12" style="display: flex;justify-content: center; margin-bottom: 5px">
    <div class="col-md-6 form-group fg-line SelectDocs" style="width: 280px;height: 44px !important;margin-bottom: 5px !important;border:1px solid #d7d7d7;">
      <select class="form-control input-sm selectpicker center" id="tipoDocumento" name="tipoDocumento">
        <option value="">Selecione uma opção</option>
        <?php foreach ($tiposDocumentos as $key => $value) : ?>
          <?php if ($value->getTitulo() !== 'Termo Ética' && $value->getTitulo() !== 'Termo Compliance' ) :?>          
          <option value="<?= $value->getTitulo() ?>" data-id="<?= $value->getId() ?>" data-formatado="<?= $value->getNomeFormatado() ?>"><?= $value->getTitulo() ?></option>
          <?php endif; ?>
        <?php endforeach ?>
      </select>
    </div>
  </div>
  <br>
  <div class="box-categorias col-md-12 m-b-20" style="display: flex;justify-content: center;">
    <div class="btn btn-sync" id="adicionar-arquivo" style="padding: 10px 20px !important;">
      <i class="zmdi zmdi-plus"></i> Adicionar arquivo
    </div>
  </div>
</div>
      <div id="modalDoc" class="modal fade" role="dialog">
        <div class="modal-dialog modalDoC">
          <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-body bodyDoc">
              <h3 style="margin-bottom: 3%;padding-bottom: 4%; border-bottom: 1px solid #d1cece;padding-top: 5%;"> Documento: </h3>
              <div id="img-preview" class="preview-img">
              </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #d1cece;">
              <button type="button" class="btn btnAdd" data-dismiss="modal">Fechar</button>
            </div>
          </div>
        </div>
      </div>

<script>

    function ModalDoc(i) {
    
      var id = i.getAttribute('id');
      var imagemOrigem = document.querySelector('#' + id + ' img');
      var imagemClonada = imagemOrigem.cloneNode(true);
    
      var divDestino = document.getElementById('img-preview');
      divDestino.removeChild(divDestino.firstChild);
      
      divDestino.appendChild(imagemClonada);
      $('#modalDoc').modal('show');
    }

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

        // retirando os docs que são exibidos a partir dos inputs
        var removTitulo = result.data.indexOf('doc_titulo_academico');
          if (removTitulo !== -1) {
            result.data.splice(removTitulo, 1);
          }
        var removResid = result.data.indexOf('doc_residencia_medica_frente_verso');
          if (removResid !== -1) {
            result.data.splice(removResid, 1);
          }
        var removEspec = result.data.indexOf('doc_titulo_especialista_frente_verso');
          if (removEspec !== -1) {
            result.data.splice(removEspec, 1);
          }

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
      labelTitulo = 'doc_titulo_academico_';
      labelResid = 'doc_residencia_medica_frente_verso_';

      $(this).removeClass('required');

      if (inputName.startsWith(labelResid) || inputName.startsWith(labelTitulo)) {
        $(this).remove();
      }
    });
    divsDocs.each(function() {

      const divName = $(this).attr('name');
      labelTitulo = 'doc_titulo_academico_';
      labelResid = 'doc_residencia_medica_frente_verso_';
      
      if (divName.startsWith(labelResid) || divName.startsWith(labelTitulo)) {
        return;       
      }

      $(this).css('display', 'none');      
        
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
  setTimeout(function() {
    verificaDocsCorrecao();
  }, 1000); 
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

  //função para ver se todos os docs para corrigir foram alterados
  const docsCorrec = [];
  function verificaDocsCorrecao() {
    if(<?= isset($prestador) && $prestador->getCredenciamento()->isCorrecao() ? 'true' : 'false' ?> == true) {
      //pega todos .divDocs que estão visíveis
      const fileInputs = $('.divDocs');
      var recusa_vacinacao = 'on';
      if($('#recusa_vacinacao').val() == 'off') {
        recusa_vacinacao = 'off';
      }
      fileInputs.each(function() {
        if($(this).css('display') != 'none') {
          const inputName = $(this).attr('name');
          if(inputName != 'outroArquivo0' && (inputName != 'doc_carteira_vacinacao' &&  recusa_vacinacao == 'on')) {
            docsCorrec.push(inputName);
          }
        }
      });
    }
  }

  $(".arquivo_change").on("change", function() {
    var nomeArquivo = $(this).parent().parent().parent().parent().parent().attr("name");
    const docVacinacao = 'doc_carteira_vacinacao'
    //caso nomeArquivo esteja em docsCorrec, remove
    const index = docsCorrec.indexOf(nomeArquivo);
    if (index > -1) {
      docsCorrec.splice(index, 1);
    }
    if(checkBoxRecusa.prop('checked')){
        docsCorrec = docsCorrec.filter(function(file){
          return file!==docVacinacao
        })
      }
  });

  $('document').ready(function() {
    
    $("#btnCadColab").on("click", function() {
      if(docsCorrec.length > 0) {
        notify('Você precisa corrigir todos documentos antes de continuar!');
        return false;
      }
    });
  });
  
</script>
<style>
    #div-file {
      display: flex;
    }
    .SelectDocs .filter-option-inner-inner {
      text-align: center;
      margin-top: 5px;
    }
    .fileinput-preview {
        border: none;
        background: none !important;
        position: absolute !important;
        cursor: pointer;
        display: inline-block;
        width: 250px !important;
        height: 70px !important;
    }
    .btn-file {
        height: 150px;
        width: 250px;
        border-radius: 15px;
        background: #F3FFFF;
        border: 2px dashed #004953;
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
       filter: invert(96%) sepia(9%) saturate(8653%) hue-rotate(156deg) brightness(53%) contrast(61%);
    }
    .fileinput-preview a {
      width: 250px;
      height: 250px;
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
      margin-top: 0 !important;
      padding: 10px;
      position: initial;
      width: 100%;
      height: 100%;
    }
    
    #img-preview img {
      width: 100%;
      height: 100%;
      max-width: 550px;
      max-height: 500px;
      padding: 3%;
      object-fit: contain;
    }  
    #img-preview {
        display: flex;
        justify-content: center;
    }
    #file-prev {
        background: #f1f1f1;
        margin: 0 !important;
        height: 75px;
        border-radius: 10px;
        border: 1px solid #9d9b9b;
    }
    .fg-line {
      padding: 10px;
    }
</style>