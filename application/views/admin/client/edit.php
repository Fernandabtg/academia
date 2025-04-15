<div class="card">
    <div class="card-header">
        <h2><i class="<?=$this->module->getFontAwesomeClass()?>"></i> Edição de <?=$this->module->getName()?></h2>
    </div>

    <div class="row">
        <div class="card-body card-padding">

            <div class="col-md-12"><h2  style="margin: 20px 5px; font-size: 20px; width: 100%;">Dados do Cliente</h2></div>

            <div class="col-md-3">
                <div class="form-group fg-line">
                    <label for="codigo">Nome Completo</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getFullName()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">CPF</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getCpfOnlyNumber()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">telefone</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getPhone()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Celular</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getCellphone()?>" >
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group fg-line">
                    <label for="codigo">Email</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getEmail()?>" >
                </div>
            </div>

            <div class="col-md-12"><h2  style="margin: 20px 5px; font-size: 20px; width: 100%;">Dados Endereço</h2></div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Cep de envio</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getCep()?>" >
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group fg-line">
                    <label for="codigo">Logradouro do envio</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getStreet()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Numero</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getNumber()?>" >
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group fg-line">
                    <label for="codigo">Bairro do envio</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getNeighborhood()?>" >
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group fg-line">
                    <label for="codigo">Complemento do envio</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getComplement()?>" >
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group fg-line">
                    <label for="codigo">cidade e Estado</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getCity()?> - <?=$this->object->getStateUF()?>" >
                </div>
            </div>
        
        </div>    
        </div>
        <a href="<?=$this->module->getUrl()?>" class="btn btn-default m-t-10 m-l-10" style="margin-bottom: 25px; margin-left: 15px;">Voltar</a>
    </div>
</div>
