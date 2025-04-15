<div class="colab-min row removerBorderBoxMobile" style="height: unset; padding-bottom:20px;">
  <div class="col-md-12">
        <div class="card-header">
            <h2 class="mt40">Parabéns, você está credenciado!</h2>
        </div>
        <div class="card-body" style="display: flex; flex-direction: column; align-items: center; padding-bottom:20px;">
            <em class="textCenter" style="font-size:18px; text-align: center;">Se você precisa atualizar suas informações cadastrais, adicionar novos cursos ou solicitar novas outorgas, clique no botão abaixo para realizar o procedimento. </em><br><br>
            <em class="textCenter" style="font-size:16px; text-align: center;">Atenciosamente, <?= GTS_CONFIG_ENV["project_name"] ?>. </em><br><br>
            <div id="botoesAlteracoes" style="display: flex;">
                <a type="button" href="<?= $baseUrl . "prestador/atualizar/" . $object->getPrestador()->getId() ?>" class="btn m-t-10 m-l-10 login100-form-btn button_cred" style="background-color: <?= GTS_CONFIG_ENV["primary_color"] ?>; color: #FFF;font-size: 15px;text-transform: none;" id="">Atualizar Informações</a>
            </div>
      </div>
  </div>
</div>