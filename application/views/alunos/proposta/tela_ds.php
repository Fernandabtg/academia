<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<form name="formPerguntas" id="formPerguntas">

  <div class="card">
    <div class="card-header">
      <h4>
        <h4><i class="<?= $this->module->getFontAwesomeClass() ?>"></i> Declaração de saúde da
          <?= $this->module->getName() ?> nº - <?= $proposta->getId() ?> Total de Beneficiários
          <?= $proposta->totalVidas() ?></h4>
      </h4>
    </div>
  </div>


  <div class="card">
    <div class="card-body card-padding row" style="padding:3em; padding-top: 25px;">

      <div id="form_container_login" class="container-interno">
        <div class="row">
          <div>
            <input type="hidden" name="codePropostaValidar" value="<?= $proposta->getIdExterno() ?>">
            <input type="hidden" value="<?= $proposta->getId() ?>" name="IdSimulacao">
            <input type="hidden" value="<?= $proposta->getOwnerMedico() ? $proposta->getOwnerMedico()->getId() : $this->user->getId() ?>" name="IdCorretor">
            <input type="hidden" value="<?= $beneficiario->getId() ?>" name="idBeneficiario">

            <?php if ($beneficiario->getIdExterno() != null && $beneficiario->getIdExterno() != '') : ?>
              <div class="col-lg-12">
                <div class="row ">
                  <div class="col-lg-12">
                    <p style="font-size: 1.6rem; font-weight: bolder;"><?= $beneficiario->getNameCompleto() ?> | <span style="color:#7f8c8d"> <?= $beneficiario->getTipoString() ?> | Idade <span style="color:#7f8c8d">
                          <?= $beneficiario->getIdade() ?></span></p>
                  </div>

                  <div class="col-md-4 ">
                    <div class="form-group">
                      <div class="qty-buttons">
                        <label style="color: #0b5270;font-weight:bold">Informe seu peso atual (Kg)*</label>
                        <input type="text" maxlength="5" data-id="<?= $beneficiario->getId() ?>" name="peso" required class="classePeso form-control required peso" placeholder="Peso" value="<?= isset($beneficiario) && $beneficiario != null && $beneficiario->getPeso() ? $beneficiario->getPeso() : '' ?>">
                        <div id="statusPeso" style="color: red; font-size: 12px;"></div>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4 ">
                    <div class="form-group">
                      <div class="qty-buttons">
                        <label style="color: #0b5270;font-weight:bold">Informe sua altura (m)*</label>
                        <input type="text" data-id="<?= $beneficiario->getId() ?>" name="altura" required class="classeAltura form-control required altura" placeholder="Altura" value="<?= isset($beneficiario) && $beneficiario != null && $beneficiario->getAltura() ? $beneficiario->getAlturaClear() : '' ?>">
                        <div id="statusAltura" style="color: red; font-size: 12px;"></div>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4 ">
                    <div class="form-group">
                      <div class="qty-buttons">
                        <label style="color: #0b5270;font-weight:bold">IMC (cálculo automático)</label>
                        <input tabindex="-20" data-id="<?= $beneficiario->getId() ?>" type="text" name="imc" readonly="readonly" class="imc form-control required" placeholder="Imc" value=" <?= ""/* $beneficiario->getImc()*/ ?>">
                        <div id="statusImc" style="color: red; font-size: 12px;"></div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
          </div>

          <?php $cor = 'style="background-color: #30466A;"'; ?>
          <?php $most = 'style="display: none;margin-top:2em;"'; ?>

          <div class="row">
            <div class="col-lg-12">
              <div class="beneficiario">
                <div class="col-lg-12 pad-mobile">
                  <div id="accordion" style="margin-top: 5px; width: 100%; padding-bottom: 40px; ">
                    <?php foreach ($perguntas as $key => $pergunta) : ?>

                      <?php $nPegunta = $key + 1; ?>
                      <span style="font-weight:400; font-size:1.3rem;"> <?= $nPegunta ?> -
                        <?= $pergunta->getTitle() ?></span><i style="color:<?= GTS_CONFIG_ENV['secondary_color']?>; font-size:1.9rem; margin-left:9px;" class="zmdi zmdi-help iconDes" data-toggle="tooltip" data-placement="top" title="<?= $pergunta->getDescricao() !== '' ? $pergunta->getDescricao() : 'Sem descrição disponível.' ?>"></i>
                      <input type="text" name="idBeneficiario" value="<?= $beneficiario->getId() ?>" style='visibility: hidden;'>
                      <div class=" togInp" style="text-align: left; margin-top: 1px;  ">
                        <?php if ($beneficiario->getIdExterno() != null && $beneficiario->getIdExterno() != '') : ?>
                          <div class="perguntaBox" style="margin-top:0.9em;transition:  2s ;" data-id="<?= $pergunta->getId() ?>">


                            <label for="S_<?= $beneficiario->getId() ?>_<?= $pergunta->getId() ?>" id="label-sim-<?= $pergunta->getId() ?>" <?= $beneficiario->getRespostaQuestao($pergunta) !== null && $beneficiario->getRespostaQuestao($pergunta)->getAlternativa() == true ? $cor : '' ?>>SIM</label>
                            <input type="radio" value="sim" class="mostraText required MostrarComparecer" id="S_<?= $beneficiario->getId() ?>_<?= $pergunta->getId() ?>" required name="rad_<?= $beneficiario->getId() ?>_<?= $pergunta->getId() ?>" data-2="S_<?= $beneficiario->getId() ?>_<?= $pergunta->getId() ?>" <?= $beneficiario->getRespostaQuestao($pergunta) !== null && $beneficiario->getRespostaQuestao($pergunta)->getAlternativa() == true ? 'checked' : '' ?>>
                            <label for="N_<?= $beneficiario->getId() ?>_<?= $pergunta->getId() ?>" id="label-nao-<?= $pergunta->getId() ?>" <?= $beneficiario->getRespostaQuestao($pergunta) !== null && $beneficiario->getRespostaQuestao($pergunta)->getAlternativa() == false ? $cor : '' ?>>NÃO</label>

                            <input type="radio" value="nao" class="esconderText required MostrarComparecer" id="N_<?= $beneficiario->getId() ?>_<?= $pergunta->getId() ?>" required name="rad_<?= $beneficiario->getId() ?>_<?= $pergunta->getId() ?>" data-2="S_<?= $beneficiario->getId() ?>_<?= $pergunta->getId() ?>" <?= $beneficiario->getRespostaQuestao($pergunta) !== null && $beneficiario->getRespostaQuestao($pergunta)->getAlternativa() == false ? 'checked' : '' ?>>


                          </div>
                          <div id="textEscondido_<?= $beneficiario->getId() ?>_<?= $pergunta->getId() ?>" class="textAreaError" <?= $beneficiario->getRespostaQuestao($pergunta) !== null && $beneficiario->getRespostaQuestao($pergunta)->getAlternativa() == true ? '' : $most ?>>
                            <div class="form-group radio_input " style="display: flex; ">
                              <input type="hidden" name="deletarItem" id="deletarItem">
                              <textarea id="descricao_<?= $beneficiario->getId() ?>_<?= $pergunta->getId() ?>" name=" descricao_<?= $beneficiario->getId() ?>_<?= $pergunta->getId() ?>" placeholder="Descreva" style="display: inline; width: 50% !important; border-radius: 5px;border-color:<?= GTS_CONFIG_ENV['secondary_color']?>;resize: none;background-color:#F2D8BF;color:#000;"><?= $beneficiario->getRespostaQuestao($pergunta) && $beneficiario->getRespostaQuestao($pergunta)->getResposta() != '' ?  $beneficiario->getRespostaQuestao($pergunta)->getResposta() : ''  ?></textarea>
                            </div>
                          </div>
                        <?php endif ?>
                      </div>
                      <!-- </div> -->
                      <!-- </div> -->
                      <hr>
                      <div class="clearfix"></div>

                    <?php endforeach ?>
                  </div>
                </div>
                
                <div class="col-md-4 col-12">
                    <div class="form-group">
                        <label style="color: #00995D" class="textBlack">Contrato de Operação de Plano</label>
                        <div class="styled-select">
                            <select class="selectpicker form-control contrato_op_plano" name="contrato_op_plano">
                                <option value="" selected>Selecione</option>
                                <option value="AGRAVO">Agravo</option>
                                <option value="CPT">Cobertura Parcial Temporária</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="clearfix"></div>

                <div class="col-md-12" style="margin-top: 10px;">
                  <label style="color: #7d7d7d;">Se desejar, utilize o espaço abaixo para comentários e informações
                    adicionais sobre as perguntas formuladas nas páginas anteriores, que o(a) Sr.(a) considere
                    importante registrar.</label>
                  <textarea style="border-radius: 5px;border-color:<?= GTS_CONFIG_ENV['secondary_color']?>;resize: none;background-color:#F2D8BF;color:#000;" class="form-control" tabindex="-1" name="observacoes" rows="6" placeholder="Digite aqui as informações"></textarea>
                </div>


                <div class="clearfix"></div>

                <div class="col-md-12" style="margin-top: 20px;">

                  <div class="card-header" style="background: #fff; border-radius: 17px; display: flex; justify-content: center;">


                    <button tabindex="-1" style="display: flex; justify-content: center; background-color: <?= GTS_CONFIG_ENV['secondary_color']?>!important;" type="button" id="envioDss" data-id="<?= $proposta->getId() ?>" data-corretor="<?= $proposta->getOwnerMedico() ? $proposta->getOwnerMedico()->getId() : $this->user->getId() ?>" class="botao-salvar">
                      Salvar Declaração de Saúde
                    </button>

                  </div>

                </div>
              </div>
            </div>
          </div>


        </div>
      </div>
    <?php endif ?>

    </div>
</form>
<script type="text/javascript">
  $(document).ready(function() {
    $(".classePeso").each(function() {
      if ($(this).val() != null) {
        calculaImc($(this).attr("data-id"));
      }
    });
  });
</script>
