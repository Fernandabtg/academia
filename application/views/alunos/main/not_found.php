<div class="col-sm-4">
    <div class="card">
        <div class="card-header ch-alt m-b-20">
            <h2>P&aacute;gina n&atilde;o encontrada!
            </h2>
            <?php if ($this->module != null): ?>
                <a href="<?=$this->module->getUrl()?>" class="btn bgm-cyan btn-float waves-effect waves-circle waves-float"><i class="zmdi zmdi-arrow-back"></i></a>
            <?php else: ?>
                <a href="<?=$adminBaseUrl?>" class="btn bgm-cyan btn-float waves-effect waves-circle waves-float"><i class="zmdi zmdi-home"></i></a>
            <?php endif ?>
        </div>

        <div class="card-body card-padding">
            A p&aacute;gina que voc&ecirc; procurou n&atilde;o foi encontrada, erro 404!
        </div>
    </div>
</div>