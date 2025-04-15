<?php

use Entities\Credenciamento;
use Helpers\List_data_helper;
use Entities\Prestador;

/**
 * @var \Entities\Prestador $prestador
 */

$this->load->helper('form');

?>

<body>
    <div class="login-content" style="padding-top: 50px; background-color: #FFF;">
        <div class="logo-mobile" style="margin-top: 20px;">
            <a class="logo-mobile" href="<?= base_url() . "prestador" ?>"><img style="width:50%;" src="<?= base_url() . GTS_CONFIG_ENV['logo_portal_medico'] ?>"></a>
        </div>
        <div class="div-banner" style="width: 17%;">
            <div class="logos" style="margin-top: 20px;">
                <a href="<?= base_url() . "prestador" ?>" style="display: flex; justify-content: center;">
                    <img style="width:70%;" src="<?= base_url() . GTS_CONFIG_ENV['logo_portal_medico'] ?>">
                </a>
            </div>
            <div class="logos" style="margin-top: 200%;">
                <img style="width: 40%;filter: brightness(16%) contrast(40%);" src="<?= base_url() . GTS_CONFIG_ENV['logo_cinza'] ?>">
            </div>
            <a href="<?= base_url() . "prestador" ?>">
                <img style="width: 100%;" class="banner-login" src="<?= base_url() . GTS_CONFIG_ENV['banner_2'] ?>">
            </a>
        </div>
        <div class="clearfix" style="margin-left: 25px; margin-right: 25px;"></div>
        <div class="form-cadastro">
            <div class="card-header">
                <h2 class="titulo-user">Cadastro prestador</h2>
                <small class="txtCinza">
                    Seja bem-vindo(a) ao nosso formulário de cadastro do Portal Médico! <br />
                    Por favor, preencha as informações necessárias para concluir o seu cadastro.<br />
                    Obrigado(a) por se juntar a nós!
                </small>
            </div>
            <?php if (isset($prestador) && in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DADOS, \Entities\Credenciamento::CORRECAO_DADOS_DOCS, \Entities\Credenciamento::CORRECAO_DOCS])) : ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card correcoes" style="display:block;margin: 2% 13%;border: 1px solid #E4E7EC; border-radius: 10px;">
                            <div class="card-header" style="padding: 0 !important;padding-bottom: 15px !important;">
                                <h2 class="mt10">Alterações Solicitadas</h2>
                            </div>
                            <div class="card-body" style="display: flex; flex-direction: column; align-items: center; text-align: center;padding: 5px 25px;">
                                <em class="textCenter" style="font-size:18px;">Mensagem para solicitação de alteração: <br />
                                    <strong style="font-size:19px;word-break:break-all;color:<?= GTS_CONFIG_ENV['primary_color'] ?>">
                                        <?php $mensagemFormatada = str_replace(';', '<br/>', $prestador->getCredenciamento()->getAlteracaoSales()); ?>
                                        <?= $mensagemFormatada ?> </strong></em><br>
                                <em class="textCenter" style="font-size:16px;">Atenciosamente, <?= GTS_CONFIG_ENV["project_name"] ?>. </em><br><br>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif;  ?>
            <?php if (isset($prestador) && in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::DESATUALIZADO])) : ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card correcoes" style="display:block;margin: 2% 13%;border: 1px solid #E4E7EC; border-radius: 10px;">
                            <div class="card-header" style="padding: 0 !important;padding-bottom: 15px !important;">
                                <h2 class="mt40">Documentos Expirados</h2>
                            </div>
                            <div class="card-body" style="display: flex; flex-direction: column; align-items: center;">
                                <em class="textCenter" style="font-size:18px;">Ressubmeta os documentos solicitados para continuar com o seu Credenciamento regular.</em><br>
                                <em class="textCenter" style="font-size:16px;">Atenciosamente, <?= GTS_CONFIG_ENV["project_name"] ?>. </em><br><br>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif;  ?>

            <?php if (isset($prestador) && !in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DOCS, \Entities\Credenciamento::DESATUALIZADO])) : ?>
                <form role="form" id="formBenefProp" action="<?= base_url() ?>prestador/cadastrar-form" method="POST" enctype="multipart/form-data">
                <?php else : ?>
                    <form role="form" id="formBenefProp" action="<?= base_url() ?>prestador/cadastrar-form" method="POST" enctype="multipart/form-data">
                    <?php endif ?>
                    <input type="hidden" name="idPrestador" id="idPrestador" value="<?= isset($prestador) ? $prestador->getId() : "" ?>">
                    <div class="row" <?= !isset($prestador) || !in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DOCS, \Entities\Credenciamento::DESATUALIZADO]) ? 'style="display: block"' : 'style="display: none"'  ?>>
                        <div class="section">
                            <div class="col-md-4" style="padding: 30px !important;padding-right: 90px!important;">
                                <h4>Dados pessoais</h4>
                                <p>Preencha as informações pessoais necessárias. Isso nos ajudará a conhecê-lo melhor.</p>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group fg-line">
                                    <label for="name">Nome Completo <span>*</span></label>
                                    <input type="text" maxlength="60" id="name" class="form-control input-sm validarNome" onkeypress="return ApenasLetras(event,this);" name="name" <?= getRetryInput('name') ?> required value="<?= (isset($prestador) && $prestador->getName() != null) ? $prestador->getName() : (isset($old_post) ? $old_post['name'] : null) ?>">
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group fg-line">
                                        <label for="name">Nome do Crachá <span>*</span></label>
                                        <input type="text" maxlength="60" id="name_cracha" class="form-control input-sm validarNome" onkeypress="return ApenasLetras(event,this);" name="name_cracha" <?= getRetryInput('name_cracha') ?> required value="<?= (isset($prestador) && $prestador->getNameCracha() != null) ? $prestador->getNameCracha() : (isset($old_post) ? $old_post['name_cracha'] : null)  ?>">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group fg-line">
                                        <label for="title">Data de Nascimento <span>*</span></label>
                                        <input type="text" class="form-control input-sm data_nascimento cpfRequired dataAjustada date-picker somenteNumeros" id="dataAjustada" <?= getRetryInput('dtNascimento') ?> required name="dtNascimento" value="<?= (isset($prestador) && $prestador->getDataNascimento() != null) ? $prestador->getDataNascimento()->format('d/m/Y') : (isset($old_post) ? $old_post['dtNascimento'] : '') ?>">
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-6">
                                    <div class="form-group fg-line">
                                        <label for="title">Nacionalidade <span>*</span></label>
                                        <select class="form-control selectpicker input-sm" id="nacionalidade" name="nacionalidade" required>
                                            <option value="">Selecione uma opção</option>
                                            <?php foreach (List_data_helper::nacionalidades() as $key => $value) : ?>
                                                <option value="<?= $value ?>" <?= isset($prestador) && $prestador->getNacionalidade() == $value ? "selected" : (isset($old_post) && $old_post['nacionalidade'] == $value ? "selected" : '') ?>><?= $value ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 div_pais" style="display: none;">
                                    <div class="form-group fg-line">
                                        <label for="title">País<span>*</span></label>
                                        <select class="form-control selectpicker input-sm" data-live-search="true" title="Selecione uma opção" id="pais" name="pais">
                                            <?php foreach (List_data_helper::paises() as $key => $value) : ?>
                                                <option value="<?= $value ?>" <?= isset($prestador) && $prestador->getPais() == $value ? "selected" : (isset($old_post) && $old_post['pais'] == $value ? "selected" : '') ?>><?= $value ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group fg-line">
                                        <label for="title">Gênero <span>*</span></label>
                                        <select name="genero" id="genero" class="form-control selectpicker input-sm" title="Selecione" required>
                                            <?php foreach (List_data_helper::listGenero() as $key => $value) : ?>
                                                <option value="<?= $key ?>" <?= isset($prestador) && $prestador->getGenderString() == $value ? "selected" : (isset($old_post) && $old_post['genero'] == $key ? "selected" : '') ?>>
                                                    <?= $value ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="form-group fg-line">
                                    <label for="name">Nome da mãe sem abreviatura</label>
                                    <input type="text" maxlength="60" id="nome_mae" class="form-control input-sm validarNome" onkeypress="return ApenasLetras(event,this);" name="nome_mae" <?= getRetryInput('nome_mae') ?> value="<?= (isset($prestador) && $prestador->getNomeMae() != null) ? $prestador->getNomeMae() : (isset($old_post) ? $old_post['nome_mae'] : null) ?>">
                                </div>
                                <div class="form-group fg-line">
                                    <label for="name">Nome do pai sem abreviatura</label>
                                    <input type="text" maxlength="60" id="nome_pai" class="form-control input-sm validarNome" onkeypress="return ApenasLetras(event,this);" name="nome_pai" <?= getRetryInput('nome_pai') ?> value="<?= (isset($prestador) && $prestador->getNomePai() != null) ? $prestador->getNomePai() : (isset($old_post) ? $old_post['nome_pai'] : null) ?>">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group fg-line">
                                        <label for="title">CPF <span>*</span></label>
                                        <input type="text" maxlength="11" <?= (isset($prestador) && $prestador->getCpf() != null) ? "readonly" : "" ?> class="form-control input-sm checaCpf somenteNumeros searchCpfProposta" <?= getRetryInput('cpf') ?> name="cpf" id="cpf" value="<?= isset($prestador) && $prestador->getCpf() != null ? $prestador->getCpf() : (isset($old_post) ? $old_post['cpf'] : '') ?>">
                                        <span class="error" id="errorCpfInvalido" style="color: red; display: none; margin-top: 20px;">Cpf inválido.</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group fg-line">
                                        <label for="title">RG <span>*</span></label>
                                        <input type="text" class="form-control input-sm rg" id="rg" name="rg" oninput="formatarRG(this)" maxlength="14" <?= getRetryInput('rg') ?> value="<?= (isset($prestador) && $prestador->getRg() != null) ? $prestador->getRg() : (isset($old_post) ? $old_post['rg'] : null) ?>">
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="form-group fg-line">
                                    <label for="title">Órgão emissor do RG <span>*</span></label>
                                    <select name="orgaoEmissor" class="form-control selectpicker input-sm orgaoEmissor" id="orgaoEmissor" data-live-search="true" <?= getRetryInput('orgaoEmissor') ?>>
                                        <option value="" selected>Selecione uma opção</option>
                                        <?php foreach (List_data_helper::orgaoEmissor() as $key => $value) : ?>
                                            <option value="<?= $key ?>" <?= isset($prestador) && $prestador->getOrgaoEmissorRg() == $key ? "selected" : (isset($old_post) && $old_post['orgaoEmissor'] == $key ? "selected" : "") ?>><?= $key ?> / <?= $value ?></option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group fg-line">
                                        <label for="title">UF emissora do RG </label>
                                        <select name="ufEmissor" class="form-control selectpicker input-sm ufEmissor" id="ufEmissor" <?= getRetryInput('ufEmissor') ?>>
                                            <option value="" selected>Selecione uma opção</option>
                                            <?php foreach (List_data_helper::UF() as $key => $value) : ?>
                                                <option value="<?= $value ?>" <?= isset($prestador) && $prestador->getUfEmissor() == $value ? "selected" : (isset($old_post) && $old_post['ufEmissor'] == $key ? "selected" : "") ?>><?= $value ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group fg-line">
                                        <label for="title">Data de Expedição do RG </label>
                                        <input type="text" class="form-control input-sm date cpfRequired validaData date-picker somenteNumeros" id="dtExpedicaoRG" <?= getRetryInput('dtExpedicaoRG') ?> name="dtExpedicaoRG" value="<?= (isset($prestador) && $prestador->getDataExpedicaoRG() != null) ? $prestador->getDataExpedicaoRG()->format('d/m/Y') : (isset($old_post) ? $old_post['dtExpedicaoRG'] : "") ?>">
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>

                        <div class="section">
                            <div class="col-md-4" style="padding: 30px !important;padding-right: 90px!important;">
                                <h4>Dados profissionais</h4>
                                <p>Conte-nos sobre sua carreira médica, incluindo sua especialidade, graduação e residência médica. É importante para nós!</p>
                            </div>
                            <div class="col-md-7">
                                <div class="col-md-8">
                                    <div class="form-group fg-line">
                                        <label for="title">Instituição <span>*</span></label>
                                        <select class="form-control input-sm selectpicker" id="instituicoes" title="Selecione" name="instituicoes[]" required>
                                            <?php foreach ($instituicoes as $key => $value) : ?>
                                                <option data-uf="<?= $value->getEstado() ?>" value="<?= $value->getId() ?>" <?= isset($prestador) && $prestador->isInstituicao($value->getId()) == $value ? "selected" :  '' ?>><?= $value->getNome() ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group fg-line">
                                        <label for="title">Prestador Eventual?</label>
                                        <select class="form-control input-sm selectpicker" id="provisorio" name="provisorio" required>
                                            <option value="Não" <?= isset($prestador) && $prestador->getProvisorio() == false ? "selected" : "" ?>>Não</option>
                                            <option value="Sim" <?= isset($prestador) && $prestador->getProvisorio() == true ? "selected" : "" ?>>Sim</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group fg-line">
                                        <label for="title">Tipo de Prestador <span>*</span></label>
                                        <select class="form-control input-sm selectpicker solicitar-requireds" id="tipo" name="tipo" required>
                                            <option value="">Selecione uma opção</option>
                                            <?php foreach ($tiposPrestadores as $key => $value) : ?>
                                                <option value="<?= $value->getId() ?>" <?= isset($prestador) && $prestador->getTipoPrestador()->getId() == $value->getId() ? "selected" : "" ?> <?= !$value->getDisponivel() && !isset($prestador) ? "disabled" : "" ?>><?= $value->getNome() ?><?= !$value->getDisponivel() && !isset($prestador) ? " - Temporariamente Indisponível" : "" ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-7 div_espec" style="display: none;">
                                    <div class="form-group fg-line">
                                        <label for="title">Especialidade Principal <span>*</span></label>
                                        <select class="form-control input-sm selectpicker espec solicitar-requireds" data-live-search="true" id="especialidades" title="Selecione" name="especializacao">
                                            <option value="">Selecione uma opção</option>
                                            <?php foreach ($especialidades as $key => $value) : ?>
                                                <option value="<?= $value->getId() ?>" <?= isset($prestador) && $prestador->getEspecializacao()->getId() == $value->getId() ? "selected" : "" ?> <?= !$value->getDisponivel() && !isset($prestador) ? "disabled" : "" ?>><?= $value->getNome() ?><?= !$value->getDisponivel() && !isset($prestador) ? " - Temporariamente Indisponível" : "" ?></option>
                                            <?php endforeach ?>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-7 conselhoRegional" style="display: none;">
                                    <div class="form-group fg-line">
                                        <label id="labelConselho" for="title" style="margin-top: -15px;"><?= isset($prestador) && $prestador->getCRM() ? $prestador->ajustarConselhoRegional() : '' ?> <span <?= isset($prestador) && $prestador->getCRM() ? '' : 'style=display:none;' ?>>*</span></label>
                                        <div class="input-container">
                                            <input type="text" maxlength="8" class="form-control input-sm validaCRM crm somenteNumeros" name="conselhoRegional" placeholder="Exemplo:12345678" id="conselhoRegional" <?= getRetryInput('conselhoRegional') ?> value="<?= (isset($prestador) && $prestador->getCRM() != null) ? $prestador->getCRM() : null  ?>" required autocomplete="off">
                                            <div class="loading-animation" style="display: none;"></div>
                                        </div>
                                        <span class="error" id="errorCRM" style="color: red; display: none; margin-top: 10px;"></span>
                                        <span class="error" id="validCRM" style="color: green; display: none; margin-top: 10px;"></span>
                                        <div id="escapeCRMdiv" style="<?= isset($prestador) && $prestador->getEscapeCRM() ? 'display:block; padding-bottom:35px' : 'display:none; padding-bottom:35px' ?>">
                                            <input type="hidden" name="escapeCRM" value="0">
                                            <input type="checkbox" id="escapeCRM" name="escapeCRM" value="1" <?= isset($prestador) && $prestador->getEscapeCRM() ? "checked" : "" ?>>
                                            <span style="font-size: 12px;" id="escapeTxt"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 div_espec" style="display: none;">
                                    <div class="form-group fg-line">
                                        <label for="title">Especialidades (2)</label>
                                        <select class="form-control input-sm selectpicker espec" data-live-search="true" id="especialidades2" title="Selecione" name="especializacoes2[]" multiple>
                                            <?php
                                            $listaEspecialidades = isset($prestador) && $prestador->getTipoPrestador()->getNome() == 'Residente' ? $especialidades2 : $especialidades;
                                            ?>
                                            <?php foreach ($listaEspecialidades as $key => $value) : ?>
                                                <option value="<?= $value->getId() ?>" <?= isset($prestador) && $prestador->isEspecializacao2($value->getId()) == $value ? "selected" : "" ?> <?= !$value->getDisponivel() && !isset($prestador) ? "disabled" : "" ?>><?= $value->getNome() ?><?= !$value->getDisponivel() && !isset($prestador) ? " - Temporariamente Indisponível" : "" ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group fg-line">
                                        <label for="title"> Possui Título de Especialista? <span>*</span></label>
                                        <select name="tituloEspecialista" class="form-control selectpicker input-sm tituloEspecialista" id="tituloEspecialista" title="Selecione" <?= getRetryInput('tituloEspecialista') ?> required>
                                            <option value="" hidden></option>
                                            <option value="true" <?= isset($prestador) && $prestador->getEspecialista() ? "selected" : '' ?>>Sim</option>
                                            <option value="false" <?= isset($prestador) && !$prestador->getEspecialista() ? "selected" : '' ?>>Não</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group fg-line">
                                        <label for="title">Idiomas</label>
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
                                <div class="col-md-7">
                                    <div class="form-group fg-line">
                                        <label for="title">Faz parte de uma equipe de retaguarda? <span>*</span></label>
                                        <select name="eqp_retaguarda" class="form-control selectpicker input-sm eqp_retaguarda" id="eqp_retaguarda" title="Selecione" <?= getRetryInput('eqp_retaguarda') ?> required>
                                            <option value="Não" <?= isset($prestador) && $prestador->getEqpRetaguarda() == false ? "selected" : '' ?>>Não</option>
                                            <option value="Sim" <?= isset($prestador) && $prestador->getEqpRetaguarda() == true ? "selected" : '' ?>>Sim</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5 div_equipe" style="display: none;">
                                    <div class="form-group fg-line">
                                        <label for="title">Descrição da Equipe</label>
                                        <input type="text" class="form-control input-sm" maxlength="50" id="desc_eqp_retaguarda" <?= getRetryInput('desc_eqp_retaguarda') ?> name="desc_eqp_retaguarda" value="<?= (isset($prestador) && $prestador->getDescEqpRetaguarda() != null) ? $prestador->getDescEqpRetaguarda() : null  ?>">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group fg-line">
                                        <label for="title">Ano de Formação <span>*</span></label>
                                        <input type="text" class="form-control input-sm cpfRequired year-picker validaData somenteNumeros" id="dtFormacao" <?= getRetryInput('dtFormacao') ?> name="dtFormacao" required value="<?= (isset($prestador) && $prestador->getDataFormacao() != null) ? $prestador->getDataFormacao() : (isset($old_post) ? $old_post['dtFormacao'] : null) ?>">
                                    </div>
                                </div>
                                <div class="col-md-7" id="div_graduacao">
                                    <div class="form-group fg-line">
                                        <label for="title">Graduação (Nome da Instituição) <span>*</span></label>
                                        <input type="text" maxlength="60" id="graduacao" class="form-control input-sm" name="graduacao" oninput="upperCaseGraduacao()" <?= getRetryInput('graduacao') ?> value="<?= (isset($prestador) && $prestador->getGraduacao() != null) ? $prestador->getGraduacao() : (isset($old_post) ? $old_post['graduacao'] : null) ?>" required>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div id="div_residencia" style="display:none">
                                    <p>Residências Médicas</p>
                                    <input hidden id="residencia-count" value="<?= !empty($prestador) ? count($prestador->getResidencias()) : 1; ?>">
                                    <?php if (!isset($prestador) || (isset($prestador) && count($prestador->getResidencias()) == 0)) : ?>
                                        <div id="div_residencias">
                                            <div class="col-md-5">
                                                <div class="form-group fg-line" id="div-resid-0">
                                                    <label for="title">Situação</label>
                                                    <select name="residencias[]" class="form-control selectpicker valor-residencias input-sm" id="residencia_medica" title="Selecione" <?= getRetryInput('residencia_medica') ?>>
                                                        <option value="Concluído">Concluído</option>
                                                        <option value="Cursando">Cursando</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6" id="div_residencia_txt">
                                                <div class="form-group fg-line">
                                                    <label for="title"><span>Qual residência? </span></label>
                                                    <input type="text" class="form-control input-sm" maxlength="50" id="residencia_txt" <?= getRetryInput('residencia_txt') ?> value="" name="descricao_resid[]">
                                                </div>
                                            </div>

                                            <div class="col-md-1 div_btns" style="margin-top: 10px;">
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

                                                    <div class="col-md-6" id="div_residencia_txt">
                                                        <div class="form-group fg-line div-desc-resid-1">
                                                            <label for="title"><span>Qual residência? </span></label>
                                                            <input type="text" class="form-control input-sm" maxlength="50" id="residencia_txt" <?= getRetryInput('residencia_txt') ?> value="<?= (isset($prestador) && $residencias->getDescricao() != null) ? $residencias->getDescricao() : null ?>" name="descricao_resid[]">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-1 div_btns" style="margin-top: 10px;">
                                                        <button type="button" class="add-button icon-resid" title="Adicionar outra Residência" onclick="addResidencia(<?= $key + 1 ?>)"><i class="fas fa-plus"></i></button>
                                                        <?php if ($primeiraResid == false) : ?>
                                                            <button type="button" class="remove-button icon-resid" title="Remover essa Residência" onclick="removeResidencia(<?= $key + 1 ?>)"><i class="fas fa-times"></i></button>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>
                                            <?php endforeach ?>
                                        </div>
                                        <div class="clearfix"></div>
                                        <?php $primeiraResid = false; ?>
                                    <?php endif ?>
                                </div>
                                <div class="clearfix"></div>
                                <p>Qualificações Acadêmicas</p>
                                <input hidden id="qualif-count" value="<?= !empty($prestador) ? count($prestador->getQualificacoes()) : 1; ?>">
                                <?php if (!isset($prestador) || ($prestador == 'Residente' && count($prestador->getQualificacoes()) == 0) || (isset($prestador) && count($prestador->getQualificacoes()) == 0)) : ?>
                                    <div id="div_qualificacoes">
                                        <div class="col-md-5">
                                            <div class="form-group fg-line" id="div-qualif-0">
                                                <label for="title">Título Acadêmico</label>
                                                <select class="form-control input-sm selectpicker valor-qualificacoes descRequired doclimpa" id="qualificacoes" title="Selecione" name="qualificacoes[]" data-change="0">
                                                    <?php foreach (List_data_helper::qualificacoes() as $key => $value) : ?>
                                                        <option value="<?= $value ?>"><?= $value ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group fg-line div-desc-qualif-1">
                                                <label for="title"><span id="label_descricao_qualif">Descreva o tema</span></label>
                                                <input type="text" maxlength="60" id="descricao_qualif" class="form-control input-sm" name="descricao_qualif[]" <?= getRetryInput('descricao_qualif') ?> value="">
                                            </div>
                                        </div>
                                        <div class="col-md-1 div_btns" style="margin-top: 10px;">
                                            <button type="button" class="add-button icon-qualif" title="Adicionar outra qualificação" id="addQualificacoes"><i class="fas fa-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                <?php else : ?>
                                    <div id="div_qualificacoes">
                                        <?php $primeiraQualif = true; ?>
                                        <?php foreach ($prestador->getQualificacoes() as $key => $qualificacoes) : ?>
                                            <div id="qualif-<?= $key + 1 ?>">
                                                <div class="col-md-5">
                                                    <div class="form-group fg-line">
                                                        <label for="title">Título Acadêmico</label>
                                                        <select class="form-control input-sm selectpicker valor-qualificacoes descRequired" id="qualificacoes" title="Selecione" name="qualificacoes[]" data-change="0">
                                                            <?php foreach (List_data_helper::qualificacoes() as $value) : ?>
                                                                <option value="<?= $value ?>" <?= $qualificacoes->getTitulo() == $value ? "selected" : ""; ?>> <?= $value ?></option>
                                                            <?php endforeach ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group fg-line">
                                                        <label for="title"><span id="label_descricao_qualif">Descreva o tema</span></label>
                                                        <input type="text" maxlength="60" id="descricao_qualif" class="form-control input-sm" name="descricao_qualif[]" <?= getRetryInput('descricao_qualif') ?> value="<?= (isset($prestador) && $qualificacoes->getDescricao() != null) ? $qualificacoes->getDescricao() : null  ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-1 div_btns" style="margin-top: 10px;">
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
                            </div>
                        </div>
                    </div>
                    <div class="section" id="box-docs" style="min-height: 350px;">

                        <div class="col-md-4" style="padding: 30px !important;padding-right: 90px!important;">
                            <h4>Documentação</h4>
                            <p>Envie uma cópia do seu documento de identificação (RG, CNH ou Carteira de Órgão de classe) legível e completa (frente e verso).</p>
                            <p>Para comprovarmos suas especialidades e escolaridade, envie também uma cópia dos seus certificados e diplomas.</p>
                        </div>
                        <div class="col-md-7" style="display: flex;justify-content: center;align-items: center;">
                            <?php $this->load->view('prestadores/main/cadastro-documentos'); ?>
                        </div>
                    </div>
                    <div class="row" <?= !isset($prestador) || !in_array($prestador->getCredenciamento()->getStatusCredenciamento(), [\Entities\Credenciamento::CORRECAO_DOCS, \Entities\Credenciamento::DESATUALIZADO]) ? 'style="display: block"' : 'style="display: none"'  ?>>
                        <div class="section">
                            <div class="col-md-4" style="padding: 30px !important;padding-right: 90px!important;">
                                <h4>Dados de contato</h4>
                                <p>Preencha seus detalhes de contato, incluindo informações residenciais, links para redes sociais (se quiser compartilhar) e dados de contato comercial.</p>
                            </div>
                            <div class="col-md-7">
                                <div class="col-md-6">
                                    <div class="form-group fg-line" style="display: flex;">
                                        <label style="font-size: 17px;padding-right: 11px;padding-top: 7px;">+55</label>
                                        <div style="padding-left: 8px;border-left: 1px solid #cbcaca;">
                                            <label for="title">Contato Pessoal <span>*</span></label>
                                            <input type="text" class="form-control input-sm telefone validaTelefone somenteNumeros" oninput="formatarContato(this)" maxlength="15" id="contato_residencial" <?= getRetryInput('contato_residencial') ?> required name="contato_residencial" value="<?= (isset($prestador) && $prestador->getContatoResidencial() != null) ? $prestador->getContatoResidencial() : (isset($old_post) ? $old_post['contato_residencial'] : null) ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group fg-line" style="display: flex;">
                                        <label style="font-size: 17px;padding-right: 11px;padding-top: 7px;">+55</label>
                                        <div style="padding-left: 8px;border-left: 1px solid #cbcaca;">
                                            <label for="title">Contato Comercial</label>
                                            <input type="text" class="form-control input-sm telefone validaTelefone somenteNumeros" oninput="formatarContato(this)" maxlength="15" id="contato_comercial" <?= getRetryInput('contato_comercial') ?> name="contato_comercial" value="<?= (isset($prestador) && $prestador->getContatoComercial() != null) ? $prestador->getContatoComercial() : (isset($old_post) ? $old_post['contato_comercial'] : null) ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-6">
                                    <div class="form-group fg-line" style="display: flex;">
                                        <img class="icon-file" src="<?= $baseUrl ?>assets/img/icons/ICONE-PORTAL_13.svg" style="height: 25px;padding-right: 11px;">
                                        <div style="padding-left: 8px;border-left: 1px solid #cbcaca;">
                                            <label for="title">Linkedin </label>
                                            <input type="text" maxlength="100" class="form-control input-sm" name="linkedin" <?= getRetryInput('linkedin') ?> value="<?= (isset($prestador) && $prestador->getUrlLinkedin() != null) ? $prestador->getUrlLinkedin() : (isset($old_post) ? $old_post['linkedin'] : null) ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group fg-line">
                                        <label for="title">Nº Currículo Lattes</label>
                                        <input type="text" maxlength="100" class="form-control input-sm" name="lattes" <?= getRetryInput('lattes') ?> value="<?= (isset($prestador) && $prestador->getLattes() != null) ? $prestador->getLattes() : (isset($old_post) ? $old_post['lattes'] : null) ?>">
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="form-group fg-line">
                                    <label for="title">Email Comercial</label>
                                    <input type="email" maxlength="100" class="form-control input-sm validaEmail" name="email_comercial" <?= getRetryInput('email_comercial') ?> value="<?= (isset($prestador) && $prestador->getEmailComercial() != null) ? $prestador->getEmailComercial() : (isset($old_post) ? $old_post['email_comercial'] : null) ?>">
                                </div>
                                <div class="clearfix"></div>
                                <div class="form-group fg-line" style="margin-bottom: 10px !important;">
                                    <label for="title">Email <span>*</span></label>
                                    <input type="email" maxlength="100" class="form-control input-sm validaEmail confirmarEmail" name="email" id="email" <?= getRetryInput('email') ?> value="<?= (isset($prestador) && $prestador->getEmail() != null) ? $prestador->getEmail() : (isset($old_post) ? $old_post['email'] : null)  ?>">
                                </div>
                                <div style="width:90%;display: inline-grid;margin-bottom: 10px;">
                                    <span class="error" id="emailDuplicado" style="color: red; display: none; margin-top: 5px;"></span>
                                    <span class="error" id="emailInvalido" style="color: red; display: none; margin-top: 5px;"></span>
                                </div>
                                <div class="form-group fg-line" style="margin-bottom: 10px !important;">
                                    <label for="title">Confirmar Email <span>*</span></label>
                                    <input type="email" maxlength="100" class="form-control input-sm validaEmail confirmarEmail" name="emailConf" id="emailConf" <?= getRetryInput('email') ?> value="<?= (isset($prestador) && $prestador->getEmail() != null) ? $prestador->getEmail() : (isset($old_post) ? $old_post['emailConf'] : null)  ?>">
                                </div>
                                <div style="width:90%;display: inline-grid;margin-bottom: 10px;">
                                    <span class="error" id="EmailsDiferentes" style="color: red; display: none; margin-top: 5px;"></span>
                                </div>
                                <?php if (!(isset($prestador) && $prestador->getPassword())) : ?>
                                    <div class="col-md-6">
                                        <div class="form-group fg-line">
                                            <label for="title">Senha <span>*</span></label>
                                            <div style="display: flex; flex-direction: row-reverse;">
                                                <input type="password" id="senha" maxlength="12" class="form-control input-sm validaSenha" name="<?= (isset($prestador) && $prestador->getPassword() == null) ? 'senhaCad' : 'senha' ?>" <?= getRetryInput('senha') ?> value="<?= (isset($prestador) && $prestador->getPassword() != null) ? $prestador->getPassword() : null ?>" required>
                                                <i id="olharSenha" class="zmdi zmdi-eye eye" style="margin-right: 10px;"></i>
                                            </div>
                                        </div>
                                        <div style="width:90%;display: inline-grid;margin-bottom: 10px;">
                                            <span class="error" id="errorSenhaPequena" style="color: red; display: none; margin-top: 5px;"></span>
                                            <span class="error" id="errorSenhaMaiuscula" style="color: red; display: none; margin-top: 5px;"></span>
                                            <span class="error" id="errorSenhaMinuscula" style="color: red; display: none; margin-top: 5px;"></span>
                                            <span class="error" id="errorSenhaNumero" style="color: red; display: none; margin-top: 5px;"></span>
                                            <span class="error" id="errorSenhaEspecial" style="color: red; display: none; margin-top: 5px;"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group fg-line">
                                            <label for="title">Repetir Senha <span>*</span></label>
                                            <input type="password" id="senhaConf" maxlength="12" class="form-control input-sm validaSenha" name="<?= (isset($prestador) && $prestador->getPassword() == null) ? 'senhaCad' : 'senhaConf' ?>" <?= getRetryInput('senha') ?> value="<?= (isset($prestador) && $prestador->getPassword() != null) ? $prestador->getPassword() : null ?>" required>
                                        </div>
                                        <span class="error" id="errorSenhaDiferentes" style="color: red; display: none; margin-top: 5px;"></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="section">
                            <div class="col-md-4" style="padding: 30px !important;padding-right: 90px!important;">
                                <h4>Dados de endereço</h4>
                                <p>Preencha seus detalhes de endereço residencial, se necessário preencha o endereço comercial.</p>
                            </div>
                            <div class="col-md-7">
                                <?php $this->load->view('prestadores/main/cadastro-endereco'); ?>
                                <p>Endereço comercial (opcional)</p>
                                <?php $this->load->view('prestadores/main/cadastro-endereco-com'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="div-footer">
                        <label class="check_foto" style="padding: 20px;">
                            <input type="checkbox" name="termo_consentimento" required <?= isset($prestador) && $prestador->getTipoPrestador()->getNome() != 'Residente' ? "checked" : "" ?> />
                            Declaro que estou ciente e de acordo com os Termos de Consentimento.
                            <a onclick="modalTermo()" style="margin-left: 30px;text-decoration: underline;"> Ler Termos.</a>
                        </label>
                        <div class="div-btns">
                            <a href="<?= $this->module->getUrl() ?>" class="div-btns m-t-10 m-l-10"> <button type="button" class="btn btn-default btnAdd">Voltar</button></a>
                            <button onclick="validarCadastro()" type="submit" class="btn btn-sync m-t-10" id="btnCadColab">Cadastrar</button>
                        </div>
                    </div>
                    </form>
        </div>
        <div class="logo-mobile">
            <img style="width: 40%;filter: brightness(16%) contrast(40%);" src="<?= base_url() . GTS_CONFIG_ENV['logo_cinza'] ?>">
        </div>
    </div>
</body>
<input value="" name="anexosRemovidos" id="anexosRemovidos" hidden />
<div id="modalDocs" class="modal fade" role="dialog">
    <div class="modal-dialog modalDocs">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-body bodyDocs" style="line-height: 1.5;padding: 0 45px !important;">
                <h3 style="margin-bottom: 3%;padding-bottom: 4%; border-bottom: 1px solid #d1cece;padding-top: 5%;"> Sobre a inserção de documentos: </h3>
                <p style="font-size: 14px;margin-bottom:0;">Para concluir essa etapa do Credenciamento, é necessário estar preparado com os documentos obrigatórios para a inserção.<br />
                    Os <b>Documentos Obrigatórios</b> são:
                <div id="docsObrigatorios"> </div>
                <div id="docsFacultativos"> <br /></div>
                <p> Caso você julgue necessário, pode também inserir <b>Outros Arquivos</b> adicionais através do select com o tipo de documento desejado.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btnAdd" data-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<div id="modalTermos" class="modal fade" role="dialog">
    <div class="modal-dialog modalDoTermo">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-body bodyTermo">
                <?php $this->load->view('prestadores/main/termos-consentimento'); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btnAdd" data-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<div id="modalRecusa" class="modal fade" role="dialog">
    <div class="modal-dialog modalDoTermo" style="width: 800px !important;">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-body bodyTermo">
                <?php $this->load->view('prestadores/main/decraracao-recusa-cart-vacina'); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btnAdd" style="background-color: <?= GTS_CONFIG_ENV["secondary_color"] ?>!important;color: #FFF!important;position: initial!important;" id="recusarEnvioVacina">Concordo</button>
                <button type="button" class="btn btn-danger btnAdd" id="voltarRecusa" data-dismiss="modal" style="background-color: #eb3131!important;color: #FFF!important;">Não Concordo</button>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        const tipo = $('select[id="tipo"]').val();
        const corpoClinico = $('select[id="corpoClinico"]').val();
        const id = $('#idPrestador').val();
        const crm = $('#crm').val();
        const especialidades = $('select[id="especialidades"]').val();
        const tipoSelec = $('#tipo :selected').text();
        const nacionalidade = $('select[name="nacionalidade"]').val();

        if (tipoSelec == 'Médico(a)' || tipoSelec == 'Médico' || tipoSelec == 'Residente') {
            $('#medico').show();
            $('.conselhoRegional').show();
        } else if (tipoSelec == 'Fisioterapeuta' || tipoSelec == 'Fonoaudiólogo(a)' ||
            tipoSelec == 'Fisioterapeuta Externo' || tipoSelec == 'Enfermeiro Cordão Umbilical' ||
            tipoSelec == 'Enfermeiro Obstetra Externo' || tipoSelec == 'Obstetriz' || tipoSelec == 'Bucomaxilo') {
            $('.conselhoRegional').show();
        }

        // if (id !== '' && (tipoSelec != 'Médico(a)' || tipoSelec != 'Médico')) {
        //   $('#especialidades').prop('required', false);
        // }

        if (id !== '') {
            //  buildEpecializacoes();
        }

        if ($("select[name=eqp_retaguarda]").val() == "Sim") {
            $("#div_desc_eqp_retaguarda").show();
        } else {
            $("#div_desc_eqp_retaguarda").hide();
        }

        buildInputsRequiredByTipoPrestador(tipoSelec);
        validarTipoPrestador();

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

        if (nacionalidade == 'Estrangeiro') {
            $(".div_pais").show();
            $("select[name=pais]").addClass("required");
        }
    });



    //  $("#tituloEspecialista").on('change',function(){
    //     var valorSelecionado = $('#tituloEspecialista').val();

    //   if (valorSelecionado === 'true') {
    //     $('div[name="doc_titulo_especialista_frente_verso"]').css('display', 'block');

    //   }
    //    else {
    //        $('div[name="doc_titulo_especialista_frente_verso"]').css('display', 'none');
    //   }
    // });

    // $("#qualificacoes").on('change',function(){
    //     $('div[name="doc_titulo_academico"]').css('display', 'block');
    // });

    $("select[name=nacionalidade]").on('change', function() {
        if ($("select[name=nacionalidade]").val() != "Brasileiro") {
            $(".div_pais").show();
            $("select[name=pais]").addClass("required");
        } else {
            $(".div_pais").hide();
        }
    });

    $('input[name="recusa_vacinacao"]').ready(function() {
        if ($('input[name="recusa_vacinacao"]').is(':checked')) {
            setTimeout(function() {
                $('input[name="doc_carteira_vacinacao"]').removeClass('required');
            }, 3000);
        }
    });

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

    $('.removerImg').on('click', function() {
        var value = $(this).attr('data-id');
        console.log(value);
        var anexosRemovidos = $('input[id=anexosRemovidos]').val();
        $('input[id=anexosRemovidos]').val(anexosRemovidos + ',' + value);
        console.log($('input[id=anexosRemovidos]').val());
    });

    function modalTermo() {
        $('#modalTermos').modal('show');
    }

    $('select[id="eqp_retaguarda"]').on('change', function() {
        if ($("select[name=eqp_retaguarda]").val() == "Sim") {
            $(".div_equipe").show();
        } else {
            $(".div_equipe").hide();
        }
    });

    $('select[id="tipo"]').on('change', function() {
        const tipoSelec = $('#tipo :selected').text();
        const id = $('#idPrestador').val();
        validarTipoPrestador();
        buildInputsRequiredByTipoPrestador(tipoSelec);

        if (id == '') {
            buildEpecializacoes();
        }
    });

    $('select[id="instituicoes"]').on('change', function() {
        validarTipoPrestador();
    });

    function validarTipoPrestador() {
        const tipo = $('select[id="tipo"]').val();
        const tipoSelec = $('#tipo :selected').text();
        var idInstituicao = $('#instituicoes');
        var ufInstituicao = idInstituicao.find(':selected').attr('data-uf');
        var uf = '';
        if (ufInstituicao != undefined) {
            uf = " - " + ufInstituicao;
        }
        var corpoClinico = document.getElementById("corpoClinico");
        $('#recusa_vacinacao').prop('checked', false);
        var labelConselho = document.getElementById('labelConselho');
        labelConselho.innerHTML = '';
        switch (tipoSelec) {
            case 'Médico(a)':
            case 'Médico':
            case 'Residente':
                labelConselho.innerHTML = 'CRM' + uf + ' (Conselho Regional de Medicina) <span>*</span>';
                $(".conselhoRegional").show();
                $('#conselhoRegional').prop('required', true);
                break;
            case 'Bucomaxilo':
                labelConselho.innerHTML = 'CRO' + uf + ' (Conselho Regional de Odontologia) <span>*</span>';
                $(".conselhoRegional").show();
                $('#conselhoRegional').prop('required', true);
                break;
            default:
                $(".conselhoRegional").hide();
                $('#conselhoRegional').prop('required', false);
                break;
        }
    }

    function buildInputsRequiredByTipoPrestador(tipoSelec) {
        switch (tipoSelec) {
            case 'Médico(a)':
            case 'Médico':
                $("#div_residencia").show();
                $("#div_qualificacoes").show();
                $(".div_espec").show();
                $("#div_graduacao").show();
                break;
            case 'Bucomaxilo':
                $("#div_residencia").hide();
                $(".div_espec").show();
                break;
            case 'Residente':
                $("#div_residencia").hide();
                $(".div_espec").show();
                break;
            default:
                $(".div_espec").hide();
                $("#div_residencia").hide();
                $(".div_graduacao").hide();
                break;
        }
    }

    function formatarRG(input) {
        var rg = input.value;
        rg = rg.replace(/[^a-zA-Z0-9]/g, '');
        if (rg.length == 7) {
            rg = rg.replace(/([a-zA-Z0-9]{2})([a-zA-Z0-9]{3})([a-zA-Z0-9]{2})/, '$1.$2.$3');
        } else if (rg.length == 8) {
            rg = rg.replace(/([a-zA-Z0-9]{2})([a-zA-Z0-9]{3})([a-zA-Z0-9]{3})/, '$1.$2.$3');
        } else if (rg.length == 9) {
            rg = rg.replace(/([a-zA-Z0-9]{2})([a-zA-Z0-9]{3})([a-zA-Z0-9]{3})([a-zA-Z0-9]{1})/, '$1.$2.$3-$4');
        } else if (rg.length > 9) {
            rg = rg.replace(/([a-zA-Z0-9]{3})([a-zA-Z0-9]{3})([a-zA-Z0-9]{3})([a-zA-Z0-9]{0,1})/, '$1.$2.$3-$4');
        }
        input.value = rg;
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

    function upperCaseGraduacao() {
        let input = document.getElementById("graduacao");
        input.value = input.value.toUpperCase();
    }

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

    let qualificacoes = parseInt(document.getElementById("qualif-count").value);

    $(document).on("click", "#addQualificacoes", function() {
        qualificacoes += 1;
        $('#div_qualificacoes').append('<div id="qualif-' + qualificacoes + '" class="col-md-12"> </div>');
        $('#qualif-' + qualificacoes).append('<div class="col-md-5" id="campo-qualif-' + qualificacoes + '"> </div>');
        $('#campo-qualif-' + qualificacoes).append('<div class="form-group fg-line" id="div-qualif-' + qualificacoes + '"> </div>');
        $('#div-qualif-' + qualificacoes).append('<label for="title">Título Acadêmico</label>');
        $('#div-qualif-' + qualificacoes).append('<select class="form-control input-sm selectpicker valor-qualificacoes" id="qualificacoes" title="Selecione" name="qualificacoes[]" data-change="0"><?php foreach (List_data_helper::qualificacoes() as $key => $value) : ?><option value="<?= $value ?>" <?php if (isset($qualificacoes)) : ?> <?php foreach ($qualificacoes as $valor) : ?><?php endforeach ?> <?php endif ?>> <?= $value ?></option><?php endforeach ?></select>');

        $('#qualif-' + qualificacoes).append('<div class="col-md-6" id="desc-qualif-' + qualificacoes + '"> </div>');
        $('#desc-qualif-' + qualificacoes).append('<div class="form-group fg-line" id="div-desc-qualif-' + qualificacoes + '"> </div>');
        $('#div-desc-qualif-' + qualificacoes).append('<label for="title"><span id="label_descricao_qualif">Descreva o tema</span></label>');
        $('#div-desc-qualif-' + qualificacoes).append('<input type="text" maxlength="60" id="descricao_qualif" class="form-control input-sm" name="descricao_qualif[]" value="">');

        $('#qualif-' + qualificacoes).append('<div class="col-md-1 div_btns" id="btns-qualif-' + qualificacoes + '" style="margin-top: 10px;"> </div>');
        $('#btns-qualif-' + qualificacoes).append('<button type="button" class="remove-button icon-qualif" title="Remover essa qualificação" onclick="removeQualificacao(' + qualificacoes + ')"><i class="fas fa-times"></i></button>');

        $('#div-qualif-' + qualificacoes + ' select[name="qualificacoes[]"]').change(descricaoRequired(qualificacoes));
        $('.selectpicker').selectpicker('refresh');
    });

    function addQualificacao(id) {
        qualificacoes += 1;
        $('#div_qualificacoes').append('<div id="qualif-' + qualificacoes + '" class="col-md-12"> </div>');
        $('#qualif-' + qualificacoes).append('<div class="col-md-5" id="campo-qualif-' + qualificacoes + '"> </div>');
        $('#campo-qualif-' + qualificacoes).append('<div class="form-group fg-line" id="div-qualif-' + qualificacoes + '"> </div>');
        $('#div-qualif-' + qualificacoes).append('<label for="title">Título Acadêmico</label>');
        $('#div-qualif-' + qualificacoes).append('<select class="form-control input-sm selectpicker valor-qualificacoes" id="qualificacoes" title="Selecione" name="qualificacoes[]" data-change="0"><?php foreach (List_data_helper::qualificacoes() as $key => $value) : ?><option value="<?= $value ?>" <?php if (isset($qualificacoes)) : ?> <?php foreach ($qualificacoes as $valor) : ?><?php endforeach ?> <?php endif ?>> <?= $value ?></option><?php endforeach ?></select>');

        $('#qualif-' + qualificacoes).append('<div class="col-md-6" id="desc-qualif-' + qualificacoes + '"> </div>');
        $('#desc-qualif-' + qualificacoes).append('<div class="form-group fg-line" id="div-desc-qualif-' + qualificacoes + '"> </div>');
        $('#div-desc-qualif-' + qualificacoes).append('<label for="title"><span id="label_descricao_qualif">Descreva o tema</span></label>');
        $('#div-desc-qualif-' + qualificacoes).append('<input type="text" maxlength="60" id="descricao_qualif" class="form-control input-sm" name="descricao_qualif[]" value="">');

        $('#qualif-' + qualificacoes).append('<div class="col-md-1 div_btns" id="btns-qualif-' + qualificacoes + '" style="margin-top: 10px;"> </div>');
        $('#btns-qualif-' + qualificacoes).append('<button type="button" class="remove-button icon-qualif" title="Remover essa qualificação" onclick="removeQualificacao(' + qualificacoes + ')"><i class="fas fa-times"></i></button>');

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

        $('#resid-' + residencias).append('<div class="col-md-6" id="desc-resid-' + residencias + '"> </div>');
        $('#desc-resid-' + residencias).append('<div class="form-group fg-line" id="div-desc-resid-' + residencias + '"> </div>');
        $('#div-desc-resid-' + residencias).append('<label for="title"><span id="label_descricao_resid">Qual Residência?</span></label>');
        $('#div-desc-resid-' + residencias).append('<input type="text" class="form-control input-sm" maxlength="50" id="residencia_txt" <?= getRetryInput('residencia_txt') ?> value="" name="descricao_resid[]">');

        $('#resid-' + residencias).append('<div class="col-md-1 div_btns" id="btns-resid-' + residencias + '" style="margin-top: 10px;"> </div>');
        $('#btns-resid-' + residencias).append('<button type="button" class="remove-button icon-resid" title="Remover essa Residência" onclick="removeResidencia(' + residencias + ')"><i class="fas fa-times"></i></button>');

        $('#div-resid-' + residencias + ' select[name="residencias[]"]').change(descricaoResidRequired(residencias));
        $('.selectpicker').selectpicker('refresh');
    });


    function scrollToTop(element) {
        let offSetTop = element.offset().top - 50
        setTimeout(() => {
            window.scrollTo({
                top: offSetTop,
                behavior: "smooth"
            });
        }, 100);
    }

    function validarCadastro() {

        var campos = [
            $('#name'), $('#name_cracha'), $('#dataAjustada'), $('#nacionalidade'), $('#genero'), $('#cpf'), $('#rg'), $('#orgaoEmissor'), $('#instituicoes'), $('#tipo'), $('#especialidades'), $('#conselhoRegional'),
            $('#tituloEspecialista'), $('#eqp_retaguarda'), $('#dtFormacao'), $('#graduacao'), $('#contato_residencial'), $('#email'), $('#emailConf'), $('#senha'), $('#senhaConf')
        ];


        var camposVazios = campos.filter(function(campo) {

            if (campo.prop("tagName") === "SELECT") {
                return campo.prop("selectedIndex") === 0;
            }
            return !campo.val();
        });

        if (camposVazios.length > 0) {
            scrollToTop(camposVazios[0]);
            console.log($('#contato_residencial').offset());
        }


    }


    function addResidencia(id) {
        residencias += 1;
        $('#div_residencias').append('<div id="resid-' + residencias + '" class="col-md-12"> </div>');
        $('#resid-' + residencias).append('<div class="col-md-5" id="campo-resid-' + residencias + '"> </div>');
        $('#campo-resid-' + residencias).append('<div class="form-group fg-line" id="div-resid-' + residencias + '"> </div>');
        $('#div-resid-' + residencias).append('<label for="title"> Situação</label>');
        $('#div-resid-' + residencias).append('<select name="residencias[]" class="form-control selectpicker valor-residencias input-sm" id="residencia_medica" title="Selecione" <?= getRetryInput('residencia_medica') ?>> <option value="Concluído">Concluído</option> <option value="Cursando">Cursando</option> </select>');

        $('#resid-' + residencias).append('<div class="col-md-6" id="desc-resid-' + residencias + '"> </div>');
        $('#desc-resid-' + residencias).append('<div class="form-group fg-line" id="div-desc-resid-' + residencias + '"> </div>');
        $('#div-desc-resid-' + residencias).append('<label for="title"><span id="label_descricao_resid">Qual Residência?</span></label>');
        $('#div-desc-resid-' + residencias).append('<input type="text" class="form-control input-sm" maxlength="50" id="residencia_txt" <?= getRetryInput('residencia_txt') ?> value="" name="descricao_resid[]">');

        $('#resid-' + residencias).append('<div class="col-md-1 div_btns" id="btns-resid-' + residencias + '" style="margin-top: 10px;"> </div>');
        $('#btns-resid-' + residencias).append('<button type="button" class="remove-button icon-resid" title="Remover essa Residência" onclick="removeResidencia(' + residencias + ')"><i class="fas fa-times"></i></button>');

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

        if (idPrestador != '') {
            id = parseInt(id) + 1;
        } else if (id == 0) {
            id = parseInt(id) + 1;
        }
        const divDocResid = $('div[name="doc_residencia_medica_frente_verso"]').clone();
        const novoNome = 'doc_residencia_medica_frente_verso_' + id;

        divDocResid.attr('name', novoNome);

        $('div[name="doc_residencia_medica_frente_verso"]').after(divDocResid);
        $('div[name="doc_residencia_medica_frente_verso_' + id + '"]').css('display', 'block');

        const resid = $('div[name="doc_residencia_medica_frente_verso_' + id + '"] .c-black');
        const arquivo = $('div[name="doc_residencia_medica_frente_verso_' + id + '"] input[type="file"]');

        arquivo.prop('required', true);
        arquivo[0].name = 'doc_residencia_medica_frente_verso_' + id;
        resid.html('Residência Médica (Frente e verso) ' + id + '<span> *</span>');
    });

    $(document).on('change', '#qualificacoes', function() {
        if ($(this).attr('data-change') == 0) {
            const tipoSelec = $('#tipo :selected').text();
            var idPrestador = $('#idPrestador').val();
            var idDaDiv = $(this).closest('.form-group').attr('id');
            var id = idDaDiv.replace('div-qualif-', '');
            if (idPrestador != '') {
                id = parseInt(id) + 1;
            } else if (id == 0) {
                id = parseInt(id) + 1;
            }
            const divDocTitulo = $('div[name="doc_titulo_academico"]').clone();
            const novoNome = 'doc_titulo_academico_' + id;

            divDocTitulo.attr('name', novoNome);

            $('div[name="doc_titulo_academico"]').after(divDocTitulo);
            $('div[name="doc_titulo_academico_' + id + '"]').css('display', 'block');

            const titulo = $('div[name="doc_titulo_academico_' + id + '"] .c-black');
            const arquivo = $('div[name="doc_titulo_academico_' + id + '"] input[type="file"]');

            arquivo.prop('required', true);
            arquivo[0].name = 'doc_titulo_academico_' + id;
            titulo.html('Título Acadêmico ' + id + '<span> *</span>');

            $(this).attr('data-change', 1);
        }
    });

    function buildEpecializacoes() {
        const tipo = $('select[id="tipo"]').val();
        const tipoSelec = $('#tipo :selected').text();
        const id = $('#idPrestador').val();

        $.ajax({
            url: '<?= base_url() ?>Prestador/Main/getEspecialidades',
            type: 'POST',
            dataType: 'json',
            data: {
                tipo: tipo,
                id: id
            },
            success: function(result) {
                const data = result.data;
                if (data) {
                    $('#especialidades').html('');
                    $('#especialidades2').html('');
                    // $('#especialidades').append('<option value="" selected>Selecione</option>');
                    // $('#especialidades2').append('<option value="" selected>Selecione</option>');
                    $.each(data, function(key, value) {
                        if (value.disponivel == 1) {
                            $('#especialidades').append('<option value="' + value.id + '">' + value.nome + '</option>');
                            $('#especialidades2').append('<option value="' + value.id + '">' + value.nome + '</option>');
                        } else {
                            $('#especialidades').append('<option value="' + value.id + '" disabled>' + value.nome + ' - Temporariamente Indisponível</option>');
                            $('#especialidades2').append('<option value="' + value.id + '" disabled>' + value.nome + ' - Temporariamente Indisponível</option>');
                        }
                    });
                    $('#especialidades').selectpicker('refresh');
                    $('#especialidades2').selectpicker('refresh');
                }
            }
        });
    }
