<?php $documentos = $object->getPrestador()->getDocumentos();
$label_graduacao = "Graduação ";
$label_residencia = "Residência Médica ";
$label_qualificacoes = "Qualificações Acadêmicas ";
$label_eqp_medica = "Gestor da Equipe / Equipe Médica ";
$tipo_prestador = $object->getPrestador()->getTipoPrestadorFormated();

switch ($tipo_prestador) {
    case 'Fisioterapeuta':
    case 'Fisioterapeuta Externo':
        $label_residencia = "Especialização ";
        break;
    case 'Fonoaudiólogo(a)':
        $label_residencia = "Especialização ";
        break;
    case 'Enfermeira Obstetra Externo':
        $label_residencia = "Especialização ";
        break;
    case 'Enfermeiro Cordão Umbilical':
        $label_residencia = "Empresa ";
        $label_graduacao = "Formação ";
        break;
    case 'Doula':
        $label_residencia = "Especialização ";
        $label_graduacao = "Formação ";
        break;
    case 'Instrumentador(a)':
        $label_residencia = "Especialização ";
        $label_graduacao = "Curso de Instrumentação Cirurgica ";
        $label_eqp_medica = "Equipe/Nome do Cirurgião";
        break;
    case 'Fotógrafo':
        $label_residencia = "Especialização ";
        $label_graduacao = "Formação ";
        break;
    case 'Obstetriz':
        $label_residencia = "Especialização ";
        $label_graduacao = "Graduação ";
        break;
    default:
        break;
}

?>

