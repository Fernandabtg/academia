<div class="card">
    <div class="card-header">
        <h2>
            <i class="<?=$this->module->getFontAwesomeClass()?>"></i> <?=$this->module->getName()?></h2>
            <small>
                Clientes cadastrados no site.
            </small>
        </h2>
    </div>

    <div class="card-body card-padding row">
        <?php if (!empty($this->searchFields)): ?>

            <form id="searchForm" method="get" action="<?=$this->module->getUrlSearch()?>" class="row p-20" role="form" >

                <div class="col-sm-3">
                    <div class="form-group">
                        <div class="fg-line">
                            <p class="f-500 m-b-15 c-black">Buscar por:</p>
                            <select class="selectpicker" name="field">
                                <?php foreach ($this->searchFields as $field => $value): ?>
                                    <option <?=(isset($fieldUsed) && $fieldUsed == $field) ? 'selected="selected"' : ''?> value="<?=$field?>"><?=$value?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="form-group fg-line">
                        <p class="f-500 m-b-10 c-black">Critério:</p>
                        <input type="text" value="<?=isset($criteriaUsed) ? $criteriaUsed : ''?>" name="criteria" class="form-control" id="criteria" placeholder="Digite sua busca...">
                    </div>
                </div>

                <div class="col-sm-3">
                    <p class="f-500 m-b-15 c-black">&nbsp;</p>
                    <button type="submit" class="btn btn-primary waves-effect">Buscar</button>
                </div>

            </form>

        <?php endif ?>

        <form id="formRemove" role="form" action="<?=$this->module->getUrlRemove()?>" method="post">
            <div class="table-responsive m-t-10" >
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th>Telefone</th>
                            <th>Email</th>
                            <th>Cidade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($objects as $key => $object): ?>
                            <tr>
                                <td><a href="<?=$this->module->getUrlEdit($object)?>"><?=$object->getId()?></a></td>
                                <td><a href="<?=$this->module->getUrlEdit($object)?>"><?=$object->getFullName()?></a></td>
                                <td><a href="<?=$this->module->getUrlEdit($object)?>"><?=$object->getCellPhone()?></a></td>
                                <td><a href="<?=$this->module->getUrlEdit($object)?>"><?=$object->getEmail()?></a></td>
                                <td><a href="<?=$this->module->getUrlEdit($object)?>"><?=$object->getCity()?></a></td>
                            </tr>
                        <?php endforeach ?>

                        <?php if (empty($objects)): ?>
                            <tr>
                                <td colspan="6">Não há registros cadastrados.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </form>

       <?php $this->load->view('admin/pagination'); ?>
    </div>
</div>
