<td>
  <p style="color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Olá, <?= $prestador->getName() ?>.</p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Boas vindas ao credenciamento da <?= GTS_CONFIG_ENV['project_name'] ?> </p>
  <p style="margin-top: -10px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">A <?= GTS_CONFIG_ENV['project_name'] ?> está enviando este email para o preenchimento do questionário de especialização.</p>
  <p style="margin-top: -10px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Você pode responder o questionário no botão abaixo: </p>

  <p style="color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;"><strong>Nome do <?= $prestador->getTipoPrestadorFormated() ?>: </strong><?= $prestador->getName() ?></p>
  <p style="margin-top: -10px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;"><strong>E-mail do <?= $prestador->getTipoPrestadorFormated() ?>: </strong><?= $prestador->getEmail() ?></p>

  <p>&nbsp;&nbsp;</p>

  <!-- <tr style="text-align: center;"> -->
  <div style="text-align: center;"> <a href="<?= base_url() ?>login/questionario/<?= $prestador->getId() ?>" target="_blank"
      style="border-radius:10px !important;text-align: center;background-color: <?= GTS_CONFIG_ENV["primary_color"] ?> !important;padding: 15px 25px;color: #fff !important;text-decoration: none;font-size: 12pt;font-weight: 600;">
      Clique Aqui</a> </div>
  <!-- </tr> -->
</td>