<div class="colab-min row removerBorderBoxMobile" style="height: unset; padding:20px 5px 20px 5px;">

    <div id="tirar_borda_0" class="col-lg-12 p-0 d-flex border-titulo">
        <h4 style="width: 100%; padding: 10px 0 10px 0; color:black; text-align: left;">
            Dados do <?= $object->getPrestador()->getTipoPrestadorFormated() ?></h4>
    </div>
    <div class="prestador p-2">

        <div class="clearfix"></div>

        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Instituição
                    <?php foreach ($object->getPrestador()->getInstituicoes() as $key => $value) : ?>
                        <span class=" textBlack"><?= $value->getNome() ?></span>
                    <?php endforeach ?>
                </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Função <span class=" textBlack"> <?= $object->getPrestador()->getTipoPrestador()->getNome() ?><?= $object->getPrestador()->getProvisorio() ? " - Eventual" : "" ?></h5></span> </label>
            </div>
        </div>
        <?php if ($object->getPrestador()->getCrm() != NULL || $object->getPrestador()->getCrm() != '') : ?>
            <div class="col-md-4">
                <div class="form-group mbzero">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column"><?= $object->getPrestador()->ajustarConselhoRegional() ?> <span class=" textBlack"> <?= $object->getPrestador()->getCrm() ?></span> </label>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($object->getPrestador()->getEspecializacao() != NULL || $object->getPrestador()->getEspecializacao() != '') : ?>
            <div class="col-md-4">
                <div class="form-group mbzero">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">Especialidade Principal
                        <span class=" textBlack"><?= $object->getPrestador()->getEspecializacao()->getNome() ?></span>
                    </label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mbzero">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">Especialidades (2)
                        <?php foreach ($object->getPrestador()->getEspecializacoes2() as $key => $value) : ?>
                            <span class=" textBlack"><?= $value->getNome() ?></span>
                        <?php endforeach ?>
                    </label>
                </div>
            </div>
        <?php endif; ?>
        <!-- <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Vinculado a Equipe: <span class=" textBlack"> <?= $object->getPrestador()->getCorpoClinico() ?></span> </label>
            </div>
        </div> -->
        <!-- <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Equipe Médica: <span class=" textBlack"> <?= $object->getPrestador()->getEquipeMedica() ?></span> </label>
            </div>
        </div> -->
        <!-- <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column"><?= $label_eqp_medica ?><span class=" textBlack"> <?= $object->getPrestador()->getGestorEquipe() ?></span> </label>
            </div>
        </div> -->

        <!-- <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Área de Atuação: <span class=" textBlack">
                        <?php $areaAtuacao = explode(";", $object->getPrestador()->getAreaAtuacao()); ?>
                        <?php foreach ($areaAtuacao as $valor) : ?>
                            <?= $valor ?><br />
                        <?php endforeach; ?></span> </label>
            </div>
        </div> -->
        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Possui equipe de Retaguarda? <span class=" textBlack"> <?= $object->getPrestador()->getEqpRetaguarda() ? "Sim" : "Não" ?></span> </label>
            </div>
        </div>
        <?php if ($object->getPrestador()->getEqpRetaguarda()) : ?>
            <div class="col-md-4">
                <div class="form-group mbzero" style="display:inline;">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">Descrição da Equipe de Retaguarda <span class=" textBlack"> <?= $object->getPrestador()->getDescEqpRetaguarda() ?></span> </label>
                </div>
            </div>
        <?php endif; ?>

        <div class="clearfix"></div>

        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Nome do <?= $object->getPrestador()->getTipoPrestadorFormated() ?> <span class=" textBlack"> <?= $object->getPrestador()->getName() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Nome do Crachá <span class=" textBlack"> <?= $object->getPrestador()->getNameCracha() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">CPF <span class=" textBlack"> <?= $object->getPrestador()->getCpf() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Nacionalidade <span class=" textBlack"> <?= $object->getPrestador()->getNacionalidade() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">País <span class=" textBlack"> <?= $object->getPrestador()->getPais() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Gênero <span class=" textBlack"> <?= $object->getPrestador()->getGenderString() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Data de Nascimento <span class=" textBlack"> <?= $object->getPrestador()->getDataNascimentoFormated() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Nome da Mãe <span class=" textBlack"> <?= $object->getPrestador()->getNomeMae() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Nome do Pai <span class=" textBlack"> <?= $object->getPrestador()->getNomePai() ?></span> </label>
            </div>
        </div>
        <!-- <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Estado Civíl: <span class=" textBlack"> <?= $object->getPrestador()->getEstadoCivil() ?></span> </label>
            </div>
        </div> -->
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Identidade <span class=" textBlack"> <?= $object->getPrestador()->getRg() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Orgão Expedidor <span class=" textBlack"> <?= $object->getPrestador()->getOrgaoEmissorRg() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Estado de Expedição <span class=" textBlack"> <?= $object->getPrestador()->getUfEmissor() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Data de Expedição <span class=" textBlack"> <?= $object->getPrestador()->getDataExpedicaoRGFormated() ?></span> </label>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Graduação (Nome da Instituição) <span class=" textBlack"> <?= $object->getPrestador()->getGraduacao() ?></span> </label>
            </div>
        </div>
        <?php if (count($object->getPrestador()->getResidencias()) > 0) : ?>
            <div class="col-md-4">
                <div class="form-group mbzero" style="display:inline;">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">Residências Médicas:<span class=" textBlack"> 
                    <?php foreach ($object->getPrestador()->getResidencias() as $valor) : ?>
                            <?= $valor->getSituacao() ?> - <?= $valor->getDescricao() ?> <br />
                        <?php endforeach; ?></span> </label>
                </div>
            </div>
        <?php endif; ?>
       
        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Ano de Formação<span class=" textBlack"> <?= $object->getPrestador()->getDataFormacao() ?></span> </label>
            </div>
        </div>

        <div class="clearfix"></div>

        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Idiomas<span class=" textBlack"> <?= $object->getPrestador()->getIdiomas() ?></span> </label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column"> Qualificações Acadêmicas - Tema<span class=" textBlack">
                    <?php foreach ($object->getPrestador()->getQualificacoes() as $valor) : ?>
                        <?= $valor->getTitulo() ?> - <?= $valor->getDescricao() ?> <br />
                    <?php endforeach; ?></span> </label>
            </div>
        </div>

    <div class="clearfix"></div>
    <br>

        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">E-mail <span class=" textBlack"> <?= $object->getPrestador()->getEmail() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">E-mail Comercial <span class=" textBlack"> <?= $object->getPrestador()->getEmailComercial() ?></span> </label>
            </div>
        </div>
      
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Contato Residencial <span class=" textBlack"> <?= $object->getPrestador()->getContatoResidencial() ?></span> </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mbzero">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Contato Comercial <span class=" textBlack"> <?= $object->getPrestador()->getContatoComercial() ?></span> </label>
            </div>
        </div>

        <!-- <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">2º Gestor Equipe Médica: <span class=" textBlack"> <?= $object->getPrestador()->getSegGestorEquipe() ?></span> </label>
            </div>
        </div> -->

        <?php foreach ($object->getPrestador()->getEspecializacoes2() as $key => $value) : ?>
            <?php if ($value->getNome() == 'Pediatra' || $value->getNome() == 'Neonatologista') : ?>
                <div class="col-md-4">
                    <div class="form-group mbzero" style="display:inline;">
                        <label class="text-secondary col-lg-12 text-left d-flex flex-column">Reanimação Neonatal <span class=" textBlack"> <?= $object->getPrestador()->getReanimacaoNeonatal() ?></span> </label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mbzero" style="display:inline;">
                        <label class="text-secondary col-lg-12 text-left d-flex flex-column">Equipe obstétrica <span class=" textBlack"> <?= $object->getPrestador()->getEquipeObstetrica() ?></span> </label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mbzero" style="display:inline;">
                        <label class="text-secondary col-lg-12 text-left d-flex flex-column">Locais de trabalho <span class=" textBlack"> <?= $object->getPrestador()->getLocaisTrabalho() ?></span> </label>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach ?>
        <div class="clearfix"></div>
        <!-- <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Indicação Médica: <span class=" textBlack"> <?= $object->getPrestador()->getIndicacaoMedica() ?></span> </label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">2ª Indicação Médica: <span class=" textBlack"> <?= $object->getPrestador()->getIndicacaoMedica2() ?></span> </label>
            </div>
        </div> -->

        <div class="clearfix"></div>
        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Linkedin <span class=" textBlack"> <?= $object->getPrestador()->getUrlLinkedin() ?></span> </label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Nº Currículo Lattes <span class=" textBlack"> <?= $object->getPrestador()->getLattes() ?></span> </label>
            </div>
        </div>

        <div class="clearfix"></div>

        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">CEP <span class=" textBlack"> <?= $object->getPrestador()->getAddress()->getCep() ?></span> </label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Endereço <span class=" textBlack"> <?= $object->getPrestador()->getAddress()->getAddress() ?></span> </label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Nº <span class=" textBlack"> <?= $object->getPrestador()->getAddress()->getNumber() ?></span> </label>
            </div>
        </div>
        <?php if ($object->getPrestador()->getAddress()->getComplement() != NULL || $object->getPrestador()->getAddress()->getComplement() != '') : ?>
            <div class="col-md-4">
                <div class="form-group mbzero" style="display:inline;">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">Complemento <span class=" textBlack"> <?= $object->getPrestador()->getAddress()->getComplement() ?></span> </label>
                </div>
            </div>
        <?php endif; ?>
        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Bairro <span class=" textBlack"> <?= $object->getPrestador()->getAddress()->getNeighborhood() ?></span> </label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Cidade <span class=" textBlack"> <?= $object->getPrestador()->getAddress()->getCity() ?></span> </label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group mbzero" style="display:inline;">
                <label class="text-secondary col-lg-12 text-left d-flex flex-column">Estado <span class=" textBlack"> <?= $object->getPrestador()->getAddress()->getState() ?></span> </label>
            </div>
        </div>

        <div class="clearfix"></div>
        <?php if ($object->getPrestador()->getAddressComercial()) : ?>
            <h4 class="titulo" style="width: 100%; display: flex; justify-content: start ; color:<?= GTS_CONFIG_ENV['secondary_color'] ?>; text-align: left;margin-top: 20px; margin-left: 20px;">
                <i class="fas fa-building"></i> Endereço Comercial
            </h4>

            <div class="col-md-4">
                <div class="form-group mbzero" style="display:inline;">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">CEP <span class=" textBlack"> <?= $object->getPrestador()->getAddressComercial()->getCep() ?></span> </label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mbzero" style="display:inline;">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">Endereço <span class=" textBlack"> <?= $object->getPrestador()->getAddressComercial()->getAddress() ?></span> </label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mbzero" style="display:inline;">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">Nº <span class=" textBlack"> <?= $object->getPrestador()->getAddressComercial()->getNumber() ?></span> </label>
                </div>
            </div>
            <?php if ($object->getPrestador()->getAddressComercial()->getComplement() != NULL || $object->getPrestador()->getAddressComercial()->getComplement() != '') : ?>
                <div class="col-md-4">
                    <div class="form-group mbzero" style="display:inline;">
                        <label class="text-secondary col-lg-12 text-left d-flex flex-column">Complemento <span class=" textBlack"> <?= $object->getPrestador()->getAddressComercial()->getComplement() ?></span> </label>
                    </div>
                </div>
            <?php endif; ?>
            <div class="col-md-4">
                <div class="form-group mbzero" style="display:inline;">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">Bairro <span class=" textBlack"> <?= $object->getPrestador()->getAddressComercial()->getNeighborhood() ?></span> </label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mbzero" style="display:inline;">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">Cidade <span class=" textBlack"> <?= $object->getPrestador()->getAddressComercial()->getCity() ?></span> </label>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mbzero" style="display:inline;">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">Estado <span class=" textBlack"> <?= $object->getPrestador()->getAddressComercial()->getState() ?></span> </label>
                </div>
            </div>
        <?php endif; ?>
        <div class="clearfix"></div>
        <div id="tirar_borda_0" class="border-titulo" style="margin-top:20px;"></div>
        <div class="div-docs" style="margin: 3% 5% 2% 0%; display: inline-flex;width: 100%;">
            <div class="col-md-4" style="margin-right:20px">
                <div class="form-group mbzero" style="display:inline;">
                    <label class="text-secondary col-lg-12 text-left d-flex flex-column">Clique no ícone ao lado do documento correspondente para visualizá-lo<span class=" textBlack"><b>Documentos</b></span> </label>
                </div>
            </div>
            <div class="col-md-8" style="display: inline-flex; flex-wrap: wrap">
                <?php foreach ($object->getPrestador()->getDocumentos() as $key => $documento) : ?>
                    <?php if ($documento->getLabelNomeDocSalesforce() != 'Comprovante CRM' && $documento->getLabelNomeDocSalesforce() != 'Comprovante CRO') : ?>
                        <div class="br-5 documento-escolhido mb-2 text-left" style="background:#f3ffff;border: 1px solid #004550">
                            <h6 class="textTitulo mb-1 mt-0" style="font-size:.95em;"><?= $documento->getLabelNomeDocSalesforce() ?></h6>
                            <a href="<?= $baseUrl . $documento->getUrlCompleta() ?>" target="_blank" data-id="outro_arquivo_<?= $documento->getLabelTypeDocSalesforce() . '_' . $key ?>" style="margin-left: 0!important;">
                                
                                <img src="<?= $baseUrl ?>assets/img/icons/ICONE-PORTAL_3.svg" class="icon-svg-docs">                    
                                
                            </a>
                            <h6 class="textTitulo mb-1 mt-0" style="<?= $documento->getDataExpedicao() ? 'display: block' : 'display: none' ?>; font-size:.85em;">Data de Expedição: <?= $documento->getDataExpedicaoFormatada() ?></h6>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div> 
        </div>
    </div>
    <div id="tirar_borda_0" class="border-titulo" style="margin-top:20px;"></div>

    <button onclick="modalDesistir()" class="buttonDesistir login100-form-btn" style="width: 300px;background-color:#FFF;color: #104f58; border: 2px solid #104f58;"> Desistir do Credenciamento</button>
