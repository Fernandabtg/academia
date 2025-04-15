<div class="card">
    <div class="card-header">
        <h2>
            <i class="<?= $this->module->getFontAwesomeClass() ?>"></i> <?= $this->module->getName() ?>
        </h2>
        <small>
        </small>
        </h2>
    </div>

    <div class="card-body card-padding row">

        <div class="m-l-20">

            <button class="btn bgm-white btn-icon-text waves-effect m-l-10 triggerSearch"><i class="zmdi zmdi-search"></i>Buscar</button>
        </div>

        <?php if (!empty($this->searchFields)) : ?>
            <form id="searchForm" method="get" action="<?= $baseUrl ?>medico/proposta/pesquisa-geral" class="row p-20" role="form" <?= (isset($action) && $action != 'search') ? 'style="display:none"' : '' ?>>

                <div>
                    <div class="col-sm-3">
                        <div class="form-group fg-line">
                            <p class="f-500 m-b-10 c-black">Critério:</p>
                            <input type="text" value="<?= isset($criteria) ? $criteria : ' ' ?>" name="criteria" class="form-control" id="criteria" placeholder="<?= isset($criteriaUsed) ? $criteriaUsed : 'Digite sua busca...' ?>">
                        </div>

                    </div>
                    <div class="col-sm-3">
                        <p class="c-black f-500 m-b-10">Data:</p>

                        <div class="input-group form-group">
                            <span class="input-group-addon"><i class="zmdi zmdi-calendar"></i></span>
                            <div class="dtp-containe">
                                <input type="text" value="<?= isset($data) ? $data : ' ' ?>" class="form-control date-picker" placeholder="Escolha uma data" name="data">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <p class="f-500 m-b-15 c-black">&nbsp;</p>
                        <button type="submit" class="btn btn-primary waves-effect">Buscar</button>
                    </div>
                </div>
            </form>

        <?php endif ?>

        <form id="formRemove" role="form" action="<?= $this->module->getUrlRemove() ?>" method="post">
            <div class="table-responsive m-t-10">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nome do titular</th>
                        <th>Telefone do titular</th>
                        <th>Próximo horário confirmado</th>
                        <th>Próximo horário disponível</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($propostas)) : ?>
                        <?php foreach ($propostas as $key => $object) : ?>
                            <?php if(!$object->getPropostaJaRespondida()): ?>
                                <tr>
                                    <td <?= $object->getId() ?>><?= $object->getCode() ?></td>
                                    <?php if($object->getOrigem()== "E-commerce PJ" || $object->getOrigem()== "Corretor PJ"): ?>
                                        <td <?= $object->getId() ?>><?= $object->getNomeFantasia() != null ? $object->getNomeFantasia(): 'Sem Nome Fantasia' ?></td>
                                    <?php else: ?>
                                        <td <?= $object->getId() ?>><?= $object->getTitularProposta() != null ? $object->getTitularProposta()->getNameCompleto() : 'Sem titular' ?></td>
                                    <?php endif; ?>
                                    <td <?= $object->getId() ?>><?= $object->getTitularProposta() != null ? $object->getTitularProposta()->getCelular() : '' ?></td>
                                    <td <?= $object->getId() ?>><?= $object->proximoHorarioConfirmado() ?></td>
                                    <td <?= $object->getId() ?>><?= $object->proximoHorarioDisponivel() ? $object->proximoHorarioDisponivel() : $object->ultimoHorarioDisponivel() ?></td>
                                    <td>
                                        <?php if (!$object->getPropostaConcluida()) : ?>
                                            <?php $date = date_create_from_format("d/m/Y H:i", $object->proximoHorarioConfirmado());
                                            if ($date) {
                                                $diff =  $date->diff(new DateTime);
                                                $hourdiff = $diff->h;
                                                $hourdiff = $hourdiff + ($diff->days * 24);
                                            } else {
                                                $hourdiff = -1;
                                            }
                                            ?>
                                            <?php if (($hourdiff < 1 && $hourdiff >= 0) && ($object->getOrigem()!= "E-commerce PJ"|| $object->getOrigem()== "Corretor PJ")) : ?>
                                                <a data-id="<?= $object->getId() ?>" onclick="confirmar(<?= $object->getId() ?>)" class="btn bgm-blue btn-icon-text waves-effect abrirLoad">
                                                    <i class="zmdi zmdi-check"></i>
                                                    Paciente faltou
                                                </a>
                                            <?php elseif(empty($object->ultimoHorarioDisponivel())) : ?>
                                                Aguardando agendamentos
                                            <?php else: ?>
                                                <?php if($object->getOrigem()== "E-commerce PJ"|| $object->getOrigem()== "Corretor PJ"): ?>
                                                    <a data-id="<?= $object->getId() ?>" href="<?= $baseUrl ?>medico/proposta/atualizar-status-proposta/<?= $object->getId() ?>" style="background-color:darkblue; color:white" class="btn btn-icon-text waves-effect abrirLoad">Acessar</a>
                                                <?php else: ?>
                                                    <a data-id="<?= $object->getId() ?>" href="<?= $baseUrl ?>medico/proposta/atualizar-status-proposta/<?= $object->getId() ?>" class="btn btn-icon-text waves-effect abrirLoad" style="background-color:<?= GTS_CONFIG_ENV['primary_color']?>; color:white"><i class="zmdi zmdi-check"></i>Assumir</a>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php else : ?>
                                            Proposta concluída
                                        <?php endif ?>
                                    </td>

                                </tr>
                            <?php endif; ?>
                        <?php endforeach ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6">Não há registros cadastrados.</td>
                        </tr>
                    <?php endif ?>
                    </tbody>
                </table>
            </div>
        </form>

        <?php $this->load->view('medico/pagination2'); ?>
    </div>
</div>
<script>
    function confirmar(id) {
        swal({
            title: "Tem certeza?",
            text: "Se não houver outro horário o paciente precisará reagendar a Entrevista Médica Qualificada",
            type: "warning",
            showCancelButton: true,
            cancelButtonText: "Cancelar",
            confirmButtonColor: "<?= GTS_CONFIG_ENV['primary_color']?>",
            confirmButtonText: "Sim, ele faltou!",

        }, function(isConfirmed) {
            if (isConfirmed) {
                swal("Feito!", "O sistema foi notificado", "success");
                window.location.href = "<?= $baseUrl ?>webservice/naocomparecimento/" + id;
            } else {
                document.getElementById('loadCompleto').style.display = 'none';
            }
        });
    }
</script>
