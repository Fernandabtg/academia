<div class="card">
    <div class="card-header">
        <h2><i class="<?=$this->module->getFontAwesomeClass()?>"></i> Atualizar dados cadastrais</h2>
    </div>

    <div class="card-body card-padding">
        <form role="form" action="<?=$baseUrl?>medico/configuracoes-edit/<?=$object->getId()?>" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group fg-line">
                        <label for="name">Nome</label>
                        <input type="text" class="form-control input-sm" readonly id="name" <?=getRetryInput('name')?> value="<?=$object->getName()?>" name="name" placeholder="Preencha um nome">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group fg-line">
                        <label for="email">Email</label>
                        <input type="text" class="form-control input-sm" readonly id="email" <?=getRetryInput('email')?> value="<?=$object->getEmail()?>" name="email" placeholder="Preencha um email">
                    </div>
                </div>
                
                

                <div class="col-md-4">
                    <div class="form-group fg-line">
                        <label for="cpf">CPF*</label>
                        <input type="text" class="form-control input-sm cpf" required id="cpf" <?=getRetryInput('cpf')?> value="<?= isset($object) && $object->getCpf() != null ?  $object->getCpf() : '' ?>" name="cpf" placeholder="Preencha um cpf">
                        <span class="error" id="errorCpf" style="color: red; display: none; margin-top: 5px;position: absolute;">Cpf inválido</span>
                    </div>
                </div>


                <div class="col-md-4">
                    <div class="form-group fg-line">
                        <label for="senha">Senha Atual</label>
                        <input type="password" class="form-control input-sm" id="senha_atual" <?=getRetryInput('senha_atual')?>  name="senha_atual" placeholder="Sua senha atual">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group fg-line">
                        <label for="senha">Nova Senha</label>
                        <input type="password" class="form-control input-sm" id="senha" <?=getRetryInput('senha')?>  name="senha" placeholder="Preencha uma senha nova">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group fg-line">
                        <label for="senha_confirma">Confirmar nova Senha</label>
                        <input type="password" class="form-control input-sm" id="senha_confirma" <?=getRetryInput('senha_confirma')?>  name="senha_confirma" placeholder="Confirme sua nova senha">
                    </div>
                </div>

        <?php /*
                <div class="col-md-3">
                    <div class="form-group fg-line">
                        <label for="cep">CEP</label>
                        <input type="text" class="form-control input-sm cep" name="cep" value="<?= isset($object) && $object->getAddress() != null ?  $object->getAddress()->getCep() : '' ?>"  placeholder="Digite seu cep"  >
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group fg-line">
                        <label for="logradouro">Logradouro</label>
                        <input type="text" class="form-control input-sm" id="address" value="<?= isset($object) && $object->getAddress() != null ?  $object->getAddress()->getAddress() : '' ?>" name="logradouro" placeholder="Digite seu endereço" >
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group fg-line">
                        <label for="numero">Numero</label>
                        <input type="text" class="form-control input-sm" name="numero" value="<?= isset($object) && $object->getAddress() != null ?  $object->getAddress()->getNumber() : '' ?>"placeholder="Digite seu número">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group fg-line">
                        <label for="bairro">Bairro</label>
                        <input type="text" class="form-control input-sm" id="neighborhood" value="<?= isset($object) && $object->getAddress() != null ?  $object->getAddress()->getNeighborhood() : '' ?>"  name="bairro" placeholder="Digite seu bairro" >
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group fg-line">
                        <label for="complemento">Complemento</label>
                        <input type="text" class="form-control input-sm" name="complemento" value="<?= isset($object) && $object->getAddress() != null ?  $object->getAddress()->getComplement() : '' ?>" placeholder="Digite um complemento">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group fg-line">
                        <label for="cidade">Cidade</label>
                        <input type="text" class="form-control input-sm" id="city" value="<?= isset($object) && $object->getAddress() != null ?  $object->getAddress()->getCity() : '' ?>" name="cidade" placeholder="Digite sua cidade">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group fg-line">
                        <label for="estado">Estado</label>
                        <input type="text" class="form-control input-sm" id="state" value="<?= isset($object) && $object->getAddress() != null ?  $object->getAddress()->getState() : '' ?>" name="estado" placeholder="Digite seu estado" >
                    </div>
                </div>

        */?>

            <hr>

            <a href="<?=$this->module->getUrl()?>" class="btn btn-default m-t-10">Voltar</a>
            <button type="submit" class="btn bgm-cyan m-t-10 m-l-10">Salvar</button>
        </form>
    </div>
</div>