</div>

<style>

    .icon-svg-docs {
        width: 23px !important;
        height: 36px !important;
        margin-left: 10px;
        margin-right: 20px;
        margin-bottom: 0px !important;
        filter: invert(30%) sepia(13%) saturate(4644%) hue-rotate(149deg) brightness(40%) contrast(101%);
    }
    .colab-min {
        margin-left: 3%;
        margin-right: 3%;
        margin-bottom: 2%;
        border: 1px solid #eae8e6 !important;
        border-radius: 10px;
        font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>' !important;
        font-size: 14px !important;
    }
    .textTitulo {
        text-align: center;
        color: #004550;
        margin-right: 20px;
    }

    .col-md-4 {
        word-wrap: break-word;
    }

    #tirar_borda_0 {        
        padding: 0 2% !important;
    }
    
    @media(min-width:1000px){
        .buttonDesistir{
        float:right;        
        margin: 10px 10px 10px 0px !important;
    }
    }
    @media(max-width: 768px) {
        /* .colab-min {
            width: 90% !important;
        } */

        /* #tirar_borda_0 {
            width: 90% !important;
            margin-left: 15% !important;
        } */

        #tirar_borda_0 h4 {
            margin-left: 20px !important;
        }

        .div-docs {
            flex-direction: column;
        }
        
        .buttonDesistir {
            width: 100%;            
            margin: 10px 0px 10px 0px !important;
        }

        .documento-escolhido {
            width: 100% !important;
            margin-left: 10% !important;
        }

        .col-lg-12 {
            margin-left: 3px !important;
        }

        /* .titulo,
        a,
        button {
            margin-left: 15% !important;
        } */

        .card-header {
            display: inline-flex;
            width: 100%;
        }

        /* .xs-column-reverse {
            margin-left: 4%;
        } */
    }

    @media (min-width: 768px) and (max-width: 992px) {
        .documento-escolhido {
            width: 40% !important;
            margin-left: 5% !important;
        }
    }

    .border_bottom {
        border-bottom: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }

    .border-titulo {
        border-bottom: 1px solid #eae8e6 !important;
        margin-bottom: 20px;
    }
    
    label span {
        margin-bottom: 3px;
    }
    .p-0 {
        padding: 0 !important;
    }

    .d-flex {
        display: -webkit-box !important;
        display: -ms-flexbox !important;
        display: flex !important;
    }

    .border-color-cinza {
        border-color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
    }

    .col-lg-12 {
        position: relative;
        width: 100%;
        min-height: 1px;
        padding-right: 15px;
        padding-left: 15px;
    }


    .big-font {
        font-weight: 700 !important;
        font-size: 18px !important;
    }

    .abrir_dados {
        -moz-transition: transform 1s;
        -webkit-transition: transform 1s;
        transition: transform 1s;
    }

    .form-group label {
        font-weight: normal;
        color: #667085;
        display: -webkit-flex;
        margin-top: 10px !important;
        margin-bottom: 20px !important;
        flex-direction: column-reverse !important;
    }

    .col-form-label {
        padding-top: calc(0.375rem + 1px);
        padding-bottom: calc(0.375rem + 1px);
        margin-bottom: 0;
        font-size: inherit;
        line-height: 1.5;
    }

    .bg-azul-claro {
        background-color: #b0f7ee9c;
    }

    .br-5 {
        border-radius: 5px;
    }

    .documento-escolhido {
        padding: 15px;
        display: inline-flex;
        justify-content: center;
        box-sizing: border-box;
        border-radius: 10px;
        margin-bottom: 8px;
        margin-top: 8px;
        width: 30%;
        height: 65px;
        margin: 8px;
        margin-left: 0%;
        flex-direction: row-reverse;
        justify-content: flex-end;
        align-items: center;
    }

    .mb-2,
    .my-2 {
        margin-bottom: 0.5rem !important;
    }

    .fas,
    .fa {
        font-size: 14px;
    }

    .titulo {
        width: 90% !important;
        padding-bottom: 10px;
        border-bottom: 1px solid #00948052;
    }
</style>

<script>
    function abrir_dados() {
        $(".prestador").toggle();
        $(this).toggleClass("flip");
    };
</script>