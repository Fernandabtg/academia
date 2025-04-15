<?php
$comercial = isset($comercial) ? '_comercial' : '';

if (isset($prestador) && ($prestador->getAddress() != '') && ($prestador->getAddress()->getTipo() == 'Residencial')) {
  $address = $prestador->getAddress();
}

$states = [
  "AC" => "Acre",
  "AL" => "Alagoas",
  "AP" => "Amapá",
  "AM" => "Amazonas",
  "BA" => "Bahia",
  "CE" => "Ceará",
  "DF" => "Distrito Federal",
  "ES" => "Espírito Santo",
  "GO" => "Goiás",
  "MA" => "Maranhão",
  "MT" => "Mato Grosso",
  "MS" => "Mato Grosso do Sul",
  "MG" => "Minas Gerais",
  "PA" => "Pará",
  "PB" => "Paraíba",
  "PR" => "Paraná",
  "PE" => "Pernambuco",
  "PI" => "Piauí",
  "RJ" => "Rio de Janeiro",
  "RN" => "Rio Grande do Norte",
  "RS" => "Rio Grande do Sul",
  "RO" => "Rondônia",
  "RR" => "Roraima",
  "SC" => "Santa Catarina",
  "SP" => "São Paulo",
  "SE" => "Sergipe",
  "TO" => "Tocantins"
];

?>
<div class="col-md-6">
    <div class="form-group fg-line">
        <label class=" fl">CEP (busca automática) <span>*</span></label>
        <input type="text" <?= isset($beneficiario) ? 'data-valida-cidade="1"' : '' ?> name="cep<?= $comercial ?>" data-key="beneficiario" id="cep<?= $comercial ?>" class="cep form-control input-sm required somenteNumeros" value="<?= isset($address) && $address && $address->getCep() ? $address->getCep() : (isset($old_post) ? $old_post['cep' . $comercial] : null) ?>">
    </div>
</div>

<div class="col-md-6">
    <div class="form-group fg-line">
        <label class="fl">Complemento</label>
        <input type="text" maxlength="30" name="complemento<?= $comercial ?>" id="complemento<?= $comercial ?>" value="<?= isset($address) && $address ? $address->getComplement() : (isset($old_post) ? $old_post['complemento' . $comercial] : null) ?>" class="form-control input-sm">
    </div>
</div> 

<div class="col-md-8">
    <div class="form-group fg-line">
        <label class="fl">Endereço <span>*</span></label>
        <input type="text" tabindex="-1" maxlength="40" name="endereco<?= $comercial ?>" id="endereco<?= $comercial ?>" value="<?= isset($address) && $address ? $address->getAddress() : (isset($old_post) ? $old_post['endereco' . $comercial] : null) ?>" class="form-control endereco<?= $comercial ?> input-sm">
    </div>
</div>

<div class="col-md-4">
    <div class="form-group fg-line">
        <label class="fl">Nº <span>*</span></label>
        <input type="text" maxlength="4"  name="numero<?= $comercial ?>" id="numero<?= $comercial ?>" value="<?= isset($address) && $address ? $address->getNumber() : (isset($old_post) ? $old_post['numero' . $comercial] : null) ?>" class="form-control numero<?= $comercial ?> required input-sm somenteNumeros">
    </div>
</div>

<div class="col-md-4">
    <div class="form-group fg-line">
        <label class="fl">Bairro <span>*</span></label>
        <input type="text" maxlength="30" tabindex="-1" name="bairro<?= $comercial ?>" id="bairro<?= $comercial ?>" class="form-control bairro<?= $comercial ?> input-sm" value="<?= isset($address) && $address ? $address->getNeighborhood() : (isset($old_post) ? $old_post['bairro' . $comercial] : null) ?>">
    </div>
</div>

<div class="col-md-4">
    <div class="form-group fg-line">
        <label class="fl">Cidade <span>*</span></label>
        <input type="text" maxlength="30" tabindex="-1" name="cidade<?= $comercial ?>" value="<?= isset($address) && $address ? $address->getCity() : (isset($old_post) ? $old_post['cidade' . $comercial] : null) ?>" id="cidade<?= $comercial ?>" class="form-control cidade<?= $comercial ?> input-sm">
    </div>
</div>

<div class="col-md-4" style="display: none !important;">
    <div class="form-group fg-line">
        <label class="fl"></label>
        <input type="hidden" tabindex="-1" name="tipo_logradouro<?= $comercial ?>" value="<?= isset($address) && $address ? $address->getTipoLogradouro() :(isset($old_post) ? $old_post['tipo_logradouro' . $comercial] : null) ?>" id="tipo_logradouro<?= $comercial ?>" class="form-control tipo_logradouro<?= $comercial ?> input-sm">
    </div>
</div>

<div class="col-md-4">
    <div class="form-group fg-line">
        <label class=" fl">Estado <span>*</span></label>
        <div class="styled-select">
            <select class="form-control estado<?= $comercial ?> input-sm selectpicker" name="estado<?= $comercial ?>" id="estado<?= $comercial ?>" >
            <option value="" selected>Selecione</option>
            <?php foreach ($states as $key => $value) : ?>
                <option <?= (isset($address) && $address->getState() == $key ? 'selected' : (isset($old_post) && $old_post['estado' . $comercial] == $key ? 'selected' : '')) ?> value=<?= $key ?>><?= $value ?></option>
            <?php endforeach ?>
            </select>
        </div>
    </div>
</div>

