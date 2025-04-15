 <div id="data-table-basic-footer" class="bootgrid-footer container-fluid">
            <div class="row">
                  <div class="col-sm-6">
                     <ul class="pagination">
                <?php /*
                     <?php if(!isset($listaX)): ?>
                        <?php if ($page > 1): ?>
                            <li class="first <?=($page == 1) ? 'disabled' : ''?>" <?=($page == 1) ? 'aria-disabled="true"' : 'aria-disabled="false"'?>>
                                <?php if ($action == 'search'): ?>
                                    <a href="<?=$this->module->getUrlSearch()?>/1?criteria=<?=$criteria?>&field=<?=$fieldUsed?>" data-page="first" class="button"><i class="zmdi zmdi-more-horiz"></i></a>
                                <?php else: ?>
                                    <a href="<?=$this->module->getUrl()?>/index/1" data-page="first" class="button"><i class="zmdi zmdi-more-horiz"></i></a>
                                <?php endif ?>
                            </li>
                        <?php endif ?>
                    <?php endif ?>
                    */?>
                            <li class="prev">
                            <?php if($page != $pageStart): ?>
                                <?php if ($action == 'search'): ?>
                                    <a data-toggle="tooltip" title="Ir para primeira página" data-page="prev" href="<?=$this->module->getUrlSearch()?>/<?=$pageStart?>?criteria=<?=$criteria?>&field=<?=$fieldUsed?>" class="button"><i class="zmdi zmdi-chevron-left"></i></a>
                               <?php elseif(isset($listaX) && $listaX != null): ?>
                                    <a data-toggle="tooltip" title="Ir para primeira página" href="<?=$baseUrl?>medico/Lead/index3?pag=<?=$pageStart?>&criteria=<?=$criteria?>" data-page="<?=$pageStart?>" class="button"><i class="zmdi zmdi-chevron-left"></i></a>
                               <?php elseif(isset($pGeral) && $pGeral != null): ?>
                                    <a data-toggle="tooltip" title="Ir para primeira página" href="<?=$baseUrl?>medico/lead/pesquisa-geral?pag=<?=$pageStart?>&criteria=<?=$criteria?>" data-page="<?=$pageStart?>" class="button"><i class="zmdi zmdi-chevron-left"></i></a>
                               <?php else: ?>
                                    <a data-toggle="tooltip" title="Ir para primeira página" data-page="prev" href="<?=$this->module->getUrl()?>/index/<?=$pageStart?>" class="button"><i class="zmdi zmdi-chevron-left"></i></a>
                               <?php endif ?>
                               <?php endif ?>
                            </li>

                        <?php for ($pageIndex = $pageStart; $pageIndex <= $p; $pageIndex++): ?>
                 
                        <?php /*
                            <?php if($pageIndex == $pageStart): ?>
                            <?php $pageEnd++; ?>
                            <?php else: ?>
                            <?php $pageEnd--; ?>
                            <?php endif ?>
                        */?>
                            <li class="page-<?=$pageIndex?> <?=($page == $pageIndex) ? 'active' : ''?>" aria-disabled="false" aria-selected="<?=($page == $pageIndex) ? 'true' : 'false'?>">
                                <?php if ($action == 'search'): ?>
                                    <a href="<?=$this->module->getUrlSearch()?>/<?=$pageIndex?>?criteria=<?=$criteria?>&field=<?=$fieldUsed?>" data-page="<?=$pageIndex?>" class="button"><?=$pageIndex?></a>
                                <?php elseif(isset($listaX) && $listaX != null): ?>
                                    <a href="<?=$baseUrl?>medico/Lead/index3?pag=<?=$pageIndex?>&criteria=<?=$criteria?>" data-page="<?=$pageIndex?>" class="button"><?=$pageIndex?></a>
                                <?php elseif(isset($pGeral) && $pGeral != null): ?>
                                    <a href="<?=$baseUrl?>medico/lead/pesquisa-geral?pag=<?=$pageIndex?>&criteria=<?=$criteria?>" data-page="<?=$pageIndex?>" class="button"><?=$pageIndex?></a>
                                <?php else: ?>
                                    <a href="<?=$this->module->getUrl()?>/index/<?=$pageIndex?>" data-page="<?=$pageIndex?>" class="button"><?=$pageIndex?></a>
                                <?php endif ?>
                             </li>
                        <?php endfor ?>

                        <?php if ($page < $pages ): ?>
                            <li class="next">
                            <?php if($page != $p): ?>
                            <?php if ($action == 'search'): ?>
                                <a data-toggle="tooltip" title="Ir para última página" data-page="next" href="<?=$this->module->getUrlSearch()?>/<?=$p?>?criteria=<?=$criteria?>&field=<?=$fieldUsed?>" class="button"><i class="zmdi zmdi-chevron-right"></i></a>
                            <?php elseif(isset($listaX) && $listaX != null): ?>
                                <a data-toggle="tooltip" title="Ir para última página" href="<?=$baseUrl?>medico/Lead/index3?pag=<?=$p?>&criteria=<?=$criteria?>" data-page="<?=$p?>" class="button"><i class="zmdi zmdi-chevron-right"></i></a>
                           <?php elseif(isset($pGeral) && $pGeral != null): ?>
                                <a data-toggle="tooltip" title="Ir para última página" href="<?=$baseUrl?>medico/lead/pesquisa-geral?pag=<?=$p?>&criteria=<?=$criteria?>" data-page="<?=$p?>" class="button"><i class="zmdi zmdi-chevron-right"></i></a>
                            <?php else: ?>
                                <a data-toggle="tooltip" title="Ir para última página" data-page="next" href="<?=$this->module->getUrl()?>/index/<?=$p?>" class="button"><i class="zmdi zmdi-chevron-right"></i></a>
                            <?php endif ?>
                            <?php endif ?>
                            </li>
                    <?php /*
                            <?php if(isset($listaX)): ?>
                                <li class="last <?=($count > $this->limitEntries && $page != $pages) ? '' : 'disabled' ?>"  aria-disabled="<?=($count > $this->limitEntries && $page != $pages) ? 'false' : 'true' ?>">
                                    <?php if ($action == 'search'): ?>
                                        <a href="<?=$this->module->getUrlSearch()?>/<?=$pages?>?criteria=<?=$criteria?>&field=<?=$fieldUsed?>" data-page="last" class="button"><i class="zmdi zmdi-more-horiz"></i></a>
                                    <?php else: ?>
                                        <a href="<?=$this->module->getUrl()?>/index/<?=$pages?>" data-page="last" class="button"><i class="zmdi zmdi-more-horiz"></i></a>
                                    <?php endif ?>
                                </li>
                            <?php endif ?>
                                    */?>
                        <?php endif ?>
                    </ul>
                </div>
                <div class="col-sm-6 infoBar">
                 <div class="infos">Total de <?=$count?> registros</div>
             </div>
            </div>
        </div>
