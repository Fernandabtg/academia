<div class="card">
    <div class="card-header">
        <h2>
            <i class="<?= $this->module->getFontAwesomeClass() ?>"></i> Beneficiários da <?= $this->module->getName() ?> - <?= $proposta->getCode() ?>
        </h2>
        <br>
        <?php $quantBenef = count($beneficiarios); ?>
        <small>
            <h5>
                Total de vidas: <?= $proposta->getTotalVidas() ?>
                <br><br>
                Vidas aguardando agendamento: <?= $proposta->getTotalVidas() - $quantBenef?>
            </h5>
        </small>
        </h2>
    </div>

    <div class="card-body card-padding row">

        <form id="formRemove" role="form" action="<?= $this->module->getUrlRemove() ?>" method="post">
            <div class="table-responsive m-t-10">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Proximo horário disponível</th>
                            <th>Proximo horário confirmado</th>
                            <th>Ações</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($beneficiarios)) : ?>
                            <?php foreach ($beneficiarios as $key => $object) : ?>
                                <tr>
                                    <td <?= $object->getId() ?>><?= $object->getId() ?></td>
                                    <td <?= $object->getId() ?>><?= $object->getNameCompleto() != null ? $object->getNameCompleto() : 'Sem nome' ?></td>
                                    <td <?= $object->getId() ?>><?= $object->getCpf() != null ? $object->getCpf() : '' ?></td>
                                    <td <?= $object->getId() ?>><?= $object->proximoHorarioDisponivel() ?></td>
                                    <td <?= $object->getId() ?>><?= $object->proximoHorarioConfirmado() ?></td>
                                    <td>
                                        <?php if (!$object->getJaRespondido() && ($object->proximoHorarioDisponivel() || $object->passouDoHorario())) : ?>
                                            <a data-id="<?= $object->getId() ?>" href="<?= $baseUrl ?>medico/proposta/responder-benef-pj/<?= $object->getId() ?>" class="btn btn-icon-text waves-effect abrirLoad" style="background-color: <?= GTS_CONFIG_ENV['secondary_color']?>; color: #FFF;"><i class="zmdi zmdi-check"></i>Assumir</a>
                                        <?php elseif($object->getJaRespondido())  : ?>
                                            Beneficiario Respondido
                                        <?php else : ?>
                                            Aguardando agendamentos
                                        <?php endif ?>
                                        <?php  $date = date_create_from_format("d/m/Y H:i", $object->proximoHorarioConfirmado());
                                        if ($date) {
                                            $diff =  $date->diff(new DateTime);
                                            $hourdiff = $diff->h;
                                            $hourdiff = $hourdiff + ($diff->days * 24);
                                        } else {
                                            $hourdiff = -1;
                                        }
                                        ?>
                                        <?php if (($hourdiff < 1 && $hourdiff >= 0)) : ?>
                                            <a data-id="<?= $object->getId() ?>" onclick="confirmar(<?= $proposta->getId() ?>, <?= $object->getId()?>)" class="btn bgm-blue btn-icon-text waves-effect abrirLoad">
                                                <i class="zmdi zmdi-check"></i>
                                                Paciente Faltou
                                            </a>
                                        <?php endif ?>
                                    </td>

                                </tr>
                            <?php endforeach ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7">Não há registros cadastrados.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>
<script>
    function confirmar(id, idBenef) {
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
                window.location.href = "<?= $baseUrl ?>webservice/naocomparecimento/" + id + "/" + idBenef;
            } else {
                document.getElementById('loadCompleto').style.display = 'none';
            }
        });
    }
</script>
