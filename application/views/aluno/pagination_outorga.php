<div id="data-table-basic-footer" class="bootgrid-footer container-fluid">
            <div class="row">
                  <div class="col-sm-6">
                     <ul class="pagination">

                        <?php if ($page > 1): ?>
                            <li class="prev bg">
                                <?php if ($action == 'search'): ?>
                                    <a data-page="prev" href="<?=$baseUrl?>backoffice/aprovarOutorga/search?pag=<?=$pageStart?>&criteria=<?=$criteria?>&criterio=<?=$criterio?>&field=<?=$fieldUsed?>" data-page="<?=$pageStart?>" class="button"><i class="zmdi zmdi-chevron-left"></i></a>
                                <?php else: ?>
                                    <a data-page="prev" href="<?=$baseUrl?>backoffice/aprovarOutorga/index1?pag=<?=$pageStart?>&criteria=<?=$criteria?>&data=<?=$data?>" data-page="<?=$pageStart?>" class="button"><i class="zmdi zmdi-chevron-left"></i></a>
                                <?php endif ?>
                            </li>
                        <?php endif ?>

                        <?php for ($pageIndex = $pageStart; $pageIndex <= $pageEnd; $pageIndex++): ?>
                            <li class="page-<?=$pageIndex?> <?=($page == $pageIndex) ? 'active' : ''?>" aria-disabled="false" aria-selected="<?=($page == $pageIndex) ? 'true' : 'false'?>">
                                <?php if ($action == 'search'): ?>
                                    <a href="<?=$baseUrl?>backoffice/aprovarOutorga/search?pag=<?=$pageIndex?>&criteria=<?=$criteria?>&criterio=<?=$criterio?>&field=<?=$fieldUsed?>" data-page="<?=$pageIndex?>" class="button"><?=$pageIndex?></a>
                                <?php else: ?>
                                    <a href="<?=$baseUrl?>backoffice/aprovarOutorga/index/<?=$pageIndex?>" data-page="<?=$pageIndex?>" class="button"><?=$pageIndex?></a>
                                <?php endif ?>                               
                             </li>
                        <?php endfor ?>

                        <?php if ($page < $pages ): ?>
                            <li class="next">
                            <?php if($page != $pageEnd): ?>
                            <?php if ($action == 'search'): ?>
                                <a data-page="next" href="<?=$baseUrl?>backoffice/aprovarOutorga/search?pag=<?=$pageEnd?>&criteria=<?=$criteria?>&criterio=<?=$criterio?>&field=<?=$fieldUsed?>" data-page="<?=$pageEnd?>" class="button"><i class="zmdi zmdi-chevron-right"></i></a>
                            <?php else: ?>
                                <a data-page="next" href="<?=$baseUrl?>backoffice/aprovarOutorga/index/<?=$pageEnd?>" data-page="<?=$pageEnd?>" class="button"><i class="zmdi zmdi-chevron-right"></i></a>
                            <?php endif ?>
                            <?php endif ?>
                            </li>
                        <?php endif ?>
                    </ul>
                </div>
                <div class="col-sm-6 infoBar">
                 <div class="infos" style="border-radius: 10px;">Total de <?=$count?> registros</div>
             </div>
            </div>
        </div>

<style>
    .button {
        color: #fff !important;
        border-radius: 10px !important;
    }
    .button:hover {
        background-color: #fff !important;
        color: <?= GTS_CONFIG_ENV['primary_color']?> !important;
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color']?> !important;
    }
</style>
