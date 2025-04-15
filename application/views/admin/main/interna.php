<div class="card">
    <div class="card-header">
        <h2><i class="<?=$this->module->getFontAwesomeClass()?>"></i> Edição de <?=$this->module->getName()?></h2>
    </div>

    <div class="row">
        <div class="card-body card-padding">
            <div class="col-md-12"><h2  style="margin: 20px 5px; font-size: 20px;">Dados da compra</h2></div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">ID </label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getCode()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Data da Compra </label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getDateCreated()->format('d/m/Y H:i')?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Total da Compra </label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getGrossPaymentFormat()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Valor Liquido </label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getLiquidPaymentFormat()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Status da compra </label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getPaymentStatusString()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Forma de pagamento</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getPaymentMethodToString()?>" >
                </div>
            </div>

            <div class="col-md-12"><h2  style="margin: 20px 5px; font-size: 20px;">Dados do envio</h2></div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Cep de envio</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getBuyShippingCep()?>" >
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group fg-line">
                    <label for="codigo">Logradouro do envio</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getBuyShippingStreet()?> - Nº <?=$this->object->getBuyShippingNumber()?>" >
                </div>
            </div>

             <div class="col-md-3">
                <div class="form-group fg-line">
                    <label for="codigo">Bairro do envio</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getBuyShippingNeighborhood()?>" >
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group fg-line">
                    <label for="codigo">Complemento do envio</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getBuyShippingComplement()?>" >
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group fg-line">
                    <label for="codigo">cidade e Estado</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getBuyShippingCity()?> - <?=$this->object->getBuyShippingState()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Tipo de frete</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getBuyShippingType()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Valor do Frete</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getBuyShippingPriceFormat()?>" >
                </div>
            </div>

            <?php if ($this->object->isApproved()): ?>
            <form action="<?=$this->module->getUrl()?>/salvar_entrega" method="POST">    
            <div class="col-md-4">
                <div class="form-group fg-line">
                    <label for="codigo">Código de Rastreio</label>
                    <input type="hidden" name="buy_id" value="<?=$this->object->getCode()?>">
                    <input type="text" name="track_code" class="form-control input-sm"  value="<?=$this->object->getTrackCode()?>" >
                </div>
                <?php if ($this->object->getBuyShipping() && $this->object->getBuyShipping()->isSended()): ?>
                    <h4 style="margin-top: -22px;">Compra enviada</h4>
                <?php else: ?>    
                    <button type="submit" value="salvar_sended" class="btn btn-success">Salvar e Notificar cliente via email</button>
                <?php endif ?> 
            </div>

            <?php else: ?> 
            <div class="col-md-4">
                <div class="form-group fg-line">
                    <label for="codigo">Código de Rastreio</label>
                    <input type="hidden" name="buy_id" >
                    <input type="text" name="track_code" class="form-control input-sm" value="Aguardando aprovação" disabled >
                </div>
            </div>
            </form>        

            <?php endif ?>

            <div class="col-md-12"><h2  style="margin: 20px 5px; font-size: 20px; width: 100%;">Dados do Cliente</h2></div>

            <div class="col-md-3">
                <div class="form-group fg-line">
                    <label for="codigo">Nome Completo</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getClientFullName()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">CPF</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getClient()->getCpfOnlyNumber()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">telefone</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getClient()->getPhone()?>" >
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group fg-line">
                    <label for="codigo">Ceular</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getClient()->getCellphone()?>" >
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group fg-line">
                    <label for="codigo">Email</label>
                    <input type="text" class="form-control input-sm" disabled value="<?=$this->object->getClient()->getEmail()?>" >
                </div>
            </div>

            <div class="col-md-12"><h2  style="margin: 20px 5px; font-size: 20px; width: 100%;">Itens da compra</h2></div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-body m-t-0">
                        <table class="table table-inner table-vmiddle">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Sabor</th>
                                    <th>Quantidade</th>
                                    <th>Valor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($this->object->getBuyLogs() as $key => $log): ?>
                                <tr>  
                                    <td><?=$log->getProductName()?></td>
                                    <td><?=$log->getProductSabor()?></td>
                                    <td><?=$log->getQuantity()?></td>
                                    <td><?=$log->getTotalValueFormat()?></td>
                                </tr>
                                <?php endforeach ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a href="<?=$this->module->getUrl()?>" class="btn btn-default m-t-10 m-l-10" style="margin-bottom: 25px;">Voltar</a>
</div>
