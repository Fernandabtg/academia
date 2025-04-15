<?php

use Entities\Credenciamento;
use Helpers\List_data_helper;
use Entities\Prestador;

/**
 * @var \Entities\Prestador $prestador
 */

$this->load->helper('form');

?>

<head>

</head>

<body>
  <div class="card" style="padding: 3% 10%; margin:0!important;background:<?= GTS_CONFIG_ENV['primary_color'] ?>">
    <div class="card-header" style="background:#FFF;border-radius: 20px;border-bottom-right-radius: 0px; margin-bottom: 20em;">
      <h4 style="margin-bottom:2em;"><i class="<?= $this->module->getFontAwesomeClass() ?>"></i> Cadastrar Prestador</h4>
      <?php if (isset($prestador) && in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DADOS, \Entities\Credenciamento::CORRECAO_DADOS_DOCS, \Entities\Credenciamento::CORRECAO_DOCS])) : ?>
        <div class="row">
          <div class="col-md-12">
            <div class="card correcoes" style="display:block;margin: 2% 13%;margin-bottom: 2em;border-bottom-right-radius: 0!important; border-radius: 10px; padding: 15px">
              <div class="card-header">
                <h2 class="mt40">Alterações Solicitadas</h2>
              </div>
              <div class="card-body" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding-bottom:20px;padding: 5px 25px;">
                <em class="textCenter" style="font-size:18px;word-break:break-all;">Mensagem para solicitação de alteração: <br/>
                <strong style="font-size:19px;color:<?= GTS_CONFIG_ENV['primary_color'] ?>">
                  <?php $mensagemFormatada = str_replace(';', '<br/>', $prestador->getCredenciamento()->getAlteracaoSales()); ?>
                  <?= $mensagemFormatada ?> </strong></em><br><br>
                <em class="textCenter" style="font-size:16px;">Atenciosamente, <?= GTS_CONFIG_ENV["project_name"] ?>. </em><br><br>
              </div>
            </div>
          </div>
        </div>
      <?php endif;  ?>

      <?php if (isset($prestador) && in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::DESATUALIZADO])) : ?>
        <div class="row">
          <div class="col-md-12">
            <div class="card correcoes" style="display:block;margin: 2% 13%;margin-bottom: 2em;border-bottom-right-radius: 0!important; border-radius: 10px; padding: 15px">
              <div class="card-header">
                <h2 class="mt40">Documentos Expirados</h2>
              </div>
              <div class="card-body" style="display: flex; flex-direction: column; align-items: center; padding-bottom:20px;">
                <em class="textCenter" style="font-size:18px;">Ressubmeta os documentos solicitados para continuar com o seu Credenciamento regular.</em><br><br>
                <em class="textCenter" style="font-size:16px;">Atenciosamente, <?= GTS_CONFIG_ENV["project_name"] ?>. </em><br><br>
              </div>
            </div>
          </div>
        </div>
      <?php endif;  ?>

      <span class="obsVermelha" <?= !isset($prestador) || !in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DOCS, \Entities\Credenciamento::DESATUALIZADO]) ? 'style="display: block"' : 'style="display: none"'  ?>>* Campos obrigatórios </span>
      <div class="card-body card-padding">
        <?php if (isset($prestador) && !in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DOCS, \Entities\Credenciamento::DESATUALIZADO])) : ?>
          <form role="form" id="formBenefProp" action="<?= base_url() ?>prestador/cadastrar-form" method="POST" enctype="multipart/form-data">
          <?php else : ?>
            <form role="form" id="formBenefProp" action="<?= base_url() ?>prestador/cadastrar-form" method="POST" enctype="multipart/form-data">
            <?php endif ?>
            <input type="hidden" name="idPrestador" id="idPrestador" value="<?= isset($prestador) ? $prestador->getId() : "" ?>">
            <div class="row" <?= !isset($prestador) || !in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DOCS, \Entities\Credenciamento::DESATUALIZADO]) ? 'style="display: block"' : 'style="display: none"'  ?>>
              <h5 style="margin-bottom:2em;"><i class="fas fa-briefcase"></i> Informações Profissionais</h5>
              <div class="col-md-6 box-categorias" style="display:block">
                <div class="form-group fg-line" style="display:block">
                  <label for="title">Instituições <span class="colorRed">*</span></label>
                  <select class="form-control input-sm selectpicker" id="instituicoes" title="Selecione" name="instituicoes[]" required>
                    <?php foreach ($instituicoes as $key => $value) : ?>
                      <option data-uf="<?= $value->getEstado()?>" value="<?= $value->getId() ?>" <?= isset($prestador) && $prestador->isInstituicao($value->getId()) == $value ? "selected" :  '' ?>><?= $value->getNome() ?></option>
                    <?php endforeach ?>
                  </select>
                </div>
              </div>
              <div class="col-md-3 box-categorias">
                <div class="form-group fg-line">
                  <label for="title">Tipo de Prestador <span class="colorRed">*</span></label>

                  <select class="form-control input-sm selectpicker solicitar-requireds" id="tipo" name="tipo" required>
                    <option value="">Selecione uma opção</option>
                    <?php foreach ($tiposPrestadores as $key => $value) : ?>
                      <option value="<?= $value->getId() ?>" <?= isset($prestador) && $prestador->getTipoPrestador()->getId() == $value->getId() ? "selected" : "" ?>
                      <?= !$value->getDisponivel() && !isset($prestador) ? "disabled" : ""?>
                      ><?= $value->getNome() ?><?= !$value->getDisponivel() && !isset($prestador) ? "- Temporariamente Indisponível" : ""?></option>                    <?php endforeach ?>
                  </select>
                </div>
              </div>
              <div class="col-md-3 box-categorias">
                <div class="form-group fg-line">
                  <label for="title">Prestador Eventual?</label>
                  <select class="form-control input-sm selectpicker" id="provisorio" name="provisorio" required>
                    <option value="Não" <?= isset($prestador) && $prestador->getProvisorio() == false ? "selected" : "" ?>>Não</option>
                    <option value="Sim" <?= isset($prestador) && $prestador->getProvisorio() == true ? "selected" : "" ?>>Sim</option>                    
                  </select>
                </div>
              </div>
              <div class="col-md-4 conselhoRegional" style="display: none;margin-bottom: -5%;">
                <div class="form-group fg-line">
                  <label id="labelConselho" for="title"><?= isset($prestador) && $prestador->getCRM() ? $prestador->ajustarConselhoRegional() : '' ?> <span <?= isset($prestador) && $prestador->getCRM() ? '' : 'style=display:none;' ?> class="colorRed">*</span></label>
                  <div class="input-container">
                    <input type="text" maxlength="8" class="form-control input-sm validaCRM crm somenteNumeros" name="conselhoRegional" placeholder="Exemplo:12345678" id="conselhoRegional" <?= getRetryInput('conselhoRegional') ?> value="<?= (isset($prestador) && $prestador->getCRM() != null) ? $prestador->getCRM() : null  ?>" required autocomplete="off">
                    <div class="loading-animation" style="display: none;"></div>
                  </div>
                  <span class="error" id="errorCRM" style="color: red; display: none; margin-top: 5px;"></span>
                  <span class="error" id="validCRM" style="color: green; display: none; margin-top: 5px;"></span>
                  <div id="escapeCRMdiv" style="<?= isset($prestador) && $prestador->getEscapeCRM() ? 'display:block; padding-bottom:35px' : 'display:none; padding-bottom:35px' ?>">
                    <input type="hidden" name="escapeCRM" value="0">
                    <input type="checkbox" id="escapeCRM" name="escapeCRM" value="1" <?= isset($prestador) && $prestador->getEscapeCRM() ? "checked" : "" ?>>
                    <span style="font-size: 12px;" id="escapeTxt"></span>
                  </div>
                </div>
              </div>

              <div id="medico" style="display:none">
                <div class="col-md-4 box-categorias">
                  <div class="form-group fg-line">
                    <label for="title">Especialidade Principal: <span class="colorRed">*</span></label>
                    <select class="form-control input-sm selectpicker espec solicitar-requireds" id="especialidades" title="Selecione" name="especializacao">
                      <option value="">Selecione uma opção</option>
                      <?php foreach ($especialidades as $key => $value) : ?>
                        <?php if($value->getDisponivel()) : ?>
                          <option value="<?= $value->getId() ?>" <?= isset($prestador) && $prestador->getEspecializacao()->getId() == $value->getId() ? "selected" : "" ?>><?= $value->getNome() ?></option>
                        <?php else : ?>
                          <option value="<?= $value->getId() ?>" <?= isset($prestador) && $prestador->getEspecializacao()->getId() == $value->getId() ? "selected" : "" ?> disabled><?= $value->getNome() ?> - Temporariamente Indisponível</option>
                        <?php endif; ?>
                      <?php endforeach ?>
                    </select>
                  </div>
                </div>

                <div class="col-md-4 box-categorias">
                  <div class="form-group fg-line">
                    <label for="title">Especialidades (2): </label>
                    <select class="form-control input-sm selectpicker espec" data-live-search="true" id="especialidades2" title="Selecione" name="especializacoes2[]" multiple>
                      <!-- <option value="">Selecione uma opção</option> -->
                      <?php foreach ($especialidades as $key => $value) : ?>
                        <?php if($value->getDisponivel()) : ?>
                          <option value="<?= $value->getId() ?>" <?= isset($prestador) && $prestador->getEspecializacao()->getId() == $value->getId() ? "selected" : "" ?>><?= $value->getNome() ?></option>
                        <?php else : ?>
                          <option value="<?= $value->getId() ?>" <?= isset($prestador) && $prestador->getEspecializacao()->getId() == $value->getId() ? "selected" : "" ?> disabled><?= $value->getNome() ?> - Temporariamente Indisponível</option>
                        <?php endif; ?>
                      <?php endforeach ?>
                    </select>
                  </div>
                </div>
              </div>

              <div class="col-md-4" style="display: none;">
                <div class="form-group fg-line">
                  <label for="title">Vinculado a alguma equipe? <span class="colorRed">*</span></label>
                  <select name="corpoClinico" class="form-control selectpicker input-sm corpoClinico" id="corpoClinico" title="Selecione" <?= getRetryInput('corpoClinico') ?> >
                    <option value="Interno" <?= isset($prestador) && $prestador->getCorpoClinico() == 'Interno' ? "selected" : "" ?>>Interno</option>
                    <option value="Externo" <?= isset($prestador) && $prestador->getCorpoClinico() == 'Externo' ? "selected" : "" ?>>Externo</option>
                    <option value="Interno/Externo" <?= isset($prestador) && $prestador->getCorpoClinico() == 'Interno/Externo' ? "selected" : "" ?>>Interno/Externo</option>
                  </select>
                </div>
              </div>
           
              <div class="col-md-4">
                <div class="form-group fg-line">
                  <label for="title">Possui Título de Especialista? <span class="colorRed">*</span></label>
                  <select name="tituloEspecialista" class="form-control selectpicker input-sm tituloEspecialista" id="tituloEspecialista" title="Selecione" <?= getRetryInput('tituloEspecialista') ?> required>
                    <option value="" hidden></option>
                    <option value="true" <?= isset($prestador) && $prestador->getEspecialista() ? "selected" : '' ?>>Sim</option>
                    <option value="false" <?= isset($prestador) && !$prestador->getEspecialista() ? "selected" : '' ?>>Não</option>
                  </select>
                </div>
              </div>

              <!-- <div id="equipeMedica" style="display:none; padding: 0px">
                <div class="col-md-4">
                  <div class="form-group fg-line">
                    <label for="title">Área de Atuação <span id="asteriscoAreaAtuacao" class="colorRed">*</span></label>
                    <select class="form-control input-sm selectpicker" id="areaDeAtuacao" title="Selecione" name="areaDeAtuacao[]" multiple>

                      <?php foreach (List_data_helper::areaDeAtuacao() as $key => $value) : ?>
                        <?php
                        if (isset($prestador) && $prestador->getAreaAtuacao() != null) {
                          $areaAtuacao = explode(";", $prestador->getAreaAtuacao());
                        } ?>
                        <option value="<?= $value ?>" <?php if (isset($areaAtuacao)) : ?> <?php foreach ($areaAtuacao as $valor) : ?> <?= $valor == $value ? "selected" : ""; ?> <?php endforeach ?> <?php endif ?>> <?= $value ?></option>
                      <?php endforeach ?>
                    </select>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group fg-line">
                    <label for="title"><span id="label_equipe">Gestor da Equipe / Equipe Médica:</span><span id="label_equipe_astrsc" style="display:none" class="colorRed">*</span></label>
                    <input type="text" class="form-control input-sm" maxlength="50" id="gestorEquipeMedica" <?= getRetryInput('gestorEquipeMedica') ?> name="gestorEquipeMedica" value="<?= (isset($prestador) && $prestador->getGestorEquipe() != null) ? $prestador->getGestorEquipe() : null  ?>">
                  </div>
                </div>
              </div> -->

              <div class="col-md-4">
                <div class="form-group fg-line">
                  <label for="title">Faz parte de uma equipe de retaguarda? <span class="colorRed">*</span></label>
                  <select name="eqp_retaguarda" class="form-control selectpicker input-sm eqp_retaguarda" id="eqp_retaguarda" title="Selecione" <?= getRetryInput('eqp_retaguarda') ?> required>
                    <option value="Não" <?= isset($prestador) && $prestador->getEqpRetaguarda() == false ? "selected" : '' ?>>Não</option>
                    <option value="Sim" <?= isset($prestador) && $prestador->getEqpRetaguarda() == true ? "selected" : '' ?>>Sim</option>
                  </select>
                </div>
              </div>

              <div class="col-md-4" id="div_desc_eqp_retaguarda" style="display:none">
                <div class="form-group fg-line">
                  <label for="title">Descrição da Equipe: <span class="colorRed">*</span></label>
                  <input type="text" class="form-control input-sm" maxlength="50" id="desc_eqp_retaguarda" <?= getRetryInput('desc_eqp_retaguarda') ?> name="desc_eqp_retaguarda" value="<?= (isset($prestador) && $prestador->getDescEqpRetaguarda() != null) ? $prestador->getDescEqpRetaguarda() : null  ?>">
                </div>
              </div>

              <div id="pediatraNeo" style="display:none">
                <div class="col-md-4">
                  <div class="form-group fg-line">
                    <label for="reanimacaoNeonatal">Curso de Reanimação Neonatal <span class="colorRed">*</span></label><br />
                    <input type="radio" id="reanimacaoNeonatal" name="reanimacaoNeonatal" value="true" <?= (isset($prestador) && $prestador->getReanimacaoNeonatal() == true) ? "checked" : "" ?>>
                    <label for="reanimacaoNeonatal">Sim</label>
                    <input type="radio" id="reanimacaoNeonatal" name="reanimacaoNeonatal" value="false" onclick="naoReanimacaoNeo()" <?= (isset($prestador) && $prestador->getReanimacaoNeonatal() == false) ? "checked" : "" ?>>
                    <label for="reanimacaoNeonatal">Não</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group fg-line">
                    <label for="title">Equipe obstétrica</label>
                    <input type="text" maxlength="60" id="equipe_obstetrica" class="form-control input-sm" onkeypress="return ApenasLetras(event,this);" name="equipe_obstetrica" <?= getRetryInput('equipe_obstetrica') ?> value="<?= (isset($prestador) && $prestador->getEquipeObstetrica() != null) ? $prestador->getEquipeObstetrica() : null  ?>">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group fg-line">
                    <label for="title">Locais de trabalho <span class="colorRed">*</span></label>
                    <input type="text" maxlength="60" id="locais_trabalho" class="form-control input-sm" onkeypress="return ApenasLetras(event,this);" name="locais_trabalho" <?= getRetryInput('locais_trabalho') ?> value="<?= (isset($prestador) && $prestador->getLocaisTrabalho() != null) ? $prestador->getLocaisTrabalho() : null  ?>">
                  </div>
                </div>
              </div>

              <div class="clearfix"></div>
              <h5 style="margin-bottom:2em;"><i class="fas fa-user"></i> Informações Pessoais</h5>
              <div class="col-md-6">
                <div class="form-group fg-line">
                  <label for="title">Nome Completo <span class="colorRed">*</span></label>
                  <input type="text" maxlength="60" id="name" class="form-control input-sm validarNome" placeholder="Nome completo do prestador" onkeypress="return ApenasLetras(event,this);" name="name" <?= getRetryInput('name') ?> required value="<?= (isset($prestador) && $prestador->getName() != null) ?   $prestador->getName() : (isset($old_post) ? $old_post['name'] : null) ?>">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group fg-line">
                  <label for="title">Nome do Crachá <span class="colorRed">*</span></label>
                  <input type="text" maxlength="60" id="name_cracha" class="form-control input-sm validarNome" placeholder="Nome do Crachá" onkeypress="return ApenasLetras(event,this);" name="name_cracha" <?= getRetryInput('name_cracha') ?> required value="<?= (isset($prestador) && $prestador->getNameCracha() != null) ? $prestador->getNameCracha() : (isset($old_post) ? $old_post['name_cracha'] : null)  ?>">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group fg-line">
                  <label id="labelCpf" for="title">CPF <span class="colorRed">*</span></label>
                  <input type="text" maxlength="11" <?= (isset($prestador) && $prestador->getCpf() != null) ? "readonly" : "" ?> class="form-control input-sm checaCpf somenteNumeros searchCpfProposta" <?= getRetryInput('cpf') ?> name="cpf" id="cpf" value="<?= isset($prestador) && $prestador->getCpf() != null ? $prestador->getCpf() : (isset($old_post) ? $old_post['cpf'] : '') ?>">
                  <span class="error" id="errorCpfInvalido" style="color: red; display: none; margin-top: 5px;">Cpf inválido.</span>
                </div>
              </div>

              <div class="box-categorias col-md-4">
                <div class="form-group fg-line">
                  <label for="title">Gênero <span class="colorRed">*</span></label>
                  <select name="genero" id="genero" class="form-control selectpicker input-sm" title="Selecione" required>
                    <?php foreach (List_data_helper::listGenero() as $key => $value) : ?>
                      <option value="<?= $key ?>" <?= isset($prestador) && $prestador->getGenderString() == $value ? "selected" : (isset($old_post) && $old_post['genero'] == $key ? "selected" : '') ?>><?= $value ?></option>
                    <?php endforeach ?>
                  </select>
                </div>
              </div>

              <div class="col-md-4 box-categorias">
                <div class="form-group fg-line">
                  <label for="title">Nacionalidade <span class="colorRed">*</span></label>
                  <select class="form-control selectpicker input-sm" name="nacionalidade" required>
                    <option value="">Selecione uma opção</option>
                    <?php foreach (List_data_helper::nacionalidades() as $key => $value) : ?>
                      <option value="<?= $value ?>" <?= isset($prestador) && $prestador->getNacionalidade() == $value ? "selected" : (isset($old_post) && $old_post['nacionalidade'] == $value ? "selected" : '') ?>><?= $value ?></option>
                    <?php endforeach ?>
                  </select>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group fg-line">
                  <label for="title">Data de Nascimento <span class="colorRed">*</span></label>
                  <input type="text" class="form-control input-sm data_nascimento cpfRequired dataAjustada date-picker somenteNumeros" id="dataAjustada" <?= getRetryInput('dtNascimento') ?> required name="dtNascimento" value="<?= (isset($prestador) && $prestador->getDataNascimento() != null) ? $prestador->getDataNascimento()->format('d/m/Y') : (isset($old_post) ? $old_post['dtNascimento'] : '') ?>">
                </div>
              </div>

              <div class="col-md-4 box-categorias" style="display: none;">
                <!-- <div class="form-group fg-line">
                  <label for="title">Estado Civil <span class="colorRed">*</span></label>
                  <select name="estadoCivil" class="form-control selectpicker input-sm estadoCivil" >
                    <option value="" selected>Selecione uma opção</option>
                    <?php foreach (List_data_helper::estado_civil() as $key => $value) : ?>
                      <option value="<?= $value ?>" <?= isset($prestador) && $prestador->getEstadoCivil() == $value ? "selected" : '' ?>><?= $value ?></option>
                    <?php endforeach ?>
                  </select>
                </div> -->
              </div>

              <div class="col-md-4">
                <div class="form-group fg-line">
                  <label for="title">Nome da mãe sem abreviatura: </label>
                  <input type="text" maxlength="60" id="nome_mae" class="form-control input-sm validarNome" placeholder="Nome completo da Mãe" onkeypress="return ApenasLetras(event,this);" name="nome_mae" <?= getRetryInput('nome_mae') ?> value="<?= (isset($prestador) && $prestador->getNomeMae() != null) ? $prestador->getNomeMae() : (isset($old_post) ? $old_post['nome_mae'] : null) ?>">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group fg-line">
                  <label for="title">Nome do pai sem abreviatura: </label>
                  <input type="text" maxlength="60" id="nome_pai" class="form-control input-sm validarNome" placeholder="Nome completo do Pai" onkeypress="return ApenasLetras(event,this);" name="nome_pai" <?= getRetryInput('nome_pai') ?> value="<?= (isset($prestador) && $prestador->getNomePai() != null) ? $prestador->getNomePai() : (isset($old_post) ? $old_post['nome_pai'] : null) ?>">
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group fg-line">
                  <label for="title">RG <span class="colorRed">*</span></label>
                  <input type="text" class="form-control input-sm rg somenteNumeros" id="rg" name="rg" oninput="formatarRG(this)" maxlength="12" <?= getRetryInput('rg') ?> value="<?= (isset($prestador) && $prestador->getRg() != null) ? $prestador->getRg() : (isset($old_post) ? $old_post['rg'] : null) ?>">
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group fg-line">
                  <label for="title">Órgão emissor do RG <span class="colorRed">*</span></label>
                  <select name="orgaoEmissor" class="form-control selectpicker input-sm orgaoEmissor" id="orgaoEmissor" <?= getRetryInput('orgaoEmissor') ?>>
                    <option value="" selected>Selecione uma opção</option>
                    <?php foreach (List_data_helper::orgaoEmissor() as $key => $value) : ?>
                      <option value="<?= $key ?>" <?= isset($prestador) && $prestador->getOrgaoEmissorRg() == $key ? "selected" : (isset($old_post) && $old_post['orgaoEmissor'] == $key ? "selected": "") ?>><?= $value ?></option>
                    <?php endforeach ?>
                  </select>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group fg-line">
                  <label for="title">UF emissora do RG </label>
                  <select name="ufEmissor" class="form-control selectpicker input-sm ufEmissor" id="ufEmissor" <?= getRetryInput('ufEmissor') ?>>
                    <option value="" selected>Selecione uma opção</option>
                    <?php foreach (List_data_helper::UF() as $key => $value) : ?>
                      <option value="<?= $value ?>" <?= isset($prestador) && $prestador->getUfEmissor() == $value ? "selected" : (isset($old_post) && $old_post['ufEmissor'] == $key ? "selected": "") ?>><?= $value ?></option>
                    <?php endforeach ?>
                  </select>
                </div>
              </div>

              <div class="col-md-3">
                <div class="form-group fg-line">
                  <label for="title">Data de Expedição do RG </label>
                  <input type="text" class="form-control input-sm date cpfRequired validaData date-picker somenteNumeros" id="dtExpedicaoRG" <?= getRetryInput('dtExpedicaoRG') ?> name="dtExpedicaoRG" value="<?= (isset($prestador) && $prestador->getDataExpedicaoRG() != null) ? $prestador->getDataExpedicaoRG()->format('d/m/Y') : (isset($old_post) ? $old_post['dtExpedicaoRG'] : "") ?>">
                </div>
              </div>

              <div class="clearfix"></div>
              <h5 style="margin-bottom:2em;"><i class="fa fa-book"></i>  Informações Acadêmicas</h5>
              <div class="col-md-4" id="div_graduacao">
                <div class="form-group fg-line">
                  <label for="title"><span id="label_graduacao">Graduação </span><span class="colorRed">*</span></label>
                  <input type="text" maxlength="60" id="graduacao" class="form-control input-sm" name="graduacao" oninput="upperCaseGraduacao()" <?= getRetryInput('graduacao') ?> value="<?= (isset($prestador) && $prestador->getGraduacao() != null) ? $prestador->getGraduacao() : (isset($old_post) ? $old_post['graduacao']: null) ?>" required>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group fg-line">
                  <label for="title">Ano de Formação <span class="colorRed">*</span></label>
                  <input type="text" class="form-control input-sm cpfRequired year-picker validaData somenteNumeros" id="dtFormacao" <?= getRetryInput('dtFormacao') ?> name="dtFormacao" required value="<?= (isset($prestador) && $prestador->getDataFormacao() != null) ? $prestador->getDataFormacao() : (isset($old_post) ? $old_post['dtFormacao'] : null) ?>">
                </div>
              </div>

              <div class="col-md-4" id="div_idioma">
                <div class="form-group fg-line">
                  <label for="title">Idiomas </label>
                  <select class="form-control input-sm selectpicker" id="idiomas" title="Selecione" name="idiomas[]" multiple>
                    <?php foreach (List_data_helper::idiomas() as $key => $value) : ?>
                      <?php
                      if (isset($prestador) && $prestador->getIdiomas() != null) {
                        $idiomas = explode(";", $prestador->getIdiomas());
                      } ?>
                      <option value="<?= $value ?>" <?php if (isset($idiomas)) : ?> <?php foreach ($idiomas as $valor) : ?> <?= $valor == $value ? "selected" : ""; ?> <?php endforeach ?> <?php endif ?>> <?= $value ?></option>
                    <?php endforeach ?>
                  </select>
                </div>
              </div>
              <div class="clearfix"></div>

              <div id="div_residencia" style="display:none">
                <h5 style="margin-bottom: 15px;"><i class="fa fa-medkit"></i> Residências Médicas</h5>
                <input hidden id="residencia-count" value="<?= !empty($prestador) ? count($prestador->getResidencias()) : 1; ?>">
                <?php if (!isset($prestador) || (isset($prestador) && count($prestador->getResidencias()) == 0)) : ?>
                  <div id="div_residencias">
                    <div class="col-md-5">
                      <div class="form-group fg-line" id="div-resid-1">
                        <label for="title">Situação</label>
                        <select name="residencias[]" class="form-control selectpicker valor-residencias input-sm" id="residencia_medica" title="Selecione" <?= getRetryInput('residencia_medica') ?>>
                        <option value="Concluído">Concluído</option>
                          <option value="Cursando">Cursando</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-5" id="div_residencia_txt">
                      <div class="form-group fg-line">
                        <label for="title"><span>Qual residência? </span></label>
                        <input type="text" class="form-control input-sm" maxlength="50" id="residencia_txt" <?= getRetryInput('residencia_txt') ?> value="" name="descricao_resid[]">
                      </div>
                    </div>

                    <div class="col-md-2 div_btns" style="margin-top: 10px;">
                      <button type="button" class="add-button icon-resid" title="Adicionar outra Residência" id="addResidencia"><i class="fas fa-plus"></i></button>
                    </div>
                  </div>
                <?php else : ?>
                  <div id="div_residencias">
                  <?php $primeiraResid = true; ?>
                    <?php foreach ($prestador->getResidencias() as $key => $residencias) : ?>
                     
                      <div id="resid-<?= $key + 1 ?>">
                        <div class="col-md-5">
                          <div class="form-group fg-line">
                            <label for="title">Situação</label>
                            <select name="residencias[]" class="form-control selectpicker valor-residencias input-sm" id="residencia_medica" title="Selecione" <?= getRetryInput('residencia_medica') ?>>
                            <option value="Concluído" <?= isset($prestador) && $residencias->getSituacao() == "Concluído" ? "selected" : "" ?>>Concluído</option>
                              <option value="Cursando" <?= isset($prestador) && $residencias->getSituacao() == "Cursando" ? "selected" : "" ?>>Cursando</option>
                            </select>
                          </div>
                        </div>

                        <div class="col-md-5" id="div_residencia_txt">
                          <div class="form-group fg-line div-desc-resid-1">
                            <label for="title"><span>Qual residência? </span></label>
                            <input type="text" class="form-control input-sm" maxlength="50" id="residencia_txt" <?= getRetryInput('residencia_txt') ?> value="<?= (isset($prestador) && $residencias->getDescricao() != null) ? $residencias->getDescricao() : null ?>" name="descricao_resid[]">
                          </div>
                        </div>

                        <div class="col-md-2 div_btns" style="margin-top: 10px;">
                          <button type="button" class="add-button icon-resid" title="Adicionar outra Residência" onclick="addResidencia(<?= $key + 1 ?>)"><i class="fas fa-plus"></i></button>
                          <?php if ($primeiraResid == false) : ?>
                              <button type="button" class="remove-button icon-resid" title="Remover essa Residência" onclick="removeResidencia(<?= $key + 1 ?>)"><i class="fas fa-times"></i></button>
                            <?php endif; ?>
                          </div>
                          <div class="clearfix"></div>
                      </div>
                      <div class="clearfix"></div>
                      <?php $primeiraResid = false; ?>
                    <?php endforeach ?>
                  </div>
                <?php endif ?>
              </div>

              <div class="clearfix"></div>
              <h5><i class="fa fa-book"></i> Qualificações Acadêmicas</h5>
                <label class="instTitulos">
                    Insira o Título da sua Qualificação Acadêmica e a Descrição do Tema respectivo. Se deseja inserir mais Títulos, utilize o botão de +, e para remover alguma o botão X.
                    Para cada Qualificação será necessário inserir um documento.
                </label>
              <input hidden id="qualif-count" value="<?= !empty($prestador) ? count($prestador->getQualificacoes()) : 1; ?>">
              <?php if (!isset($prestador) || (isset($prestador) && count($prestador->getQualificacoes()) == 0)) :?>
                <div id="div_qualificacoes">
                  <div class="col-md-5">
                    <div class="form-group fg-line" id="div-qualif-1">
                      <label for="title">Título Acadêmico</label>
                      <select class="form-control input-sm selectpicker valor-qualificacoes descRequired" id="qualificacoes" title="Selecione" name="qualificacoes[]">
                        <?php foreach (List_data_helper::qualificacoes() as $key => $value) : ?>
                          <option value="<?= $value ?>"><?= $value ?></option>
                        <?php endforeach ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-5">
                    <div class="form-group fg-line div-desc-qualif-1">
                      <label for="title"><span id="label_descricao_qualif">Descreva o tema</span></label>
                      <input type="text" maxlength="60" id="descricao_qualif" class="form-control input-sm" name="descricao_qualif[]" <?= getRetryInput('descricao_qualif') ?> value="">
                    </div>
                  </div>
                    <div class="col-md-2 div_btns" style="margin-top: 10px;">
                      <button type="button" class="add-button icon-qualif" title="Adicionar outra qualificação" id="addQualificacao"><i class="fas fa-plus"></i></button>
                    </div>
                </div>
              <?php else : ?>
                <div id="div_qualificacoes">
                <?php $primeiraQualif = true; ?>
                  <?php foreach ($prestador->getQualificacoes() as $key => $qualificacoes) : ?>
                    <div id="qualif-<?= $key + 1 ?>">
                      <div class="col-md-5">
                        <div class="form-group fg-line">
                          <label for="title">Título Acadêmico</label>
                          <select class="form-control input-sm selectpicker valor-qualificacoes descRequired" id="qualificacoes" title="Selecione" name="qualificacoes[]">
                            <?php foreach (List_data_helper::qualificacoes() as $value) : ?>
                              <option value="<?= $value ?>" <?= $qualificacoes->getTitulo() == $value ? "selected" : ""; ?>> <?= $value ?></option>
                            <?php endforeach ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-5">
                        <div class="form-group fg-line">
                          <label for="title"><span id="label_descricao_qualif">Descreva o tema</span></label>
                          <input type="text" maxlength="60" id="descricao_qualif" class="form-control input-sm" name="descricao_qualif[]" <?= getRetryInput('descricao_qualif') ?> value="<?= (isset($prestador) && $qualificacoes->getDescricao() != null) ? $qualificacoes->getDescricao() : null  ?>">
                        </div>
                      </div>
                        <div class="col-md-2 div_btns" style="margin-top: 10px;">
                          <button type="button" class="add-button icon-qualif" title="Adicionar outra qualificação" onclick="addQualificacao(<?= $key + 1 ?>)"><i class="fas fa-plus"></i></button>
                          <?php if ($primeiraQualif == false) : ?>
                            <button type="button" class="remove-button icon-qualif" title="Remover essa qualificação" onclick="removeQualificacao(<?= $key + 1 ?>)"><i class="fas fa-times"></i></button>
                          <?php endif; ?>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="clearfix"></div>
                    <?php $primeiraQualif = false; ?>
                  <?php endforeach ?>
                </div>
              <?php endif ?>
              <div class="clearfix"></div>
              <h5 style="margin-bottom:2em;"><i class="fa fa-envelope"></i> Informações de Contato</h5>
              <div class="box-categorias col-md-4">
                <div class="form-group fg-line">
                  <label for="title">Contato Pessoal: <span class="colorRed">*</label>
                  <input type="text" class="form-control input-sm telefone validaTelefone somenteNumeros" oninput="formatarContato(this)" maxlength="15" id="contato_residencial" <?= getRetryInput('contato_residencial') ?> required name="contato_residencial" value="<?= (isset($prestador) && $prestador->getContatoResidencial() != null) ? $prestador->getContatoResidencial() : (isset($old_post) ? $old_post['contato_residencial'] : null) ?>">
                </div>
              </div>

              <div class="box-categorias col-md-4">
                <div class="form-group fg-line">
                  <label for="title">Contato Comercial: </span></label>
                  <input type="text" class="form-control input-sm telefone validaTelefone somenteNumeros" oninput="formatarContato(this)" maxlength="15" id="contato_comercial" <?= getRetryInput('contato_comercial') ?> name="contato_comercial" value="<?= (isset($prestador) && $prestador->getContatoComercial() != null) ? $prestador->getContatoComercial() : (isset($old_post) ? $old_post['contato_comercial'] : null) ?>">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group fg-line">
                  <label id="linkedin" for="title">Linkedin:</label>
                  <input type="text" maxlength="100" placeholder="&#xf08c" class="form-control input-sm fa" name="linkedin" <?= getRetryInput('linkedin') ?> value="<?= (isset($prestador) && $prestador->getUrlLinkedin() != null) ? $prestador->getUrlLinkedin() : (isset($old_post) ? $old_post['linkedin'] : null) ?>">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group fg-line">
                  <label id="lattes" for="title">Nº Currículo Lattes:</label>
                  <input type="text" maxlength="100" class="form-control input-sm fa" placeholder="" name="lattes" <?= getRetryInput('lattes') ?> value="<?= (isset($prestador) && $prestador->getLattes() != null) ? $prestador->getLattes() : (isset($old_post) ? $old_post['lattes'] : null) ?>">
                </div>
              </div>



              <!-- <div class="col-md-4">
                <div class="form-group fg-line">
                  <label for="title">Indicação Médica</label>
                  <input type="text" maxlength="60" id="indicacao_medica" class="form-control input-sm validarNome" placeholder="Nome completo do médico indicador" onkeypress="return ApenasLetras(event,this);" name="indicacao_medica" <?= getRetryInput('indicacao_medica') ?> value="<?= (isset($prestador) && $prestador->getIndicacaoMedica() != null) ? $prestador->getIndicacaoMedica() : null  ?>">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group fg-line">
                  <label for="title">2ª Indicação Médica </span></label>
                  <input type="text" maxlength="60" id="indicacao_medica_2" class="form-control input-sm validarNome" placeholder="Nome completo do médico indicador" onkeypress="return ApenasLetras(event,this);" name="indicacao_medica_2" <?= getRetryInput('indicacao_medica_2') ?> value="<?= (isset($prestador) && $prestador->getIndicacaoMedica2() != null) ? $prestador->getIndicacaoMedica2() : null  ?>">
                </div>
              </div> -->
    
              <div class="col-md-6">
                <div class="form-group fg-line">
                  <label id="labelEmail" for="title">Email Comercial</label>
                  <input type="email" maxlength="100" class="form-control input-sm validaEmail" name="email_comercial" <?= getRetryInput('email_comercial') ?> value="<?= (isset($prestador) && $prestador->getEmailComercial() != null) ? $prestador->getEmailComercial() : (isset($old_post) ? $old_post['email_comercial'] : null) ?>">
                </div>
              </div>

              <!-- <div class="col-md-4" id="2gestor" style="display:none">
                <div class="form-group fg-line">
                  <label for="title">2º Gestor da Equipe:</label>
                  <input type="text" class="form-control input-sm" maxlength="50" id="segGestorEquipeMedica" <?= getRetryInput('segGestorEquipeMedica') ?> name="segGestorEquipeMedica" value="<?= (isset($prestador) && $prestador->getSegGestorEquipe() != null) ? $prestador->getSegGestorEquipe() : null  ?>">
                </div>
              </div> -->
              <div class="clearfix"></div>
              <div class="col-md-6">
                <div class="form-group fg-line">
                  <label id="labelEmail" for="title">Email <span class="colorRed">*</span></label> <span class="info-label" title="Insira um email que ainda não foi utilizado"> (?) </span>
                  <input type="email" maxlength="100" class="form-control input-sm validaEmail confirmarEmail" name="email" id="email" <?= getRetryInput('email') ?> value="<?= (isset($prestador) && $prestador->getEmail() != null) ? $prestador->getEmail() : (isset($old_post) ? $old_post['email'] : null)  ?>">
                  <span class="error" id="emailDuplicado" style="color: red; display: none; margin-top: 5px;"></span>
                  <span class="error" id="emailInvalido" style="color: red; display: none; margin-top: 5px;"></span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group fg-line">
                  <label id="labelEmail" for="title">Confirmar Email <span class="colorRed">*</span></label>
                  <input type="email" maxlength="100" class="form-control input-sm validaEmail confirmarEmail" name="emailConf" id="emailConf" <?= getRetryInput('email') ?> value="<?= (isset($prestador) && $prestador->getEmail() != null) ? $prestador->getEmail() : (isset($old_post) ? $old_post['emailConf'] : null)  ?>">
                  <span class="error" id="EmailsDiferentes" style="color: red; display: none; margin-top: 5px;"></span>
                </div>
              </div>

              <div class="clearfix"></div>
              <?php if (!(isset($prestador) && $prestador->getPassword())) : ?>
                <div class="col-md-6">
                  <label id="labelSenha" for="title">Senha <span class="colorRed">*</span></label>
                  <div class="form-group fg-line" style="display: flex; flex-direction: row-reverse;">
                    <input type="password" id="senha" maxlength="12" class="form-control input-sm validaSenha" name="<?= (isset($prestador) && $prestador->getPassword() == null) ? 'senhaCad' : 'senha' ?>" <?= getRetryInput('senha') ?> value="<?= (isset($prestador) && $prestador->getPassword() != null) ? $prestador->getPassword() : null ?>" required>
                    <i id="olharSenha" class="zmdi zmdi-eye eye"></i>
                  </div>
                  <div class="form-group fg-line" style="width:90%;display: inline-grid;">
                    <span class="error" id="errorSenhaPequena" style="color: red; display: none; margin-top: 5px;"></span>
                    <span class="error" id="errorSenhaMaiuscula" style="color: red; display: none; margin-top: 5px;"></span>
                    <span class="error" id="errorSenhaMinuscula" style="color: red; display: none; margin-top: 5px;"></span>
                    <span class="error" id="errorSenhaNumero" style="color: red; display: none; margin-top: 5px;"></span>
                    <span class="error" id="errorSenhaEspecial" style="color: red; display: none; margin-top: 5px;"></span>
                  </div>
                </div>
              <?php endif; ?>
              <?php if (!(isset($prestador) && $prestador->getPassword())) : ?>
                <div class="col-md-6">
                  <div class="form-group fg-line">
                    <label id="labelSenha" for="title">Repetir Senha <span class="colorRed">*</span></label>
                    <input type="password" id="senhaConf" maxlength="12" class="form-control input-sm validaSenha" name="<?= (isset($prestador) && $prestador->getPassword() == null) ? 'senhaCad' : 'senhaConf' ?>" <?= getRetryInput('senha') ?> value="<?= (isset($prestador) && $prestador->getPassword() != null) ? $prestador->getPassword() : null ?>" required>
                    <span class="error" id="errorSenhaDiferentes" style="color: red; display: none; margin-top: 5px;"></span>
                  </div>
                </div>
              <?php endif; ?>
            </div>

            <div class="card-header margin-top-12x" <?= !isset($prestador) || !in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DOCS, \Entities\Credenciamento::DESATUALIZADO]) ? 'style="display: block"' : 'style="display: none"'  ?>>
              <div class="row">
                <h2><i class="fa fa-home"></i> Endereço residencial </h2>
                <span class="obsVermelha">* Campos obrigatórios </span>
              </div>
            </div>

            <div class="row margin-top-12x" <?= !isset($prestador) || !in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DOCS, \Entities\Credenciamento::DESATUALIZADO]) ? 'style="display: block"' : 'style="display: none"'  ?>>
              <div class="col-md-12">
                <div class="row">
                  <div class="col-md-12" id="enderecoInputs">
                    <?php $this->load->view('prestadores/main/tela_endereco'); ?>
                  </div>

                </div>
              </div>
            </div>

            <div class="card-header margin-top-12x" <?= !isset($prestador) || !in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DOCS, \Entities\Credenciamento::DESATUALIZADO]) ? 'style="display: block"' : 'style="display: none"'  ?>>
              <div class="row">
                <h2><i class="fas fa-building"></i> Endereço comercial </h2>
              </div>
            </div>

            <div class="row margin-top-12x" <?= !isset($prestador) || !in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DOCS, \Entities\Credenciamento::DESATUALIZADO]) ? 'style="display: block"' : 'style="display: none"'  ?>>
              <div class="col-md-12">
                <div class="row">
                  <div class="col-md-12" id="enderecoComercialInputs">
                    <?php $this->load->view('prestadores/main/tela_endereco_com'); ?>
                  </div>
                </div>
              </div>
            </div>

            <div class="row margin-top-12x">
              <div class="card-header">
                <div class="row">
                  <h2><i class="fas fa-file"></i> Anexos de Documentos Necessários </h2>
                  <span class="obsVermelha">* Campos obrigatórios </span>
                </div>
              </div>
            </div>
            <div class="card-anexos" style="display:inline-flex;">
              <div class="row text-center anexos" style="width:70%" <?= !isset($prestador) || $prestador->getCredenciamento()->getStatusCredenciamento() !=  \Entities\Credenciamento::CORRECAO_DADOS ? 'style="display: block"' : 'style="display: none"'  ?>>
                <div class="">
                  <?php $this->load->view('prestadores/main/tela_documentos'); ?>
                </div>
              </div>

              <div class="card-header arrow_box" style="padding: 2%!important;background:#FFF;border-radius: 20px;border-bottom-right-radius: 0px;width:30%;height:50%;border: 1px solid #ff8f8c;margin: 10px;box-shadow: none;">
                <div class="card cardAnexos col-md-4 col-xl-4 " style="width: 100%;box-shadow: none;padding-right:0px; text-align:left; border:none; margin:10px; padding:10px; background:transparent;">
                  <div class="card-body card-alert">
                    <p> <span>Selecione o <strong> tipo do documento </strong> que deseja inserir,
                        depois adicione o seu arquivo</span></p>
                    <p>
                      <strong>Formatos Recomendados: </strong>
                      <span>png, jpeg, jpg, gif, bmp, tiff, svg, webp ou raw.</span><br>
                      <strong>Tamanho Máximo: </strong>
                      <span>10 MB.</span>
                    </p>
                    <p> <span>Envie uma cópia do seu <strong>documento de identificação</strong>(RG, CNH, ou Carteira de
                        Órgão de classe) <strong>legível e completa</strong>(frente e verso)</span></p>

                    <p> <span>Para comprovarmos suas especialidades e escolaridade, envie uma cópia dos seus
                        <strong>certificados e diplomas legíveis</strong> </span></p>
                  </div>
                </div>
              </div>
            </div>
            <div id="div_fotografo" style="text-align:center;display:none;">
              <label class="check_foto" style="margin-left: 2px;">
                <?php $tipoTermo = ['sj', 'sm', 'pmp']; ?>
                <input type="checkbox" class="termo_fotografo" name="termo_fotografo" /><a data-toggle="modal" title="Clique para ler o Termo" data-target="#modalFotografo<?= $tipoTermo[0] ?>">
                  Declaro que estou ciente e de acordo com o Termo de Responsabilidade - <?= GTS_CONFIG_ENV['project_name'] ?>.</a>
              </label><br />
              <label>
                <input type="checkbox" class="termo_fotografo" name="termo_fotografo" /><a data-toggle="modal" title="Clique para ler o Termo" data-target="#modalFotografo<?= $tipoTermo[1] ?>">
                  Declaro que estou ciente e de acordo com o Termo de Responsabilidade - Santa Catarina 2.</a>
              </label><br />
              <label class="check_foto" style="margin-left: 38px;">
                <input type="checkbox" class="termo_fotografo" name="termo_fotografo" /><a data-toggle="modal" title="Clique para ler o Termo" data-target="#modalFotografo<?= $tipoTermo[2] ?>">
                  Declaro que estou ciente e de acordo com o Termo de Responsabilidade - Santa Catarina 3.</a>
              </label>
            </div><br />
            <div style="text-align:center;">
              <label class="check_foto" style="margin-left: -12px;">
                <input type="checkbox" name="termo_consentimento" required <?= isset($prestador) ? "checked" : "" ?> />
                Declaro que estou ciente e de acordo com os Termos de Consentimento.
                <a onclick="modalTermo()"> Ler Termos.</a>
              </label>
            </div>
            <?php foreach ($tipoTermo as $tipo) : ?>
              <div id="modalFotografo<?= $tipo ?>" class="modal fade" role="dialog">
                <div class="modal-dialog modalDoTermo">
                  <div class="modal-content">
                    <div class="modal-body bodyTermo" style="padding: 2% 8% !important;">
                      <?php $this->load->view('prestadores/main/termo-fotografo-' . $tipo); ?>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-default button-style" data-dismiss="modal">Fechar</button>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
            <div id="modalTermos" class="modal fade" role="dialog">
              <div class="modal-dialog modalDoTermo">
                <div class="modal-content">
                  <div class="modal-body bodyTermo">
                    <?php $this->load->view('prestadores/main/termos-consentimento'); ?>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default button-style" data-dismiss="modal">Fechar</button>
                  </div>
                </div>
              </div>
            </div>
            <div id="modalRecusa" class="modal fade" role="dialog">
              <div class="modal-dialog modalDoTermo">
                <div class="modal-content">
                  <div class="modal-body bodyTermo">
                    <?php $this->load->view('prestadores/main/decraracao-recusa-cart-vacina'); ?>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default button-style" style="background-color: <?= GTS_CONFIG_ENV["secondary_color"] ?>; color: #FFF; position: initial!important;" id="recusarEnvioVacina">Concordo</button>
                    <button type="button" class="btn btn-danger button-style" id="voltarRecusa" data-dismiss="modal">Não Concordo</button>
                  </div>
                </div>
              </div>
            </div>
            <div class="row text-center">
              <div class="clearfix"></div>
              <div class="row">
                <?php if (isset($prestador) && $prestador->getCredenciamento()->getStatusCredenciamento() == Entities\Credenciamento::CORRECAO_DOCS) : ?>
                  <button type="submit" class="btn m-t-10 m-l-10 button-style" style="background-color: <?= GTS_CONFIG_ENV["secondary_color"] ?>; color: #FFF;font-size: 18px;" id="btnCadColab">Corrigir </button>
                <?php elseif (isset($prestador) &&  ($prestador->getCredenciamento()->getStatusCredenciamento() == Entities\Credenciamento::CORRECAO_DADOS || $prestador->getCredenciamento()->getStatusCredenciamento() == Entities\Credenciamento::CORRECAO_DADOS_DOCS)) : ?>
                  <button type="submit" class="btn m-t-10 m-l-10 button-style" style="background-color: <?= GTS_CONFIG_ENV["secondary_color"] ?>; color: #FFF;font-size: 18px;" id="btnCadColab">Corrigir </button>
                <?php elseif (isset($prestador) &&  $prestador->getCredenciamento()->getStatusCredenciamento() == Entities\Credenciamento::DESATUALIZADO) : ?>
                  <button type="submit" class="btn m-t-10 m-l-10 button-style" style="background-color: <?= GTS_CONFIG_ENV["secondary_color"] ?>; color: #FFF;font-size: 18px;" id="btnAttColab">Atualizar </button>
                <?php else : ?>
                  <a href="<?= base_url() ?>" class="btn btn-default m-t-10 button-style" style="font-size: 18px;">Voltar</a>
                  <button type="submit" class="btn m-t-10 m-l-10 button-style" style="background-color: <?= GTS_CONFIG_ENV["secondary_color"] ?>; color: #FFF;font-size: 18px;" id="btnCadColab">Cadastrar </button>
                <?php endif; ?>
              </div>
            </div>
            <input value="" name="anexosRemovidos" id="anexosRemovidos" hidden />
            <div id="modalDocs" class="modal fade" role="dialog">
              <div class="modal-dialog modalDocs">
                <div class="modal-content">
                  <div class="modal-body bodyTermo" style="line-height: 1.5;padding-bottom:0!important;">
                    <h2 style="margin-bottom: 3%;padding-bottom: 4%; border-bottom: 1px solid #bbbbbb;"> Sobre a inserção de documentos: </h2>
                    <p style="font-size: 14px;margin-bottom:0;">Para concluir essa etapa do Credenciamento, é necessário estar preparado com os documentos obrigatórios para a inserção.<br />
                      Os <b>Documentos Obrigatórios</b> são:
                    <div id="docsObrigatorios"> </div>
                    <div id="docsFacultativos"> <br /></div>
                    <p> Caso você julgue necessário, pode também inserir <b>Outros Arquivos</b> adicionais através do select com o tipo de documento desejado.</p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default button-style" data-dismiss="modal">Fechar</button>
                  </div>
                </div>
              </div>
            </div>
      </div>
      </form>
    </div>
  </div>