</script>

<style>
    h1 {
        letter-spacing: -1px;
        font-weight: 100;
    }

    body {
        font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';
    }

    .bootstrap-datetimepicker-widget>ul {
        font-family: initial;
        font: initial;
    }

    .banner-login {
        border-radius: 15px;
    }

    .col-md-2,
    .col-md-4,
    .col-md-5,
    .col-md-6,
    .col-md-7,
    .col-md-8 {
        padding-left: 5px !important;
        padding-right: 0 !important;

    }

    .col-md-12 {
        padding: 0 !important;
    }

    .logos {
        width: 100%;
        position: absolute;
        justify-content: space-around;
        display: flex;
    }

    .form-cadastro {
        margin-left: 30%;
        border-left: 1px solid #E4E7EC;
        width: 70%;
        padding: 20px !important;
    }

    .div-footer {
        display: flex;
        padding: 20px;
        justify-content: space-between;
    }

    .div-btns {
        display: flex;
    }

    .section {
        border-bottom: 1px solid #E4E7EC;
        display: flex;
        padding-top: 20px;
    }

    .card-header {
        border-bottom: 1px solid #E4E7EC;
        margin: 30px;
        padding-bottom: 25px;
    }

    .errornamename {
        margin-top: 20px !important;
    }

    .form-errorname {
        margin-bottom: 50px !important;
    }

    .form-errorCRM {
        margin-bottom: 60px !important;
    }

    .titulo-user {
        font-size: 29px !important;
    }

    .bootstrap-select>.btn-default:before {
        background: none !important;
    }

    .form-group,
    .bootstrap-select>.btn-default:before {
        background: #f7f6f6;
        border-radius: 10px;
        padding: 8px;
        padding-left: 20px;
    }

    .dropdown-toggle {
        padding-top: 0 !important;
    }

    .bootstrap-select {
        height: 20px !important;
    }

    .form-group {
        height: 54px;
    }

    .form-control {
        border: none !important;
        height: 20px;
        color: #373535;
    }

    .bootstrap-select>.btn-default {
        border-bottom: none !important;
    }

    .fg-line:not([class*=has-]):after {
        background: none !important;
    }

    label {
        margin-bottom: 0;
        color: #858585;
    }

    .form-group:hover {
        background-color: #FFFFFF !important;
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
        color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
    }

    .bodyTermo {
        padding: 36px 50px !important;
    }

    .modalDoTermo {
        margin-top: 80px;
        border-radius: 30px;
        text-align: justify;
    }

    .dropdown-toggle {
        height: 30px !important;
    }

    .filter-option {
        font-size: 13px;
    }

    .txtCinza {
        font-size: 15px;
        color: #666D7F;
    }

    .btn-sync {
        font-size: 18px !important;
        padding: 15px 35px !important;
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
        color: #FFFFFF !important;
    }

    .btn-sync:hover {
        background-color: #FFFFFF !important;
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
        color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
    }

    .btn {
        font-size: 18px;
        padding: 7px 25px;
        border-radius: 10px;
        text-transform: capitalize;
        margin-left: 10px;
    }

    .btnAdd {
        font-size: 18px;
        background-color: #FFFFFF !important;
        padding: 15px 25px !important;
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
        color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
    }

    .btnAdd:hover {
        background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?> !important;
        color: #FFFFFF !important;
    }

    .dropdown-menu {
        max-width: 100%;
    }

    header,
    footer {
        display: none !important;
    }

    @media screen and (max-width: 1281px) {

        .btn-sync,
        .btnAdd {
            padding: 10px 25px !important;
        }
    }

    @media screen and (max-width: 1281px) {
        .div-banner {
            display: none !important;
        }

        .form-cadastro {
            margin-left: 0 !important;
            width: 100%;
        }
    }

    @media screen and (max-width: 998px) {
        .form-cadastro {
            margin-left: 0 !important;
            width: 100%;
        }

        .section,
        .div-footer {
            display: block !important;
            padding: 10px 60px !important;
        }

        .div-banner {
            display: none !important;
        }

        .bodyTermo {
            padding: 26px 40px !important;
        }

        .div-btns {
            justify-content: center;
            align-items: center;
        }

        .form-errorname {
            margin-bottom: 70px !important;
        }

        .form-errorCRM {
            margin-bottom: 70px !important;
        }

        #file-prev {
            width: 65% !important;
        }
    }

    #alert_default {
        position: fixed;
        z-index: 1;
        width: 100% !important;
        color: #fff;
        background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;
    }

    .logo-mobile {
        display: none;
    }

    @media screen and (max-width: 520px) {
        #alert_default {
            margin-bottom: 0 !important;
        }

        .error-login {
            margin-bottom: -25% !important;
        }

        .logo-mobile {
            display: flex;
            width: 100%;
            justify-content: center;
            align-items: center;
        }

        .div_btns {
            justify-content: center;
            align-items: center;
            display: flex;
        }

        #file-prev {
            width: 85% !important;
        }

        #modalDoc {
            margin: 3% !important;
        }

        .section,
        .div-footer {
            padding: 10px !important;
        }
    }

    @media screen and (max-width: 320px) {
        .wrap-login100 {
            height: 485px !important;
        }
    }

    .div-banner {
        position: fixed;
        top: 10%;
        left: 5%;
    }


    .fileinput-preview {
        border: none;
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
        display: block;
    }

    .icon-file {
        filter: invert(96%) sepia(9%) saturate(8653%) hue-rotate(156deg) brightness(53%) contrast(61%);
    }
</style>