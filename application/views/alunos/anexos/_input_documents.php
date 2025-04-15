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
    $extension = $path_parths['extension'];
} else {
    $extension = "";
}

?>
<?php  if (!isset($documento) || $documento == null || $documento->getCorrecao() || $documento->getExpirado() ||  !$prestador->getCredenciamento()->isCorrecao()) : ?>
    <?php if (!isset($prestador) || !(isset($prestador) && $documento == null && ($file_name == "doc_titulo_especialista_frente_verso" || $file_name == "doc_residencia_medica_frente_verso" || $file_name == "doc_carteira_vacinacao"))) : ?>
        <div class="col-12 col-sm-6 divDocs <?= $class_name_box ?>" <?= $class_id_box ?> name="<?= $file_name ?>" style="display: none;height: 280px;">
            <div class="form-group fg-line ">
                <p class="f-500 c-black m-b-20">
                    <?= $label_name ?> <span class="colorRed <?= $file_name . "_span" ?>" <?= isset($facultativo) && $facultativo == true ? 'style="display:none;"' : '' ?>> *</span>
                </p>
                <!-- <div class="form-group fg-line">
                    <label for="title">Data de Expedição <span class="colorRed" <?= $expedicao_required == true ? '' : 'style="display:none"' ?>>*</span></label>
                    <input type="text" class="form-control input-sm data_nascimento dataAjustada date-picker somenteNumeros" name="dt_expedicao_<?= $file_name ?>" value="<?= (isset($documento) && $documento->getDataExpedicao() != null) ? $documento->getDataExpedicao()->format('d/m/Y') : ''  ?>"  style="width: 60%;margin-left: 20%;text-align:center;" <?= $expedicao_required == true ? 'required' : '' ?>>
                </div> -->
                <div class="p-0 fileinput fileinput-<?= empty($prestador) || (!empty($prestador) && $urlCompleta == '') ? 'new' : 'exists' ?>" data-provides="fileinput">

                    <div class="fileinput-preview thumbnail center" style="display:flex;justify-content:center;align-items:center;<?= isset($documento) && $documento->getExpirado() == true ? "border: 4px solid red" : "" ?>" data-trigger="fileinput">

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

                    <div class="text-center">
                        <span class="btn btn-info btn-file" style="background-color: <?= GTS_CONFIG_ENV["secondary_color"] ?>; color: #FFF; position: initial!important;">
                            <span class=" fileLab"> Selecionar arquivo </span>
                            <input type="file" name="<?= $file_name ?>" class="arquivo_change <?= $isRequired ? 'required' : '' ?>" nomeArquivo="<?= $label_name ?>" />

                        </span>
                        <a href="#" class="btn btnRemover btn-danger fileinput-exists removerImg" data-id="<?= $urlCompleta ?>" data-dismiss="fileinput">Remover</a>

                    </div>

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
                    <div style="text-align:center; display: block">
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
    @media (max-width: 1129px) {
        .divDocs {
            height: 320px !important;
        }
    }
</style>