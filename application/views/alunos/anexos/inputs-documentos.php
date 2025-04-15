<?php

use Helpers\List_data_helper;

$isRequired = $required ?? false;
$class_name_box = $class_name_box ?? '';
$facultativo = $facultativo ?? '';

$class_id_box =  isset($class_id_box) ? 'id="' . $class_id_box . '"' : '';

$hasPrestador = true;
$hasPrestador = (isset($prestador) && $prestador);

$url = $hasPrestador ? $prestador->getArquivoDoc($file_name) : "";
$urlCompleta = $hasPrestador ? $prestador->getUrlDoc($file_name) : "";
$documento = $hasPrestador ? $prestador->getArquivoObject($file_name) : null;
if ($url != "") {
    $path_parths = pathinfo($url);
    $extension = strtolower($path_parths['extension']);    
} else {
    $extension = "";
}

?>
<?php  if (!isset($documento) || $documento == null || $documento->getCorrecao() || $documento->getExpirado() ||  !$prestador->getCredenciamento()->isCorrecao()) : ?>
    <?php if (!isset($prestador) || !(isset($prestador) && $prestador->getTipoPrestador()->getNome() != 'Residente' && $documento == null && ($file_name == "doc_carteira_vacinacao") || !(isset($prestador) && $prestador->getTipoPrestador()->getNome() == 'Residente' && $prestador->getPassword() == null || !(isset($prestador) && $prestador->getTipoPrestador()->getNome() == 'Residente' && $documento == null && ($file_name == "doc_carteira_vacinacao"))))) : ?>
        <div class="col-md-6 divDocs <?= $class_name_box ?>" <?= $class_id_box ?> name="<?= $file_name ?>" style="display: none; ">
            <div class="fg-line">
                <p class="f-500 c-black m-b-20 text-center" style="margin-bottom: 5px !important;">
                    <?= $label_name ?> <span class="<?= $file_name . "_span" ?>" <?= isset($facultativo) && $facultativo == true ? 'style="display:none;"' : '' ?>> *</span>
                </p>
                <!-- <div class="form-group fg-line">
                    <label for="title">Data de Expedição <span class="colorRed" <?= $expedicao_required == true ? '' : 'style="display:none"' ?>>*</span></label>
                    <input type="text" class="form-control input-sm data_nascimento dataAjustada date-picker somenteNumeros" name="dt_expedicao_<?= $file_name ?>" value="<?= (isset($documento) && $documento->getDataExpedicao() != null) ? $documento->getDataExpedicao()->format('d/m/Y') : ''  ?>"  style="width: 60%;margin-left: 20%;text-align:center;" <?= $expedicao_required == true ? 'required' : '' ?>>
                </div> -->
                <div class="p-0 fileinput fileinput-<?= empty($prestador) || (!empty($prestador) && $urlCompleta == '') ? 'new' : 'exists' ?>" data-provides="fileinput">

                    <div class="fileinput-new" style="height: 100%; width: 250px;">
                        <div class="btn btn-file">
                            <img class="icon-file" src="<?= $baseUrl ?>assets/img/icons/ICONE-PORTAL_2.svg" style="height: 30px;margin: 20px;">
                            <p style=" text-transform: math-auto;color:<?= GTS_CONFIG_ENV['primary_color'] ?>">Selecione o arquivo PNG,<br/> JPG ou PDF.</p>
                            <input type="file" name="<?= $file_name ?>" class="arquivo_change <?= $isRequired ? 'required' : '' ?>" nomeArquivo="<?= $label_name ?>" />
                        </div>
                        <label style="margin: 12px;color:<?= GTS_CONFIG_ENV['secondary_color'] ?>"> Clique para selecionar o arquivo. </label>
                    </div>
                    <div id="file-prev" class="fileinput-exists" style="width:100%;">
                        <div style="display: flex;width: 100%; height: 100%; justify-content: center;align-items: center;">
                            <img class="icon-preview" src="<?= $baseUrl ?>assets/img/icons/ICONE-PORTAL_3.svg" style="height: 30px;margin: 20px;">
                                <a class="col-md-8 f-500 c-black text-center" style="display:flex; width: 200px; align-items:center; justify-content: center; text-decoration: underline; text-align: center;">
                                    <?= $label_name ?> <span class="<?= $file_name . "_span" ?>"></span>
                                </a>
                            <div id="<?= $file_name ?>" onclick="ModalDoc(this)" class="fileinput-preview thumbnail fileinput-exists" style="color: transparent;">
                                <?php if ($hasPrestador) : ?>
                                    <?php if ($extension == "pdf") : ?>
                                        <div>
                                            <img id="<?= $file_name ?>" src="<?= base_url() ?>assets\img\pdficon.png">
                                        </div>
                                    <?php elseif ($extension == "jpg" || $extension == "jpeg" || $extension == "png" || $extension == "gif" || $extension == "jfif" || $extension == "jpe" || $extension == "bmp" || $extension == "svg") : ?>
                                        <img id="<?= $file_name ?>" src="<?= $url ?>">
                                    <?php elseif ($extension != "") : ?>
                                        <img id="<?= $file_name ?>" src="<?= base_url() ?>assets\img\generic_img.png">
                                    <?php endif ?>
                                <?php endif ?>
                            </div>
                            <a href="#" class="btn btnRemover fileinput-exists removerImg" data-dismiss="fileinput" style="margin-top: -30px;">
                                <i class="fa fa-times" style="margin-right: 10px;margin-top: 3px;color: #a5a5a5;" ></i>
                            </a>
                        </div>
                    </div>
                  
                        <!-- <?php if ($hasPrestador) : ?>
                            <?php if ($extension == "pdf") : ?>
                                <div>
                                    <img id="<?= $file_name ?>" src="<?= base_url() ?>assets\img\pdficon.png">
                                </div>
                            <?php elseif ($extension == "jpg" || $extension == "jpeg" || $extension == "png" || $extension == "gif" || $extension == "jfif" || $extension == "jpe" || $extension == "bmp" || $extension == "svg") : ?>
                                <img id="<?= $file_name ?>" src="<?= $url ?>">
                            <?php elseif ($extension != "") : ?>
                                <img id="<?= $file_name ?>" src="<?= base_url() ?>assets\img\generic_img.png">
                            <?php endif ?>

                        <?php endif ?> -->

                </div>

                <?php if ($file_name == "doc_carteira_vacinacao") : ?>
                    <div style="text-align:center; display: block">
                        <label>
                            <input type="checkbox" id="recusa_vacinacao" name="recusa_vacinacao" <?= (isset($prestador) && $prestador->getRecusaComprovanteVacinacao() == true) ? "checked" : "" ?> />
                            Declaro que recuso compartilhar minha Carteira de Vacinação.          
                        </label>
                    </div>
                <?php endif; ?>
                <?php if (!isset($prestador) && ($file_name == "doc_titulo_especialista_frente_verso" || $file_name == "doc_residencia_medica_frente_verso")) : ?>
                    <div style="text-align:center; display: none">
                        <label>
                            <input type="checkbox" id="nao_possuo_<?=$file_name?>" name="nao_possuo_<?=$file_name?>" <?= (isset($prestador) && $prestador->getRecusaComprovanteVacinacao() == true) ? "checked" : "" ?> />
                            Não possuo.          
                        </label>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif ?>
<?php endif ?>

<style>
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
        
    }
    .other-file{
        margin-bottom: 40px;
    }
    .icon-file {
       filter: invert(96%) sepia(9%) saturate(8653%) hue-rotate(156deg) brightness(53%) contrast(61%);
    }
    #file-prev {
        background: #f1f1f1;
        margin: 0 !important;
        height: 75px;
        border-radius: 10px;
        border: 1px solid #9d9b9b;
    }
    .fileinput {
        display: flex !important;
        justify-content: center;
    }
    .fg-line {
      padding: 10px;
    }

    @media (max-width:990px) {
        .other-file{
        margin-bottom: 0px;
    }
    }
</style>