</body>

<script>
  $('#olharSenha').on('click', function() {
    if ($('#senha').attr('type') == 'password') {
      $('#senha').attr('type', 'text');
      $('#senhaConf').attr('type', 'text');
      $('#olharSenha').removeClass('zmdi-eye');
      $('#olharSenha').addClass('zmdi-eye-off');
    } else {
      $('#senha').attr('type', 'password');
      $('#senhaConf').attr('type', 'password');
      $('#olharSenha').removeClass('zmdi-eye-off');
      $('#olharSenha').addClass('zmdi-eye');
    }
  });

  $(document).ready(function() {
    const tipo = $('select[id="tipo"]').val();
    const corpoClinico = $('select[id="corpoClinico"]').val();
    const id = $('#idPrestador').val();
    const crm = $('#crm').val();
    const especialidades = $('select[id="especialidades"]').val();
    const tipoSelec = $('#tipo :selected').text();

    if (tipoSelec == 'Médico(a)' || tipoSelec == 'Médico') {
      $('#medico').show();
      $('.conselhoRegional').show();
    } else if (tipoSelec == 'Fisioterapeuta' || tipoSelec == 'Fonoaudiólogo(a)' ||
      tipoSelec == 'Fisioterapeuta Externo' || tipoSelec == 'Enfermeiro Cordão Umbilical' ||
      tipoSelec == 'Enfermeiro Obstetra Externo' || tipoSelec == 'Obstetriz'  || tipoSelec == 'Bucomaxilo') {
      $('.conselhoRegional').show();
    }

    if (id !== '' && (tipoSelec != 'Médico(a)' || tipoSelec != 'Médico')) {
      $('#especialidades').prop('required', false);
    }
  
    if (tipoSelec == 'Instrumentador(a)') {
      $('#label_equipe').text('Equipe/Nome do Cirurgião: ');
      $("#gestorEquipeMedica").prop('required', true);
      $("#label_equipe_astrsc").show();
    } else {
      $('#label_equipe').text('Gestor da Equipe / Equipe Médica: ');
      $("#gestorEquipeMedica").prop('required', false);
      $("#label_equipe_astrsc").hide();
    }
    
    if($("select[name=eqp_retaguarda]").val() == "Sim"){
      $("#div_desc_eqp_retaguarda").show();
    } else {
      $("#div_desc_eqp_retaguarda").hide();
    }

    if (tipoSelec == 'Fotógrafo') {
      $("#div_fotografo").show();
      $('input[name="termo_fotografo"]').prop('checked', true);
    } else {
      $("#div_fotografo").hide();
      $('.termo_fotografo').prop('required', false);
    }

    setTimeout(function() {
      const corpoClinico = $('select[id="corpoClinico"]').val();
      if (id !== '' && corpoClinico !== '') {
       // $('#equipeMedica').show();
        if (corpoClinico == 'Interno') {
          $('#2gestor').show();
        } else {
          $('#2gestor').hide();
        }
        // buildSelectAreaAtuacao(); Comentado pois já há um build de select no final do solicitar especialidades
      }
    }, 100);
    if (id !== '') {
      if (tipo !== null || tipo !== '') {
      //  solicitarEspecialidades(tipo, id);
      }
    }

    buildInputsRequiredByTipoPrestador(tipoSelec);

    var selectGenero = document.getElementById("genero");
    for (var i = 0; i < selectGenero.options.length; i++) {
      var option = selectGenero.options[i];
      if (option.text == 'Mulher cisgênero') {
        option.textContent = "Mulher cisgênero - Nasceu e se identifica como mulher";
      }
      if (option.text == 'Homem cisgênero') {
        option.textContent = "Homem cisgênero - Nasceu e se identifica como homem";
      }
    }
  });

  $('input[name="recusa_vacinacao"]').ready(function() {
    if ($('input[name="recusa_vacinacao"]').is(':checked')) {
      setTimeout(function() {
        $('input[name="doc_carteira_vacinacao"]').removeClass('required');
      }, 3000);
    }
  });

  $('.validaSenha').on('change paste', function() {
    const id = $('#idPrestador').val();
    const senha = $('input[name="senha"]').val();
    if (id == '') {
      if (validaSenha(senha)) {
        $("#errorSenhaPequena").show();
        $("#errorSenhaMaiuscula").show();
        $("#errorSenhaMinuscula").show();
        $("#errorSenhaNumero").show();
        $("#errorSenhaEspecial").show();
        $("#errorSenhaDiferentes").show();
      }
    }
  });

  $('.confirmarEmail').on('change', function() {

    const email = $('input[name="email"]').val();
    if (!validaEmail(email)) {
      $("#emailInvalido").show();
      $("#emailDuplicado").show();
      $("#EmailsDiferentes").show();
    } else if (email == '') {
      $("#emailInvalido").hide();
      $("#emailDuplicado").hide();
      $("#EmailsDiferentes").hide();
    }

  });

  $('.validaEmail').on('change keyup paste', function() {

    $(this).val($(this).val().toLowerCase());
  });

  $(document).ready(function() {
    const tipoSelec = $('#tipo :selected').text();
    validarTipoPrestador();
    verificaResidencia();
    buildInputsRequiredByTipoPrestador(tipoSelec);
  });
  $('select[id="tipo"]').on('change', function() {
    $('#corpoClinico').val('');
    validarTipoPrestador();
  });
  $('select[id="instituicoes"]').on('change', function() {
    if($('select[id="tipo"]').val() != ''){
      validarTipoPrestador();
    }    
  });

  $('select[id="eqp_retaguarda"]').on('change', function() {
    if($("select[name=eqp_retaguarda]").val() == "Sim"){
      $("#div_desc_eqp_retaguarda").show();
    } else {
      $("#div_desc_eqp_retaguarda").hide();
    }
  });

  function validarTipoPrestador() {
    const tipo = $('select[id="tipo"]').val();
    const tipoSelec = $('#tipo :selected').text();
    var idInstituicao = $('#instituicoes');
    var ufInstituicao = idInstituicao.find(':selected').attr('data-uf');
    var uf = '';
    if(ufInstituicao != undefined){
      uf = " - " + ufInstituicao;
    }
    var corpoClinico = document.getElementById("corpoClinico");
    $('#recusa_vacinacao').prop('checked', false);
    var labelConselho = document.getElementById('labelConselho');
    labelConselho.innerHTML = '';
    switch (tipoSelec) {
      case 'Médico(a)':
      case 'Médico':
        labelConselho.innerHTML = 'CRM' + uf + ' (Conselho Regional de Medicina) <span class="colorRed">*</span>';
        $(".conselhoRegional").show();
        $('#conselhoRegional').prop('required', true);
        break;
        case 'Bucomaxilo':
        labelConselho.innerHTML = 'CRO' + uf + ' (Conselho Regional de Odontologia) <span class="colorRed">*</span>';
        $(".conselhoRegional").show();
        $('#conselhoRegional').prop('required', true);
        break;
      // case 'Fisioterapeuta':
      // case 'Fisioterapeuta Externo':
      //   labelConselho.innerHTML = 'CREFITO (Conselho Regional de Fisioterapia e Terapia Ocupacional) <span class="colorRed">*</span>';
      //   $(".conselhoRegional").show();
      //   $('#conselhoRegional').prop('required', true);
      //   break;
      // case 'Fonoaudiólogo(a)':
      //   labelConselho.innerHTML = 'CRF (Conselho Regional de Fonoaudiologia) <span class="colorRed">*</span>';
      //   $(".conselhoRegional").show();
      //   $('#conselhoRegional').prop('required', true);
      //   break;
      // case 'Psicólogo':
      //   labelConselho.innerHTML = 'CRP (Conselho Regional de Psicologia) <span class="colorRed">*</span>';
      //   $(".conselhoRegional").show();
      //   $('#conselhoRegional').prop('required', true);
      //   break;
      // case 'Enfermeiro Obstetra Externo':
      // case 'Enfermeiro Cordão Umbilical':
      // case 'Obstetriz':
      //   labelConselho.innerHTML = 'COREN (Conselho Regional de Enfermagem) <span class="colorRed">*</span>';
      //   $(".conselhoRegional").show();
      //   $('#conselhoRegional').prop('required', true);
      //   break;
      default:
        $(".conselhoRegional").hide();
        $('#conselhoRegional').prop('required', false);
        break;
    }

    if (tipoSelec == 'Fotógrafo') {
      $("#div_fotografo").show();
      $('.termo_fotografo').prop('required', true);
    } else {
      $("#div_fotografo").hide();
      $('.termo_fotografo').prop('required', false);
    }

    buildInputsRequiredByTipoPrestador(tipoSelec);

    if (tipoSelec.indexOf('Médico(a)') > -1 || tipoSelec.indexOf('Médico') > -1) {
      const id = $('#idPrestador').val();
      if (id != '') {
      //  solicitarEspecialidades(tipo, id);
      } else {
      //  solicitarEspecialidades(tipo);
      }
    } else {
      $('#pediatraNeo').hide();
      $('#locais_trabalho').attr('required', false);
      $('#reanimacaoNeonatal').attr('required', false);
      buildSelectAreaAtuacao();
    }

  };

  $('select[id="especialidades"]').on('change', function() {
    const especialidades = $('select[id="especialidades"]').val();
    const especialidadesSele = $('#especialidades :selected').text();
    $('#recusa_vacinacao').prop('checked', false);
    var selectCorpoClinico = document.getElementById("corpoClinico");
    // if (especialidadesSele.indexOf('Pediatria') > -1 || especialidadesSele.indexOf('Neonatologia') > -1) {
    //   $('#pediatraNeo').show();
    //   $('#locais_trabalho').attr('required', 'required');
    //   $('#reanimacaoNeonatal').attr('required', 'required');
    // } else {
    //   $('#pediatraNeo').hide();
    //   $('#locais_trabalho').attr('required', false);
    //   $('#reanimacaoNeonatal').attr('required', false);
    // }
    setTimeout(function() {
      // if (especialidadesSele.indexOf('Cirurgia') > -1) {
      //   selectCorpoClinico.options[1].style.display = "none";
      //   selectCorpoClinico.options[3].style.display = "none";
      //   $('#corpoClinico').val('');
      // } else {
      //   selectCorpoClinico.options[1].style.display = "block";
      //   selectCorpoClinico.options[3].style.display = "block";
      // }
      // $('#corpoClinico').selectpicker('refresh');
      // buildSelectAreaAtuacao();
    }, 100);
    $('#corpoClinico').selectpicker('refresh');
  });

  $('select[id="corpoClinico"]').on('change', function() {
    const corpoClinico = $('select[id="corpoClinico"]').val();
    if (corpoClinico !== null) {
      // $('#equipeMedica').show();
      // if (corpoClinico == 'Interno') {
      //   $('#2gestor').show();
      // } else {
      //   $('#2gestor').hide();
      // }
    } else {
      $('#equipeMedica').hide();
      $('#2gestor').hide();
    }
    buildSelectAreaAtuacao()
  });

  $('.selectpicker').on('change', function() {
    $(this).selectpicker("refresh");
  });

  $('.removerImg').on('click', function() {
    var value = $(this).attr('data-id');
    console.log(value);
    var anexosRemovidos = $('input[id=anexosRemovidos]').val();
    $('input[id=anexosRemovidos]').val(anexosRemovidos + ',' + value);
    console.log($('input[id=anexosRemovidos]').val());
  });

  function buildInputsRequiredByTipoPrestador(tipoSelec) {
    switch (tipoSelec) {
      case 'Médico(a)':
      case 'Médico':
        $("#div_residencia").show();
        $("#div_residencia_txt").show();
        // $("#label_residencia").text("Residência Médica");
        // $("#label_residencia_astrsc").show();
        // $("#label_residencia_astrsc").attr("required");
        $("#div_qualificacoes").show();
        $('#label_graduacao').text('Graduação ');
        $("#residencia_medica").prop('required', true);
        $("#div_graduacao").show();
        break;

        case 'Bucomaxilo':
        $("#div_residencia").hide();
        $("#div_residencia_txt").hide();
        $("#residencia_medica").prop('required', false);
        $("#residencia_txt").prop('required', false);
        break;
      // case 'Fisioterapeuta':
      // case 'Fisioterapeuta Externo':

      //   $('#label_graduacao').text('Graduação ');
      //   $("#div_graduacao").show();
      //   $("#div_residencia").show();
      //   $("#label_residencia").text("Especialização ");
      //   $("#label_residencia_astrsc").show();
      //   $("#label_residencia_astrsc").attr("required");
      //   $("#div_qualificacoes").hide();
      //   break;
      // case 'Fonoaudiólogo(a)':

      //   $('#label_graduacao').text('Graduação ');
      //   $("#div_graduacao").show();
      //   $("#div_qualificacoes").hide();
      //   $("#div_residencia").hide();
      //   $("#label_residencia_astrsc").hide();
      //   $("#label_residencia_astrsc").removeAttr("required");
      //   break;
      // case 'Psicólogo':

      //   break;
      // case 'Enfermeiro Obstetra Externo':

      //   $("#div_residencia").show();
      //   $("#label_residencia").text("Especialização ");
      //   $("#label_residencia_astrsc").show();
      //   $("#label_residencia_astrsc").attr("required");
      //   $("#div_graduacao").show();
      //   $('#label_graduacao').text('Graduação ');
      //   $("#div_graduacao").show();
      //   $("#div_qualificacoes").hide();
      //   break;
      // case 'Enfermeiro Cordão Umbilical':

      //   $('#label_graduacao').text('Formação ');
      //   $("#div_graduacao").show();
      //   $("#div_residencia").show();
      //   $("#label_residencia").text("Empresa ");
      //   $("#label_residencia_astrsc").show();
      //   $("#label_residencia_astrsc").attr("required");
      //   $("#div_qualificacoes").hide();
      //   break;
      // case 'Doula':

      //   $("#div_residencia").hide();
      //   $("#label_residencia_astrsc").hide();
      //   $("#label_residencia_astrsc").removeAttr("required");
      //   $("#div_qualificacoes").hide();
      //   $('#label_graduacao').text('Formação ');
      //   $("#div_graduacao").show();
      //   break;
      // case 'Instrumentador(a)':

      //   $("#div_residencia").hide();
      //   $("#label_residencia_astrsc").hide();
      //   $("#label_residencia_astrsc").removeAttr("required");
      //   $("#div_qualificacoes").hide();
      //   $('#label_graduacao').text('Curso de Instrumentação Cirúrgica ');
      //   $("#div_graduacao").show();
      //   break;
      // case 'Fotógrafo':
      //   $("#graduacao").removeAttr("required");
      //   $("#div_graduacao").hide();
      //   $("#div_residencia").hide();
      //   $("#label_residencia_astrsc").hide();
      //   $("#label_residencia_astrsc").removeAttr("required");
      //   $("#div_qualificacoes").hide();
      //   $("#graduacao").removeAttr("required");
      //   break;
      // case 'Obstetriz':

      //   $("#div_residencia").hide();
      //   $("#label_residencia_astrsc").hide();
      //   $("#label_residencia_astrsc").removeAttr("required");
      //   $("#div_qualificacoes").hide();
      //   $('#label_graduacao').text('Graduação ');
      //   $("#div_graduacao").show();
      //   break;
      default:
        $("#residencia_medica").prop('required', false);
        $("#residencia_txt").prop('required', false);
        break;

    }

    if (tipoSelec == 'Instrumentador(a)') {
      $('#label_equipe').text('Equipe/Nome do Cirurgião: ');
      $("#gestorEquipeMedica").prop('required', true);
      $("#label_equipe_astrsc").show();
    } else {
      $('#label_equipe').text('Gestor da Equipe / Equipe Médica: ');
      $("#gestorEquipeMedica").prop('required', false);
      $("#label_equipe_astrsc").hide();
    }
  }

  function solicitarEspecialidades(tipo, id = null) {

    if (id == null) {
      urlCompleta = baseUrl + "Prestador/Main/selecionarEspecialidades/" + tipo;
    } else {
      urlCompleta = baseUrl + "Prestador/Main/selecionarEspecialidades/" + tipo + "/" + id;
    }

    $.ajax({

      url: urlCompleta,
      dataType: 'json',
      type: 'POST',
      success: function(especialidades) {

        const resultado = JSON.stringify(especialidades.message);
        const SelectEspecialidades = document.getElementById('especialidades');
        var selectCorpoClinico = document.getElementById("corpoClinico");
        let obj = JSON.parse(resultado);
        SelectEspecialidades.innerHTML = "";
        var todasEspec = todasEspecialidades(obj);
        var EspecSelecionad = EspecSelecionadas(obj);
        if (EspecSelecionad.length > 0) {
          var option = document.createElement('option');
          option.value = EspecSelecionad[0].id;
          option.text = EspecSelecionad[0].nome;
          SelectEspecialidades.add(option);
          if (EspecSelecionad[0].nome.indexOf('Pediatria') > -1 || EspecSelecionad[0].nome.indexOf('Neonatologia') > -1) {
          //  $('#pediatraNeo').show();
          }
          setTimeout(function() {
            if (EspecSelecionad[0].nome.indexOf('Cirurgia') > -1) {
              selectCorpoClinico.options[1].style.display = "none";
              selectCorpoClinico.options[3].style.display = "none";
            } else {
              selectCorpoClinico.options[1].style.display = "block";
              selectCorpoClinico.options[3].style.display = "block";
            }
            $('#corpoClinico').selectpicker('refresh');
          }, 100);
          $('.espec').selectpicker('refresh');
          $('.espec').val(EspecSelecionad[0].id);
        }

        for (let i = 0; i < todasEspec.length; i++) {
          var option = document.createElement('option');
          option.value = todasEspec[i].id;
          if (todasEspec[i].disponivel == false) {
            option.text = todasEspec[i].nome + ' - Temporariamente Indisponível';
            option.disabled = true;
          } else {
            option.text = todasEspec[i].nome;
          }
          SelectEspecialidades.add(option);
        }
        $('.espec').selectpicker('refresh');
        buildSelectAreaAtuacao();
      }
    });
  }

  function buildSelectAreaAtuacao() {
    return;
    const corpoClinico = $("#corpoClinico").val();
    const SelectAreaAtuacao = document.getElementById('areaDeAtuacao');
    var selectCorpoClinico = document.getElementById("corpoClinico");
    var procedimentosSelecionados = [];
    var especialidade = $("#especialidades :selected").text();
    const tipoSelec = $('#tipo :selected').text();
    SelectAreaAtuacao.innerHTML = "";

    <?php if (isset($prestador) && $prestador->getAreaAtuacao()) : ?>
      procedimentosSelecionados = <?= json_encode(explode(";", $prestador->getAreaAtuacao())) ?>;
    <?php endif ?>

    if (tipoSelec == "Doula" || tipoSelec == "Enfermeiro Cordão Umbilical" || tipoSelec == "Enfermeiro Obstetra Externo" || tipoSelec == "Fisioterapeuta Externo" || tipoSelec == "Fotógrafo" || tipoSelec == "Instrumentador(a)" || tipoSelec == "Fotógrafo" || tipoSelec == "Obstetriz" || especialidade == "Cirurgia") {
      selectCorpoClinico.options[1].style.display = "none";
      selectCorpoClinico.options[3].style.display = "none";
    } else {
      if (selectCorpoClinico.options[1]) {
        selectCorpoClinico.options[1].style.display = "block";
      }
      if (selectCorpoClinico.options[3]) {
        selectCorpoClinico.options[3].style.display = "block";
      }
    }
    if (tipoSelec == "Fisioterapeuta" || tipoSelec == "Fonoaudiólogo(a)") {
      selectCorpoClinico.options[2].style.display = "none";
      $("#areaDeAtuacao").prop('multiple', false);
    } else {
      selectCorpoClinico.options[2].style.display = "block";
      $("#areaDeAtuacao").prop('multiple', true);
    }
    $('#areaDeAtuacao').selectpicker('refresh');
    $('#corpoClinico').selectpicker('refresh');

    if (corpoClinico == "Interno" || corpoClinico == "Interno/Externo") {
      $("#areaDeAtuacao").prop('required', true);
      $("#asteriscoAreaAtuacao").show();
      $("#areaDeAtuacao").prop('disabled', false);
      $("#gestorEquipeMedica").prop('disabled', true);
    }
    if (corpoClinico == "Externo") {
      $("#areaDeAtuacao").prop('required', false);
      $("#asteriscoAreaAtuacao").hide();
      $("#areaDeAtuacao").prop('disabled', true);
      $("#areaDeAtuacao").selectpicker('refresh');
      $("#gestorEquipeMedica").prop('disabled', false);
      return;
    }

    var procedimentos = [];
    if (tipoSelec != "Médico(a)" || tipoSelec != "Médico") {
      especialidade = tipoSelec; // adicionando para casos de outros tipos de prestadores
    }
    switch (especialidade) {
      case "Ginecologia e Obstretícia":
        procedimentos = ['Pronto socorro', 'Internação',
          'Centro cirúrgico',
          'Centro médico (ambulatório)',
          'CDI',
          'Endoscopia',
          'UTI',
          'Gestão',
        ]
        break;
      case "Radiologia/Diagnóstico por imagem":
        procedimentos = ['Pronto socorro', 'Internação',
          'Centro cirúrgico',
          'Centro médico (ambulatório)',
          'CDI',
          'Endoscopia',
          'UTI',
          'Gestão',
        ]
        break;

      case "Pediatria/Neonatologia":
        procedimentos = ['Pronto socorro', 'Internação',
          'Centro cirúrgico',
          'Centro médico (ambulatório)',
          'CDI',
          'Endoscopia',
          'UTI',
          'Gestão',
        ]
        break;
      case "Anestesiologoia":
        procedimentos = ['Pronto socorro', 'Internação',
          'Centro cirúrgico',
          'Centro médico (ambulatório)',
          'CDI',
          'Endoscopia',
          'UTI',
          'Gestão',
        ]
        break;
      case "Clínica / Medicina intensivista":
        procedimentos = ['Pronto socorro', 'Internação',
          'Centro cirúrgico',
          'Centro médico (ambulatório)',
          'CDI',
          'Endoscopia',
          'UTI',
          'Gestão',
        ]
        break;
      case "Cirurgia":
        procedimentos = [];
        break;
      case "Fisioterapeuta":
        procedimentos = ['Pronto socorro', 'Internação',
          'Centro cirúrgico',
          'Centro médico (ambulatório)',
          'CDI',
          'Endoscopia',
          'UTI',
          'Gestão',
        ]
        break;
      case "Fonoaudiólogo(a)":
        procedimentos = ['Pronto socorro', 'Internação',
          'Centro cirúrgico',
          'Centro médico (ambulatório)',
          'CDI',
          'Endoscopia',
          'UTI',
          'Gestão',
        ]
        break;
      default:
        if ($("#equipeMedica").is(":visible") && (tipoSelec == "Médico(a)" || tipoSelec == "Médico")) {
          notify("Verifique a Especialidade inserida, pois ela pode estar em branco!");
        }
        break;
    }
    for (let i = 0; i < procedimentos.length; i++) {
      var option = document.createElement('option');
      option.value = procedimentos[i];
      option.text = procedimentos[i];
      if (procedimentosSelecionados.includes(procedimentos[i])) {
        option.selected = true;
      }
      SelectAreaAtuacao.add(option);
    }
    <?php if (!isset($prestador)) : ?>
      $("#areaDeAtuacao").val('');
    <?php endif; ?>
    $("#areaDeAtuacao").selectpicker('refresh');
  }

  function todasEspecialidades(obj) {
    const valoresEncontrados = {};
    const valoresUnicos = {};

    for (const valor of obj) {
      if (!valoresEncontrados[valor.nome]) {
        valoresEncontrados[valor.nome] = valor;
        valoresUnicos[valor.nome] = valor;
      } else {
        delete valoresUnicos[valor.nome];
      }
    }

    return Object.values(valoresUnicos);
  }

  function EspecSelecionadas(obj) {
    const valoresEncontrados = {};
    const valoresDuplicados = [];

    for (const valor of obj) {
      if (!valoresEncontrados[valor.nome]) {
        valoresEncontrados[valor.nome] = valor;
      } else {
        if (!valoresDuplicados.includes(valor.nome)) {
          valoresDuplicados.push({
            "id": valor.id,
            "nome": valor.nome
          });
        }
      }
    }

    return valoresDuplicados;
  }

  function naoReanimacaoNeo() {

    swal({
      title: "É necessário possuir o curso!",
      text: "Por favor, entre em contato com o setor de relacionamento" +
        " médico para discutirmos o seu cadastramento. É importante mencionar que, de acordo" +
        " com os requisitos necessários, é necessário possuir o curso de Reanimação Neonatal" +
        " para se cadastrar como médico. O setor de relacionamento médico poderá fornecer mais" +
        " informações e orientações sobre como proceder nesse caso específico.",
      type: "error"
    });

    var optionReanimacaoNeo = document.getElementsByName("reanimacaoNeonatal");
    for (var i = 0; i < optionReanimacaoNeo.length; i++) {
      optionReanimacaoNeo[i].checked = false;
    }
  }

  function formatarContato(input) {
    var telefone = input.value;

    telefone = telefone.replace(/\D/g, '');

    if (telefone.length == 11) {
      telefone = telefone.replace(/(\d{2})(\d{1})(\d{4})(\d{4})/, '($1) $2-$3-$4');
    } else if (telefone.length == 10) {
      telefone = telefone.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
    } else if (telefone.length > 11) {
      alert('Telefone inválido!');
    }

    input.value = telefone;
  }

  function modalTermo() {
    $('#modalTermos').modal('show');
  }

  $('#recusa_vacinacao').on('click', function() {
    $('#modalRecusa').modal('show');
  });

  $('#recusarEnvioVacina').on('click', function() {
    $('#modalRecusa').modal('hide');
    $('#recusa_vacinacao').prop('checked', true);
    $('input[name="doc_carteira_vacinacao"]').removeClass('required');
    $('input[nomearquivo="Carteira de vacinação"]').removeClass('required');
  });

  $('#voltarRecusa').on('click', function() {
    $('#modalRecusa').modal('hide');
    $('#recusa_vacinacao').prop('checked', false);
    $('input[name="doc_carteira_vacinacao"]').addClass('required');
    $('input[nomearquivo="Carteira de vacinação"]').addClass('required');
  });

  $('#nao_possuo_doc_residencia_medica_frente_verso').change(function() {
    if ($(this).is(':checked')) {
      $('input[name="doc_residencia_medica_frente_verso"]').removeClass('required');
      $('input[nomearquivo="Residência Médica (Frente e verso)"]').removeClass('required');
    } else {
      $('input[name="doc_residencia_medica_frente_verso"]').addClass('required');
      $('input[nomearquivo="Residência Médica (Frente e verso)"]').addClass('required');
    }
  });

  $('#nao_possuo_doc_titulo_especialista_frente_verso').change(function() {
    if ($(this).is(':checked')) {
      $('input[name="doc_titulo_especialista_frente_verso"]').removeClass('required');
      $('input[nomearquivo="Título de especialista (Frente e verso)"]').removeClass('required');
    } else {
      $('input[name="doc_titulo_especialista_frente_verso"]').addClass('required');
      $('input[nomearquivo="Título de especialista (Frente e verso)"]').addClass('required');
    }
  });

  $('#residencia_medica').change(function() {
   // verificaResidencia();
  });

  function verificaResidencia() {
    var residencia = $("#residencia_medica").val();
    if(residencia == 'Sim' || residencia == 'Cursando'){
      $('#div_residencia_txt').show();
      $('#residencia_txt').prop('required', true);
    }else{
      $('#div_residencia_txt').hide();
      $('#residencia_txt').prop('required', false);
    }
  }

  function formatarRG(input) {

    var rg = input.value;
    rg = rg.replace(/\D/g, '');

    if (rg.length == 9) {
      rg = rg.replace(/(\d{2})(\d{3})(\d{3})(\d{1})/, '$1.$2.$3-$4');
    } else if (rg.length == 8) {
      rg = rg.replace(/(\d{2})(\d{3})(\d{3})/, '$1.$2.$3');
    } else if (rg.length == 7) {
      rg = rg.replace(/(\d{2})(\d{3})(\d{2})/, '$1.$2.$3');
    }
    input.value = rg;
  }

  function upperCaseGraduacao() {
    let input = document.getElementById("graduacao");
    input.value = input.value.toUpperCase();
  }

  let qualificacoes = parseInt(document.getElementById("qualif-count").value);

  $(document).on("click", "#addQualificacao", function() {
    qualificacoes += 1;
        $('#div_qualificacoes').append('<div id="qualif-' + qualificacoes + '" class="col-md-12"> </div>');
        $('#qualif-' + qualificacoes).append('<div class="col-md-5" id="campo-qualif-' + qualificacoes + '"> </div>');
        $('#campo-qualif-' + qualificacoes).append('<div class="form-group fg-line" id="div-qualif-' + qualificacoes + '"> </div>');
        $('#div-qualif-' + qualificacoes).append('<label for="title">Título Acadêmico</label>');
        $('#div-qualif-' + qualificacoes).append('<select class="form-control input-sm selectpicker valor-qualificacoes" id="qualificacoes" title="Selecione" name="qualificacoes[]"><?php foreach (List_data_helper::qualificacoes() as $key => $value) : ?><option value="<?= $value ?>" <?php if (isset($qualificacoes)) : ?> <?php foreach ($qualificacoes as $valor) : ?><?php endforeach ?> <?php endif ?>> <?= $value ?></option><?php endforeach ?></select>');
      
        $('#qualif-' + qualificacoes).append('<div class="col-md-5" id="desc-qualif-' + qualificacoes + '"> </div>');
        $('#desc-qualif-' + qualificacoes).append('<div class="form-group fg-line" id="div-desc-qualif-' + qualificacoes + '"> </div>');
        $('#div-desc-qualif-' + qualificacoes).append('<label for="title"><span id="label_descricao_qualif">Descreva o tema</span></label>');
        $('#div-desc-qualif-' + qualificacoes).append('<input type="text" maxlength="60" id="descricao_qualif" class="form-control input-sm" name="descricao_qualif[]" value="">');

        $('#qualif-' + qualificacoes).append('<div class="col-md-2 div_btns" id="btns-qualif-' + qualificacoes + '" style="margin-top: 10px;"> </div>');
        $('#btns-qualif-' + qualificacoes).append('<button type="button" class="remove-button icon-qualif" title="Remover essa qualificação" onclick="removeQualificacao('+ qualificacoes +')"><i class="fas fa-times"></i></button>');
      
       $('#div-qualif-' + qualificacoes + ' select[name="qualificacoes[]"]').change(descricaoRequired(qualificacoes));
        $('.selectpicker').selectpicker('refresh');
  });

  function addQualificacao(id) {
    qualificacoes += 1;
        $('#div_qualificacoes').append('<div id="qualif-' + qualificacoes + '" class="col-md-12"> </div>');
        $('#qualif-' + qualificacoes).append('<div class="col-md-5" id="campo-qualif-' + qualificacoes + '"> </div>');
        $('#campo-qualif-' + qualificacoes).append('<div class="form-group fg-line" id="div-qualif-' + qualificacoes + '"> </div>');
        $('#div-qualif-' + qualificacoes).append('<label for="title">Título Acadêmico</label>');
        $('#div-qualif-' + qualificacoes).append('<select class="form-control input-sm selectpicker valor-qualificacoes" id="qualificacoes" title="Selecione" name="qualificacoes[]"><?php foreach (List_data_helper::qualificacoes() as $key => $value) : ?><option value="<?= $value ?>" <?php if (isset($qualificacoes)) : ?> <?php foreach ($qualificacoes as $valor) : ?><?php endforeach ?> <?php endif ?>> <?= $value ?></option><?php endforeach ?></select>');
      
        $('#qualif-' + qualificacoes).append('<div class="col-md-5" id="desc-qualif-' + qualificacoes + '"> </div>');
        $('#desc-qualif-' + qualificacoes).append('<div class="form-group fg-line" id="div-desc-qualif-' + qualificacoes + '"> </div>');
        $('#div-desc-qualif-' + qualificacoes).append('<label for="title"><span id="label_descricao_qualif">Descreva o tema</span></label>');
        $('#div-desc-qualif-' + qualificacoes).append('<input type="text" maxlength="60" id="descricao_qualif" class="form-control input-sm" name="descricao_qualif[]" value="">');

        $('#qualif-' + qualificacoes).append('<div class="col-md-2 div_btns" id="btns-qualif-' + qualificacoes + '" style="margin-top: 10px;"> </div>');
        $('#btns-qualif-' + qualificacoes).append('<button type="button" class="remove-button icon-qualif" title="Remover essa qualificação" onclick="removeQualificacao('+ qualificacoes +')"><i class="fas fa-times"></i></button>');
      
        $('#div-qualif-' + qualificacoes + ' select[name="qualificacoes[]"]').change(descricaoRequired(qualificacoes));
        $('.selectpicker').selectpicker('refresh');
  }

    $('.descRequired').change(function() {
      var campoDeTexto = $('#div-desc-qualif-1 input[type="text"]');
      campoDeTexto.prop('required', true);
    });

    function descricaoRequired(id) {
      var campoDeTexto = $('#div-desc-qualif-' + id + ' input[type="text"]');
      campoDeTexto.prop('required', true);
    }

    function removeQualificacao(id) {
      const div = document.getElementById('qualif-' + id);
      var divDoc = $('div[name="doc_titulo_academico_' + id); 
        div.innerHTML = '';
        divDoc.remove();
    }

    // Inserção dos inputs de residencias médicas
    let residencias = parseInt(document.getElementById("residencia-count").value);

  $(document).on("click", "#addResidencia", function() {
    residencias += 1;
      $('#div_residencias').append('<div id="resid-' + residencias + '" class="col-md-12"> </div>');
      $('#resid-' + residencias).append('<div class="col-md-5" id="campo-resid-' + residencias + '"> </div>');
      $('#campo-resid-' + residencias).append('<div class="form-group fg-line" id="div-resid-' + residencias + '"> </div>');
      $('#div-resid-' + residencias).append('<label for="title">Situação</label>');
      $('#div-resid-' + residencias).append(' <select name="residencias[]" class="form-control selectpicker valor-residencias input-sm" id="residencia_medica" title="Selecione" <?= getRetryInput('residencia_medica') ?>> <option value="Concluído">Concluído</option> <option value="Cursando">Cursando</option> </select>');
     
      $('#resid-' + residencias).append('<div class="col-md-5" id="desc-resid-' + residencias + '"> </div>');
      $('#desc-resid-' + residencias).append('<div class="form-group fg-line" id="div-desc-resid-' + residencias + '"> </div>');
      $('#div-desc-resid-' + residencias).append('<label for="title"><span id="label_descricao_resid">Qual Residência?</span></label>');
      $('#div-desc-resid-' + residencias).append('<input type="text" class="form-control input-sm" maxlength="50" id="residencia_txt" <?= getRetryInput('residencia_txt') ?> value="" name="descricao_resid[]">');

      $('#resid-' + residencias).append('<div class="col-md-2 div_btns" id="btns-resid-' + residencias + '" style="margin-top: 10px;"> </div>');
      $('#btns-resid-' + residencias).append('<button type="button" class="remove-button icon-resid" title="Remover essa Residência" onclick="removeResidencia('+ residencias +')"><i class="fas fa-times"></i></button>');
    
      $('#div-resid-' + residencias + ' select[name="residencias[]"]').change(descricaoResidRequired(residencias));
      $('.selectpicker').selectpicker('refresh');
  });

  function addResidencia(id) {
    residencias += 1;
      $('#div_residencias').append('<div id="resid-' + residencias + '" class="col-md-12"> </div>');
      $('#resid-' + residencias).append('<div class="col-md-5" id="campo-resid-' + residencias + '"> </div>');
      $('#campo-resid-' + residencias).append('<div class="form-group fg-line" id="div-resid-' + residencias + '"> </div>');
      $('#div-resid-' + residencias).append('<label for="title"> Situação</label>');
      $('#div-resid-' + residencias).append('<select name="residencias[]" class="form-control selectpicker valor-residencias input-sm" id="residencia_medica" title="Selecione" <?= getRetryInput('residencia_medica') ?>> <option value="Concluído">Concluído</option> <option value="Cursando">Cursando</option> </select>');
    
      $('#resid-' + residencias).append('<div class="col-md-5" id="desc-resid-' + residencias + '"> </div>');
      $('#desc-resid-' + residencias).append('<div class="form-group fg-line" id="div-desc-resid-' + residencias + '"> </div>');
      $('#div-desc-resid-' + residencias).append('<label for="title"><span id="label_descricao_resid">Qual Residência?</span></label>');
      $('#div-desc-resid-' + residencias).append('<input type="text" class="form-control input-sm" maxlength="50" id="residencia_txt" <?= getRetryInput('residencia_txt') ?> value="" name="descricao_resid[]">');

      $('#resid-' + residencias).append('<div class="col-md-2 div_btns" id="btns-resid-' + residencias + '" style="margin-top: 10px;"> </div>');
      $('#btns-resid-' + residencias).append('<button type="button" class="remove-button icon-resid" title="Remover essa Residência" onclick="removeResidencia('+ residencias +')"><i class="fas fa-times"></i></button>');
    
      $('#div-resid-' + residencias + ' select[name="residencias[]"]').change(descricaoResidRequired(residencias));
      $('.selectpicker').selectpicker('refresh');
  }

  $('.descRequired').change(function() {
    var campoDeTexto = $('#div-desc-resid-1 input[type="text"]');
    campoDeTexto.prop('required', true);
  });

  function descricaoResidRequired(id) {
    var campoDeTexto = $('#div-desc-resid-' + id + ' input[type="text"]');
    campoDeTexto.prop('required', true);
  }

  function removeResidencia(id) {
    const div = document.getElementById('resid-' + id);
    var divDoc = $('div[name="doc_residencia_medica_frente_verso_' + id); 
      div.innerHTML = '';
      divDoc.remove();
  }

  $(document).on('change', '#residencia_medica', function() {
    var idPrestador = $('#idPrestador').val();
    var idDaDiv = $(this).closest('.form-group').attr('id');
    var id = idDaDiv.replace('div-resid-', '');
  
    if(idPrestador == ""){
      const divDocResid = $('div[name="doc_residencia_medica_frente_verso"]').clone();
      const novoNome = 'doc_residencia_medica_frente_verso_' + id; 
        
      divDocResid.attr('name', novoNome);
     
      $('div[name="doc_residencia_medica_frente_verso"]').after(divDocResid); 
      $('div[name="doc_residencia_medica_frente_verso_' + id +'"]').css('display', 'block');

      const resid = $('div[name="doc_residencia_medica_frente_verso_' + id +'"] .c-black');
      const arquivo = $('div[name="doc_residencia_medica_frente_verso_' + id +'"] input[type="file"]');
       
      arquivo.prop('required', true);
      arquivo[0].name = 'doc_residencia_medica_frente_verso_' + id;
      resid.html('Residência Médica (Frente e verso) ' + id + '<span class="colorRed"> *</span>');
    } 
  });

  $(document).on('change', '#qualificacoes', function() {
    var idPrestador = $('#idPrestador').val();
    var idDaDiv = $(this).closest('.form-group').attr('id');
    var id = idDaDiv.replace('div-qualif-', '');

    if(idPrestador == ""){
      const divDocTitulo = $('div[name="doc_titulo_academico"]').clone();
      const novoNome = 'doc_titulo_academico_' + id;
       
      divDocTitulo.attr('name', novoNome);
        
      $('div[name="doc_titulo_academico"]').after(divDocTitulo); 
      $('div[name="doc_titulo_academico_' + id +'"]').css('display', 'block');

      const titulo = $('div[name="doc_titulo_academico_' + id +'"] .c-black');
      const arquivo = $('div[name="doc_titulo_academico_' + id +'"] input[type="file"]');
        
      arquivo.prop('required', true);
      arquivo[0].name = 'doc_titulo_academico_' + id;
      titulo.html('Título Acadêmico ' + id + '<span class="colorRed"> *</span>');
    }
  });
  
