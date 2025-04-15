 <div id="data-table-basic-footer" class="bootgrid-footer container-fluid">
            <div class="row">
                  <div class="col-sm-6">
                     <ul class="pagination">

                        <?php if ($page > 1): ?>
                        <?php /*
                            <li class="first <?=($page == 1) ? 'disabled' : ''?>" <?=($page == 1) ? 'aria-disabled="true"' : 'aria-disabled="false"'?>>
                                <?php if ($action == 'search'): ?>
                                    <a href="<?=$baseUrl?>medico/proposta/pesquisa-geral1?criteria=<?=$criteria?>" data-page="first" class="button"><i class="zmdi zmdi-more-horiz"></i></a>
                                <?php else: ?>
                                    <a href="<?=$this->module->getUrl()?>/index/1" data-page="first" class="button"><i class="zmdi zmdi-more-horiz"></i></a>
                                <?php endif ?>

                            </li>
                        */?>
                            <li class="prev">
                                <?php if ($action == 'search'): ?>
                                    <a data-toggle="tooltip" title="Ir para primeira página" data-page="prev" href="<?=$baseUrl?>medico/proposta/index1?pag=<?=$pageStart?>&criteria=<?=$criteria?>&data=<?=$data?>" data-page="<?=$pageStart?>" class="button"><i class="zmdi zmdi-chevron-left"></i></a>
                               <?php elseif(isset($listaP) && $listaP != null): ?>
                                    <a data-toggle="tooltip" title="Ir para primeira página" href="<?=$baseUrl?>medico/proposta/index1?pag=<?=$pageStart?>&criteria=<?=$criteria?>&data=<?=$data?>" data-page="<?=$pageStart?>" class="button"><i class="zmdi zmdi-chevron-left"></i></a>
                               <?php else: ?>
                                    <a data-toggle="tooltip" title="Ir para primeira página" data-page="prev" href="<?=$baseUrl?>medico/proposta/index1?pag=<?=$pageStart?>&criteria=<?=$criteria?>&data=<?=$data?>" data-page="<?=$pageStart?>" class="button"><i class="zmdi zmdi-chevron-left"></i></a>
                               <?php endif ?>
                            </li>
                        <?php endif ?>

                        <?php for ($pageIndex = $pageStart; $pageIndex <= $p; $pageIndex++): ?>
                            <li class="page-<?=$pageIndex?> <?=($page == $pageIndex) ? 'active' : ''?>" aria-disabled="false" aria-selected="<?=($page == $pageIndex) ? 'true' : 'false'?>">
                                <?php if ($action == 'search'): ?>
                                    <a href="<?=$baseUrl?>medico/proposta/index1?pag=<?=$pageIndex?>&criteria=<?=$criteria?>&data=<?=$data?>" data-page="<?=$pageIndex?>" class="button"><?=$pageIndex?></a>
                                <?php elseif(isset($listaP) && $listaP != null): ?>
                                    <a href="<?=$baseUrl?>medico/proposta/index1?pag=<?=$pageIndex?>&criteria=<?=$criteria?>&data=<?=$data?>" data-page="<?=$pageIndex?>" class="button"><?=$pageIndex?></a>
                                <?php else: ?>
                                    <a href="<?=$baseUrl?>medico/proposta/index1?pag=<?=$pageIndex?>&criteria=<?=$criteria?>&data=<?=$data?>" data-page="<?=$pageIndex?>" class="button"><?=$pageIndex?></a>
                                <?php endif ?>                               
                             </li>
                        <?php endfor ?>

                        <?php if ($page < $pages ): ?>
                            <li class="next">
                            <?php if($page != $p): ?>
                            <?php if ($action == 'search'): ?>
                                <a data-toggle="tooltip" title="Ir para última página" href="<?=$baseUrl?>medico/proposta/index1?pag=<?=$p?>&criteria=<?=$criteria?>&data=<?=$data?>" data-page="<?=$p?>" class="button"><i class="zmdi zmdi-chevron-right"></i></a>
                            <?php elseif(isset($listaP) && $listaP != null): ?>
                                <a data-toggle="tooltip" title="Ir para última página" href="<?=$baseUrl?>medico/proposta/index1?pag=<?=$p?>&criteria=<?=$criteria?>&data=<?=$data?>" data-page="<?=$p?>" class="button"><i class="zmdi zmdi-chevron-right"></i></a>
                            <?php else: ?>
                                <a data-toggle="tooltip" title="Ir para última página" href="<?=$baseUrl?>medico/proposta/index1?pag=<?=$p?>&criteria=<?=$criteria?>&data=<?=$data?>" data-page="<?=$p?>" class="button"><i class="zmdi zmdi-chevron-right"></i></a>
                            <?php endif ?>
                            <?php endif ?>
                            </li>
                        <?php /*
                            <li class="last <?=($count > $this->limitEntries && $page != $pages) ? '' : 'disabled' ?>"  aria-disabled="<?=($count > $this->limitEntries && $page != $pages) ? 'false' : 'true' ?>">
                                <?php if ($action == 'search'): ?>
                                    <a href="<?=$baseUrl?>medico/proposta/pesquisa-geral?pag=<?=$pages?>&?criteria=<?=$criteria?>" data-page="last" class="button"><i class="zmdi zmdi-more-horiz"></i></a>
                                <?php else: ?>
                                    <a href="<?=$this->module->getUrl()?>/index/<?=$pages?>" data-page="last" class="button"><i class="zmdi zmdi-more-horiz"></i></a>
                                <?php endif ?>
                            </li>
                            */?>
                        <?php endif ?>
                    </ul>
                </div>
                <div class="col-sm-6 infoBar">
                 <div class="infos">Total de <?=$count?> registros</div>
             </div>
            </div>
        </div>