</script>

<style>
  .modalDoTermo {
    width: 80%;
    text-align: justify;
    margin-left: 10%;
  }

  .bodyTermo {
    padding: 5% !important;
  }

  .info-label:hover {
    cursor: help;
    border-bottom: 1px dashed #999;
  }

  #header {
    position: relative !important;
  }

  .btnModalCombo {
    padding: 2px 9px;
    color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    font-size: 20px;
  }

  .ui-datepicker-calendar {
    display: none;
  }

  .btnModalCombo:hover {
    color: green;
    cursor: pointer;
  }

  a.link-user {
    color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
  }

  a.link-user:hover {
    color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
  }

  #alert_default {
    margin-bottom: 0 !important;
  }

  h4 {
    font-size: 15px !important;
  }

  .containerCheckbox {
    display: block;
    position: relative;
    padding-left: 35px;
    margin-bottom: 12px;
    cursor: pointer;
    font-size: 15px;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
  }

  /* Hide the browser's default checkbox */
  .containerCheckbox input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
    height: 0;
    width: 0;
  }

  /* Create a custom checkbox */
  .checkmark {
    position: absolute;
    top: 0;
    left: 0;
    height: 20px;
    width: 20px;
    background-color: #ccc;
  }

  @media(max-width: 770px) {
    .textCenter {
      font-size: 15px !important;
    }
  }

  @media(max-width: 817px) {
    .check_foto {
      margin-left: 0 !important;
    }

    #div_fotografo {
      text-align: justify;
    }
  }


  @media (max-width: 701px) {

    .card-header,
    .anexos {
      width: 100% !important;
    }

    .card-anexos {
      display: inline-block !important;
    }

    .modalDocs {
      width: 90% !important;
      margin-left: 5% !important;
      margin-top: 25% !important;
    }
  }

  h5 {
    font-size: 14px;
  }

  /* On mouse-over, add a grey background color */
  .containerCheckbox:hover input~.checkmark {
    background-color: #ccc;
  }

  .arrow_box {
    position: relative;
    background: #fff;
    border: 2px solid #ff8f8c;
    border-radius: 9px;

  }

  .arrow_box:after,
  .arrow_box:before {
    right: 100%;
    top: 50%;
    border: solid transparent;
    content: "";
    height: 0;
    width: 0;
    position: absolute;
    pointer-events: none;
  }

  .arrow_box:after {
    border-color: rgba(255, 255, 255, 0);
    border-right-color: #fff;
    border-width: 20px;
    margin-top: -20px;
  }

  .arrow_box:before {
    border-color: rgba(147, 196, 183, 0);
    border-right-color: #ff8f8c;
    border-width: 23px;
    margin-top: -23px;
  }

  /* When the checkbox is checked, add a blue background */
  .containerCheckbox input:checked~.checkmark {
    background-color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
  }

  /* Create the checkmark/indicator (hidden when not checked) */
  .checkmark:after {
    content: "";
    position: absolute;
    display: none;
  }

  /* Show the checkmark when checked */
  .containerCheckbox input:checked~.checkmark:after {
    display: block;
  }

  ::-ms-reveal {
    display: none;
  }

  .eye {
    position: absolute;
    cursor: pointer;
  }

  .correcoes {
    box-shadow: 2px 2px 2px 2px rgba(0, 0, 0, .3) !important;
  }

  .input-container {
    position: relative;
    width: 200px; /* Ajuste a largura conforme necessário */
  }

  .crm {
    width: 100%;
    padding-right: 30px; /* Deixe espaço para o ícone */
  }

  .loading-animation {
    position: absolute;
    top: 10%;
    right: 10px; /* Posição à esquerda do input */
    transform: translate(0, -50%);
    width: 20px; /* Largura da animação */
    height: 20px; /* Altura da animação */
    background: transparent;
    border: 4px solid #999; /* Cor da animação de carregamento */
    border-top: 4px solid transparent;
    border-radius: 50%;
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  .modalDocs {
    width: 50%;
    margin-left: 25%;
    margin-top: 10%;
  }

  .icon-qualif, .icon-resid {
    font-size: 21px;
    border: 1px solid;
    border-radius: 50px;
  }
  .add-button {
    border-color: #0094806e;
    color: #0094806e;
    padding: 1px 8px;
  }
  .remove-button {
    border-color: #ff000080;
    color: #ff000080;
    padding: 2px 10px;
    margin-left: 10px;
  }
  @media (max-width: 983px) {
    .div_btns {
      text-align: center;
      margin-bottom: 10px;
    }
}

  .instTitulos {
    margin-bottom: 2em;
    border: 1px solid #0094806e;
    border-radius: 15px;
    padding: 10px 20px;
    width: 85%;
    font-size: 12px;
  }
</style>